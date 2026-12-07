<?php

require dirname(__DIR__, 2).'/vendor/autoload.php';
Dotenv\Dotenv::createImmutable(dirname(__DIR__, 2), '.env.testing')->load();
$database = $_ENV['DB_DATABASE'] ?? '';
if ($database !== 'rvt_tenancy_testing') {
    throw new RuntimeException('La prueba solo puede preparar su base descartable.');
}
$pdo = new PDO('mysql:host='.$_ENV['DB_HOST'].';port='.$_ENV['DB_PORT'].';charset=utf8mb4', $_ENV['DB_USERNAME'], $_ENV['DB_PASSWORD'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec('CREATE DATABASE IF NOT EXISTS rvt_tenancy_testing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
echo 'Base central de prueba preparada.'.PHP_EOL;
