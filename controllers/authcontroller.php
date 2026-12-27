<?php

class AuthController extends Controller {
    private $staffModel;

    public function __construct() {
        $this->staffModel = $this->model('staffmodel');
    }

    public function login() {
        if (currentUser()) {
            redirectTo('');
        }

        $secrets = appSecrets();
        $flash = $this->pullFlash();
        $loggedOut = isset($_GET['logged_out']);

        $this->view('login', [
            'turnstileSiteKey' => $secrets['turnstile_site_key'],
            'flash' => $flash,
            'loggedOut' => $loggedOut,
        ]);
    }

    public function authenticate() {
        $identifier = trim((string) ($_POST['login_id'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $captchaToken = trim((string) ($_POST['cf-turnstile-response'] ?? ''));

        if (!$this->verifyTurnstile($captchaToken)) {
            $this->flash('Please complete the Cloudflare CAPTCHA verification.', 'danger');
            redirectTo('authcontroller/login');
        }

        if ($identifier === '' || $password === '') {
            $this->flash('Please enter your email or staff ID and password.', 'danger');
            redirectTo('authcontroller/login');
        }

        $staff = $this->staffModel->findByLogin($identifier);
        $storedHash = strtolower((string) ($staff['fld_staff_password'] ?? ''));
        if (!$staff || $storedHash === '' || !hash_equals($storedHash, md5($password))) {
            $this->flash('Invalid email/staff ID or password.', 'danger');
            redirectTo('authcontroller/login');
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'fld_staff_num' => $staff['fld_staff_num'],
            'fld_staff_name' => $staff['fld_staff_name'],
            'fld_staff_email' => $staff['fld_staff_email'],
            'fld_staff_role' => $staff['fld_staff_role'] ?: 'Normal Staff',
        ];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        $this->flash('Welcome back, ' . $staff['fld_staff_name'] . '!', 'success');
        redirectTo('');
    }

    public function logout() {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
        header('Location: ' . BASE_URL . 'authcontroller/login?logged_out=1', true, 303);
        exit;
    }

    private function verifyTurnstile($token) {
        if ($token === '') {
            return false;
        }

        $secrets = appSecrets();
        $secretKey = $secrets['turnstile_secret_key'];
        if ($secretKey === '') {
            return false;
        }

        if (!function_exists('curl_init')) {
            return false;
        }

        $postFields = http_build_query([
            'secret' => $secretKey,
            'response' => $token,
            'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
        ]);

        $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
        $options = [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postFields,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
        ];
        $caBundle = __DIR__ . '/../core/cacert.pem';
        if (!ini_get('curl.cainfo') && is_file($caBundle)) {
            $options[CURLOPT_CAINFO] = $caBundle;
        }
        curl_setopt_array($ch, $options);

        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if (!is_string($response) || $status < 200 || $status >= 300) {
            return false;
        }

        $decoded = json_decode($response, true);
        return !empty($decoded['success']);
    }
}
