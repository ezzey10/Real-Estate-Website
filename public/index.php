<?php
if (!defined('BASE')) define('BASE', '');
// In cPanel the private project folder sits beside public_html.
$project = dirname(__DIR__);
if (basename(__DIR__) === 'public_html') {
    $project .= '/jubba';
    if (!is_file($project.'/config/local.php')) {
        http_response_code(503);
        exit('Site configuration is incomplete.');
    }
}
require $project.'/app/bootstrap.php';
require ROOT.'/app/view.php';
require ROOT.'/app/auth.php';
require ROOT.'/app/Router.php';

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('X-Frame-Options: SAMEORIGIN');
session_name('site_'.substr(sha1(ROOT),0,10));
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
    if ($path !== '/setup') $user = currentUser();
    $router = new Router();
    require ROOT.'/routes/web.php';
    $router->open($method === 'HEAD' ? 'GET' : $method, $path);
} catch (RuntimeException $error) {
    error_log($error->getMessage());
    problem(503);
}
