<?php

require_once dirname(__DIR__, 2) . '/config/Database.php';

class UserModel
{
    // CHANGE THIS to the id of the "trainee" row in your roles table
    private const ROLE_TRAINEE_ID = 3;

    private PDO $pdo;

    public function __construct()
    {
        $database = new Database();
        $this->pdo = $database->connect();
    }

    public function emailExists(string $email): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT trainees_id
             FROM trainees
             WHERE trainees_email = ?
             UNION
             SELECT users_id
             FROM users
             WHERE username = ?"
        );

        $stmt->execute([$email, $email]);

        return $stmt->fetch() !== false;
    }

    public function findByUsername(string $username): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT users_id, password_hash, role_id, is_active
             FROM users
             WHERE username = ?"
        );

        $stmt->execute([$username]);

        return $stmt->fetch();
    }

    public function createUser(
        string $full_name,
        int $age,
        int $tier,
        string $email,
        string $phone,
        string $password
    ): void {

        $this->pdo->beginTransaction();

        try {

            // 1) Login record: the email is used as the username
            $stmt = $this->pdo->prepare(
                "INSERT INTO users (username, password_hash, role_id, is_active)
                 VALUES (?, ?, ?, 1)"
            );

            $stmt->execute([
                $email,
                password_hash($password, PASSWORD_DEFAULT),
                self::ROLE_TRAINEE_ID
            ]);

            $users_id = (int) $this->pdo->lastInsertId();

            // 2) Trainee profile linked to that user
            $stmt = $this->pdo->prepare(
                "INSERT INTO trainees
                (
                    trainees_name,
                    trainees_age,
                    trainees_email,
                    trainees_phone,
                    users_id,
                    tier_id
                )
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                $full_name,
                $age,
                $email,
                $phone,
                $users_id,
                $tier
            ]);

            $this->pdo->commit();

        } catch (PDOException $e) {

            $this->pdo->rollBack();
            throw $e;
        }
    }
        public function findById(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT users_id, username, password_hash FROM users WHERE users_id = ?"
        );
        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    public function updatePassword(int $id, string $password): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE users SET password_hash = ? WHERE users_id = ?"
        );
        $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
    }
}