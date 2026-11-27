<?php

require_once dirname(__DIR__, 2) . '/config/Database.php';

class TierModel
{
    private PDO $pdo;

    public function __construct()
    {
        $database = new Database();
        $this->pdo = $database->connect();
    }

    public function all(): array
    {
        $stmt = $this->pdo->query(
            "SELECT t.tier_id AS id,
                    t.tier_name AS name,
                    t.description,
                    (SELECT COUNT(*) FROM modules m WHERE m.tier_id = t.tier_id) AS module_count
             FROM tiers t
             ORDER BY t.tier_id"
        );

        return $stmt->fetchAll();
    }

    public function find(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT tier_id AS id, tier_name AS name, description
             FROM tiers
             WHERE tier_id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    public function count(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM tiers")->fetchColumn();
    }

    public function nameExists(string $name, int $exceptId = 0): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT 1 FROM tiers WHERE tier_name = ? AND tier_id <> ? LIMIT 1"
        );

        $stmt->execute([$name, $exceptId]);

        return $stmt->fetchColumn() !== false;
    }

    public function create(string $name, string $description): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO tiers (tier_name, description) VALUES (?, ?)"
        );

        $stmt->execute([$name, $description !== '' ? $description : null]);
    }

    public function update(int $id, string $name, string $description): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE tiers SET tier_name = ?, description = ? WHERE tier_id = ?"
        );

        $stmt->execute([$name, $description !== '' ? $description : null, $id]);
    }

    public function moduleCount(int $id): int
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM modules WHERE tier_id = ?");
        $stmt->execute([$id]);

        return (int) $stmt->fetchColumn();
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM tiers WHERE tier_id = ?");
        $stmt->execute([$id]);
    }
}