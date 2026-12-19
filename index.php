<?php
if (PHP_VERSION_ID < 70200) {
    exit('Apache is running PHP '.PHP_VERSION.'. Open this folder with XAMPP PHP 8.2 or newer.');
}
// XAMPP runs the project from a folder such as /warri.
define('BASE', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'));
require __DIR__.'/public/index.php';
