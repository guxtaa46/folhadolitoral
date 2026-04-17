<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('PAINEL_NAME', 'Facebook - Logins');
define('CREDENTIALS_FILE', __DIR__ . '/seguro/credentials.json');

function getCredentials() {
    if (file_exists(CREDENTIALS_FILE)) {
        $data = json_decode(file_get_contents(CREDENTIALS_FILE), true);
        if ($data && isset($data['user']) && isset($data['pass'])) {
            return $data;
        }
    }
    return ['user' => 'facebook', 'pass' => '102030'];
}

function saveCredentials($user, $pass) {
    return file_put_contents(CREDENTIALS_FILE, json_encode(['user' => $user, 'pass' => $pass]));
}

function verificarLogin() {
    if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
        header("Location: login.php");
        exit();
    }
}

function autenticar($user, $pass) {
    $creds = getCredentials();
    if ($user === $creds['user'] && $pass === $creds['pass']) {
        $_SESSION['logado'] = true;
        $_SESSION['usuario'] = $user;
        return true;
    }
    return false;
}

function logout() {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

function getBaseUrl() {
    return rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';
}
