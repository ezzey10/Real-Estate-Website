<?php
date_default_timezone_set('Africa/Lagos');
const ROOT = __DIR__.'/..';
$site = require ROOT.'/config/site.php';
$development = basename($_SERVER['DOCUMENT_ROOT'] ?? '') !== 'public_html'
    && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1','::1'], true)
    && preg_match('/^(localhost|127\.0\.0\.1|\[::1\])(:\d+)?$/iD', $_SERVER['HTTP_HOST'] ?? '');

require ROOT.'/app/JsonStore.php';
require ROOT.'/app/records.php';
require ROOT.'/app/User.php';
