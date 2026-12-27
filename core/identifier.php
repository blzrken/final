<?php

$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/final/index.php');
define('BASE_URL', rtrim(dirname($scriptPath), '/.') . '/');

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function money($value) {
    return 'RM ' . number_format((float) $value, 2);
}

function abortRequest($status, $message) {
    http_response_code($status);
    header('Content-Type: text/plain; charset=UTF-8');
    exit($message);
}

function redirectTo($route) {
    header('Location: ' . BASE_URL . $route, true, 303);
    exit;
}

function currentUser() {
    return $_SESSION['user'] ?? null;
}

function isAdmin() {
    return (currentUser()['fld_staff_role'] ?? '') === 'Admin';
}

function canAccess($role, $controllerName, $action) {
    if ($role === 'Admin') {
        return true;
    }

    if ($role !== 'Normal Staff') {
        return false;
    }

    if ($controllerName === 'productcontroller') {
        return in_array($action, ['index', 'details'], true);
    }

    if ($controllerName === 'ordercontroller' || $controllerName === 'orderdetailcontroller') {
        return true;
    }

    return false;
}
