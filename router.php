<?php
// Optional PHP development server from the project root:
// php -S 127.0.0.1:8000 -t public router.php
$path = (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (str_starts_with($path, '/assets/')) {
    $assets = realpath(__DIR__.'/public/assets');
    $file = realpath(__DIR__.'/public'.$path);
    if ($assets && $file && str_starts_with($file, $assets.DIRECTORY_SEPARATOR) && is_file($file)) {
        return false;
    }
}
require __DIR__ . '/public/index.php';
