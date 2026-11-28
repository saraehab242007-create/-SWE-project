<?php

require_once dirname(__DIR__, 2) . '/config/Database.php';

class InstructorModel
{
    private const ROLE_INSTRUCTOR_ID = 2;

    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->connect();
    }

    // List instructors, optionally filtered by name/username and department
    public function all(string $q = '', string $dept = ''): array
    {
        $sql = "SELECT i.instructor_id AS id, i.first_name, i.last_name, i.title,
                       i.gender, i.national_id, i.date_of_birth, i.department,
                       u.username
                FROM Instructors i
                JOIN users u ON u.users_id = i.users_id
                WHERE 1 = 1";
        $params = [];

        if ($dept !== '') {
            $sql .= " AND i.department = ?";
            $params[] = $dept;
        }

        if ($q !== '') {
            $sql .= " AND CONCAT(i.first_name, ' ', i.last_name, ' ', u.username) LIKE ?";
            $params[] = '%' . $q . '%';
        }

        $sql .= " ORDER BY i.instructor_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }



       
    public function recent(int $limit = 3): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT first_name, last_name, department
             FROM Instructors
             ORDER BY instructor_id DESC
             LIMIT ?"
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function find(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT i.instructor_id AS id, i.users_id, i.first_name, i.last_name,
                    i.title, i.gender, i.national_id, i.date_of_birth,
                    i.department, u.username
             FROM Instructors i
             JOIN users u ON u.users_id = i.users_id
             WHERE i.instructor_id = ?"
        );
        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    public function count(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM Instructors")->fetchColumn();
    }

    public function usernameExists(string $username, int $exceptUserId = 0): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT users_id FROM users WHERE username = ? AND users_id <> ?"
        );
        $stmt->execute([$username, $exceptUserId]);

        return $stmt->fetch() !== false;
    }

    public function nationalIdExists(string $nationalId, int $exceptInstructorId = 0): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT instructor_id FROM Instructors
             WHERE national_id = ? AND instructor_id <> ?"
        );
        $stmt->execute([$nationalId, $exceptInstructorId]);

        return $stmt->fetch() !== false;
    }

    // Creates the login account AND the instructor profile together
    public function create(array $d): void
    {
        $this->pdo->beginTransaction();

        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO users (username, password_hash, role_id, is_active)
                 VALUES (?, ?, ?, 1)"
            );
            $stmt->execute([
                $d['username'],
                password_hash($d['password'], PASSWORD_DEFAULT),
                self::ROLE_INSTRUCTOR_ID,
            ]);

            $usersId = (int) $this->pdo->lastInsertId();

            $stmt = $this->pdo->prepare(
                "INSERT INTO Instructors
                 (users_id, first_name, last_name, title, gender, national_id, date_of_birth, department)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $usersId,
                $d['first_name'],
                $d['last_name'],
                $d['title'],
                $d['gender'],
                $d['national_id'],
                $d['date_of_birth'],
                $d['department'],
            ]);

            $this->pdo->commit();
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function update(int $id, array $d): void
    {
        $this->pdo->beginTransaction();

        try {
            $stmt = $this->pdo->prepare(
                "UPDATE Instructors
                 SET first_name = ?, last_name = ?, title = ?, gender = ?,
                     national_id = ?, date_of_birth = ?, department = ?
                 WHERE instructor_id = ?"
            );
            $stmt->execute([
                $d['first_name'],
                $d['last_name'],
                $d['title'],
                $d['gender'],
                $d['national_id'],
                $d['date_of_birth'],
                $d['department'],
                $id,
            ]);

            // Only change the password if a new one was typed
            if (($d['password'] ?? '') !== '') {
                $stmt = $this->pdo->prepare(
                    "UPDATE users u
                     JOIN Instructors i ON i.users_id = u.users_id
                     SET u.password_hash = ?
                     WHERE i.instructor_id = ?"
                );
                $stmt->execute([password_hash($d['password'], PASSWORD_DEFAULT), $id]);
            }

            $this->pdo->commit();
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    // Deletes the profile first, then the login account
    public function delete(int $id): void
    {
        $this->pdo->beginTransaction();

        try {
            $stmt = $this->pdo->prepare("SELECT users_id FROM Instructors WHERE instructor_id = ?");
            $stmt->execute([$id]);
            $usersId = $stmt->fetchColumn();

            if ($usersId !== false) {
                $this->pdo->prepare("DELETE FROM Instructors WHERE instructor_id = ?")->execute([$id]);
                $this->pdo->prepare("DELETE FROM users WHERE users_id = ?")->execute([$usersId]);
            }

            $this->pdo->commit();
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
