<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once dirname(__DIR__) . '/config/Database.php';

$pdo = (new Database())->connect();

$username = 'trainee@academy.com';
$hash     = password_hash('student123', PASSWORD_DEFAULT);
$tierId   = 1;   // must exist in the tiers table

$pdo->beginTransaction();

try {
    $stmt = $pdo->prepare("SELECT users_id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $usersId = $stmt->fetchColumn();

    if ($usersId !== false) {
        $pdo->prepare("UPDATE users SET password_hash = ?, role_id = 3, is_active = 1 WHERE users_id = ?")
            ->execute([$hash, $usersId]);
        $msg = 'Trainee user updated.';
    } else {
        $pdo->prepare("INSERT INTO users (username, password_hash, role_id, is_active) VALUES (?, ?, 3, 1)")
            ->execute([$username, $hash]);
        $usersId = (int) $pdo->lastInsertId();
        $msg = 'Trainee user created.';
    }

    $stmt = $pdo->prepare("SELECT trainees_id FROM trainees WHERE users_id = ?");
    $stmt->execute([$usersId]);

    if (!$stmt->fetch()) {
        $pdo->prepare(
            "INSERT INTO trainees (trainees_name, trainees_age, trainees_email, trainees_phone, users_id, tier_id)
             VALUES (?, ?, ?, ?, ?, ?)"
        )->execute(['Sample Trainee', 22, $username, '+201234567890', $usersId, $tierId]);
        $msg .= ' Trainee profile created.';
    }

    $pdo->commit();
    echo $msg;
} catch (PDOException $e) {
    $pdo->rollBack();
    echo 'Failed: ' . $e->getMessage();
}