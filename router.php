<?php
// Optional PHP development server from the project root:
// php -S 127.0.0.1:8000 -t public router.php
$path = (string) parse_url(
    $_SERVER['REQUEST_URI'], 
    PHP_URL_PATH
);


if (strpos($path, '/_inc/static/assets/') === 0) {
    $assets = realpath(__DIR__.'/public/_inc/static/assets');
    $file = $assets
        ? realpath($assets.DIRECTORY_SEPARATOR.substr($path, strlen('/_inc/static/assets/')))
        : false;

    if ($assets && $file && strpos($file, $assets.DIRECTORY_SEPARATOR) === 0 && is_file($file)) {
        return false;
    }
}
require __DIR__ . '/public/index.php';
