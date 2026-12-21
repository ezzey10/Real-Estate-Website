<?php
if (PHP_VERSION_ID < 70200) {
    exit('Apache is running PHP '.PHP_VERSION.'. Open this folder with XAMPP PHP 8.2 or newer.');
}
// Keep the project folder in links when using XAMPP.
define('BASE', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'));
require __DIR__.'/public/index.php';
