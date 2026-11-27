<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once dirname(__DIR__) . '/config/Database.php';

$pdo = (new Database())->connect();

$username = 'admin@academy.com';
$hash     = password_hash('admin123', PASSWORD_DEFAULT);

$stmt = $pdo->prepare("SELECT users_id FROM users WHERE username = ?");
$stmt->execute([$username]);

if ($stmt->fetch()) {
    $pdo->prepare("UPDATE users SET password_hash = ?, role_id = 1, is_active = 1 WHERE username = ?")
        ->execute([$hash, $username]);
    echo 'Admin updated.';
} else {
    $pdo->prepare("INSERT INTO users (username, password_hash, role_id, is_active) VALUES (?, ?, 1, 1)")
        ->execute([$username, $hash]);
    echo 'Admin created.';
}