<?php

ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once dirname(__DIR__) . '/config/Database.php';

$pdo = (new Database())->connect();

$username = 'instructor@academy.com';
$hash     = password_hash('teacher123', PASSWORD_DEFAULT);

$stmt = $pdo->prepare("SELECT users_id FROM users WHERE username = ?");
$stmt->execute([$username]);

if ($stmt->fetch()) {

    $pdo->prepare("
        UPDATE users
        SET password_hash = ?,
            role_id = 2,
            is_active = 1
        WHERE username = ?
    ")->execute([$hash, $username]);

    echo 'Instructor updated';

} else {

    $pdo->prepare("
        INSERT INTO users (username, password_hash, role_id, is_active)
        VALUES (?, ?, 2, 1)
    ")->execute([$username, $hash]);

    echo 'Instructor created';
}