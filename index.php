<?php
session_start();
date_default_timezone_set('Asia/Kuala_Lumpur');

// Prevent browser caching and BFCache restoration so Back button cannot reopen pages after logout
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Expires: Sat, 01 Jan 2000 00:00:00 GMT');

require_once __DIR__ . '/core/controller.php';
require_once __DIR__ . '/core/database.php';
require_once __DIR__ . '/core/identifier.php';
require_once __DIR__ . '/core/secrets.php';

$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
$route = trim((string) ($_GET['url'] ?? ''), '/');

try {
    // Public auth routes
    if (str_starts_with($route, 'authcontroller')) {
        [$controllerName, $action, $id] = array_pad(explode('/', $route, 3), 3, null);
        $action ??= 'login';
        $authActions = ['login', 'authenticate', 'logout'];
        if ($controllerName !== 'authcontroller' || !in_array($action, $authActions, true) || $id !== null) {
            abortRequest(404, 'Page not found.');
        }

        $isPost = ($action === 'authenticate');
        if ($_SERVER['REQUEST_METHOD'] !== ($isPost ? 'POST' : 'GET')) {
            header('Allow: ' . ($isPost ? 'POST' : 'GET'));
            abortRequest(405, 'Method not allowed.');
        }
        if ($isPost && !hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf_token'] ?? ''))) {
            abortRequest(403, 'Your session expired. Reload the login page and try again.');
        }

        require __DIR__ . '/controllers/authcontroller.php';
        $controller = new AuthController();
        $controller->$action();
        return;
    }

    // Require authenticated session for every application route
    if (empty($_SESSION['user'])) {
        redirectTo('authcontroller/login');
    }

    if ($route === '') {
        $connection = (new Database())->getConnection();
        $counts = [];
        foreach (['products', 'customers', 'staffs', 'orders'] as $table) {
            $counts[$table] = (int) $connection->query("SELECT COUNT(*) FROM tbl_{$table}_a223536")->fetchColumn();
        }
        require __DIR__ . '/views/home.php';
        return;
    }

    [$controllerName, $action, $id] = array_pad(explode('/', $route, 3), 3, null);
    $action ??= 'index';
    $allowed = ['dashboardcontroller', 'productcontroller', 'customercontroller', 'staffcontroller', 'ordercontroller', 'orderdetailcontroller'];
    $actionsByController = [
        'dashboardcontroller' => ['index'],
        'productcontroller' => ['index', 'details', 'save', 'edit', 'update', 'delete'],
        'customercontroller' => ['index', 'save', 'edit', 'update', 'delete'],
        'staffcontroller' => ['index', 'save', 'edit', 'update', 'delete'],
        'ordercontroller' => ['index', 'save', 'edit', 'update', 'delete', 'invoice'],
        'orderdetailcontroller' => ['index', 'save', 'edit', 'update', 'delete'],
    ];

    $actions = $actionsByController[$controllerName] ?? [];
    $needsId = in_array($action, ['edit', 'delete', 'invoice', 'details'], true)
        || ($action === 'index' && $controllerName === 'orderdetailcontroller');

    if (!in_array($controllerName, $allowed, true) || !in_array($action, $actions, true)
        || ($needsId ? ($id === null || $id === '' || str_contains($id, '/')) : $id !== null)
        || ($needsId && in_array($controllerName, ['ordercontroller', 'orderdetailcontroller'], true)
            && (!ctype_digit($id) || (int) $id < 1 || (int) $id > 2147483647))) {
        abortRequest(404, 'Page not found.');
    }

    // Server-side RBAC enforcement before method/CSRF checks so restricted GET or POST hits show 403 Permission Denied
    $userRole = $_SESSION['user']['fld_staff_role'] ?? '';
    if (!canAccess($userRole, $controllerName, $action)) {
        http_response_code(403);
        $errorTitle = 'Access Denied (403)';
        $errorMessage = 'You do not have permission to access this feature or perform this action.';
        require __DIR__ . '/views/forbidden.php';
        return;
    }

    $write = in_array($action, ['save', 'update', 'delete'], true);
    if ($_SERVER['REQUEST_METHOD'] !== ($write ? 'POST' : 'GET')) {
        header('Allow: ' . ($write ? 'POST' : 'GET'));
        abortRequest(405, 'Method not allowed.');
    }
    if ($write && !hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf_token'] ?? ''))) {
        abortRequest(403, 'This form expired or request payload exceeded server limits. Reload the page and try again.');
    }

    require __DIR__ . "/controllers/$controllerName.php";
    $controller = new $controllerName();
    $needsId ? $controller->$action($id) : $controller->$action();
} catch (PDOException $exception) {
    if ($exception->getCode() === '23000') {
        abortRequest(409, 'The record ID already exists or the record is in use.');
    }
    error_log($exception->getMessage());
    abortRequest(500, 'The database request could not be completed.');
}
