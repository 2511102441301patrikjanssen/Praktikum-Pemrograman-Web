<?php
require __DIR__ . '/../config/aplikasi.php';
if (!post()) {
    header('Allow: POST');
    http_response_code(405);
    exit;
}
periksaCsrf();
$_SESSION = [];
$cookie = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires' => time() - 3600,
    'path' => $cookie['path'],
    'domain' => $cookie['domain'],
    'secure' => $cookie['secure'],
    'httponly' => $cookie['httponly'],
    'samesite' => $cookie['samesite'],
]);
session_destroy();
pindah('auth/login.php');
