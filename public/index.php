<?php
if (!defined('BASE')) define('BASE', '');
require dirname(__DIR__).'/app/bootstrap.php';
if (!$development) {
    http_response_code(403);
    exit('This development copy runs on localhost only.');
}
require ROOT.'/app/view.php';
require ROOT.'/app/auth.php';
require ROOT.'/app/Router.php';

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('X-Frame-Options: SAMEORIGIN');
session_name('jubba_json_'.substr(sha1(ROOT),0,10));
$sessionOptions = [
    'cookie_path' => BASE.'/',
    'cookie_httponly' => true,
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'use_strict_mode' => 1,
];
if (PHP_VERSION_ID >= 70300) $sessionOptions['cookie_samesite'] = 'Lax';
session_start($sessionOptions);
header('Cache-Control: no-store');
if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}
$uri = explode('?', $_SERVER['REQUEST_URI'], 2)[0];
$path = rtrim(substr($uri, strlen(BASE)), '/') ?: '/';
$method = $_SERVER['REQUEST_METHOD'];
$user = null;
if ($method === 'POST' && !hash_equals($_SESSION['token'], post('token'))) problem(419);

try {
    // Opening an assigned chat report also records an audit entry.
    $writing = $method === 'POST' || strpos($path, '/admin/reports/') === 0;
    $store = new JsonStore($writing);
    $user = currentUser();
    $router = new Router();
    require ROOT.'/routes/web.php';
    $router->open($method === 'HEAD' ? 'GET' : $method, $path);
} catch (RuntimeException $error) {
    error_log($error->getMessage());
    problem(503);
}
