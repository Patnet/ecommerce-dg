<?php

putenv('DB_NAME=grace_db_test');
$_ENV['DB_NAME'] = 'grace_db_test';

require __DIR__ . '/../vendor/autoload.php';

// Reset the test database to a known-clean schema before the suite runs.
$pdo = new PDO(
    sprintf('mysql:host=%s;port=%s;charset=utf8mb4', config('database.host'), config('database.port')),
    config('database.user'),
    config('database.pass'),
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
$dbName = config('database.name');
$pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$pdo->exec("USE `{$dbName}`");
if ($dbName !== 'grace_db_test') throw new RuntimeException('Unexpected test database');
$pdo->exec('DROP TABLE IF EXISTS admin_login_history');
$pdo->exec('DROP TABLE IF EXISTS admin_users');
$pdo->exec(file_get_contents(__DIR__ . '/../database/schema.sql'));
