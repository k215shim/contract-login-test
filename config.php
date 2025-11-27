<?php
// config.php
$DB_HOST = '127.0.0.1';
$DB_NAME = 'contracts_db'; // ←あなたのDB名に変更
$DB_USER = 'root';
$DB_PASS = ''; // パスワードがあるなら記入

$pdo = new PDO(
    "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
    $DB_USER,
    $DB_PASS,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);

session_start();

