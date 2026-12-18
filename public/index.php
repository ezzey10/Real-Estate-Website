<?php
require __DIR__.'/../app/bootstrap.php';
require ROOT.'/app/view.php';
require ROOT.'/app/auth.php';
require ROOT.'/app/Router.php';

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('X-Frame-Options: SAMEORIGIN');
session_name('site_'.substr(sha1(ROOT),0,10));
session_start(['cookie_httponly'=>true, 'cookie_samesite'=>'Lax',
    'cookie_secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'use_strict_mode'=>1]);
header('Cache-Control: no-store');
$_SESSION['token'] ??= bin2hex(random_bytes(32));
$path = rtrim((string)parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') ?: '/';
$method = $_SERVER['REQUEST_METHOD'];
$user = null;
if ($method === 'POST' && !hash_equals($_SESSION['token'], post('token'))) problem(419);

try {
    $user = currentUser();
    $router = new Router();
    require ROOT.'/routes/web.php';
    $router->open($method === 'HEAD' ? 'GET' : $method, $path);
} catch (JsonException | RuntimeException $error) {
    error_log($error->getMessage());
    problem(503);
}
