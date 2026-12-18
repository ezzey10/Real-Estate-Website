<?php
date_default_timezone_set('Africa/Lagos');
const ROOT = __DIR__ . '/..';
$site = require ROOT.'/config/site.php';
$local = is_file(ROOT.'/config/local.php') ? require ROOT.'/config/local.php' : [];
$local += require ROOT.'/config/local.example.php';
$development = $local['development'] && (PHP_SAPI === 'cli' ||
    in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1','::1'], true));

function db(bool $serverOnly = false): PDO
{
    global $local, $site;
    static $connection;
    if (!$serverOnly && $connection) return $connection;

    $dsn = "mysql:host={$local['host']};port={$local['port']};charset=utf8mb4";
    if (!$serverOnly) $dsn .= ';dbname='.$site['database'];
    $pdo = new PDO($dsn, $local['user'], $local['password'], [
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    if (!$serverOnly) $connection = $pdo;
    return $pdo;
}

function query(string $sql, array $values = []): PDOStatement
{
    $statement = db()->prepare($sql);
    $statement->execute($values);
    return $statement;
}
