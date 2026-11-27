 <?php

require_once dirname(__DIR__, 2) . '/config/Database.php';

class ModuleModel
{
    private PDO $pdo;

    public function __construct()
    {
        $database = new Database();
        $this->pdo = $database->connect();
    }

    public function all(int $tierId = 0): array
    {
        $sql = "SELECT m.module_id AS id,
                       m.module_name AS name,
                       m.module_code AS code,
                       m.description_mod AS description,
                       m.tier_id,
                       m.term,
                       t.tier_name
                FROM modules m
                LEFT JOIN tiers t ON t.tier_id = m.tier_id";

        $params = [];

        if ($tierId > 0) {
            $sql .= " WHERE m.tier_id = ?";
            $params[] = $tierId;
        }

        $sql .= " ORDER BY m.module_code";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function find(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT module_id AS id,
                    module_name AS name,
                    module_code AS code,
                    description_mod AS description,
                    tier_id,
                    term
             FROM modules
             WHERE module_id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    public function codeExists(string $code, int $exceptId = 0): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT 1 FROM modules WHERE module_code = ? AND module_id <> ? LIMIT 1"
        );

        $stmt->execute([$code, $exceptId]);

        return $stmt->fetchColumn() !== false;
    }

    public function create(array $d): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO modules (module_name, module_code, description_mod, tier_id, term)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $d['name'],
            $d['code'],
            $d['description'] !== '' ? $d['description'] : null,
            $d['tier_id'],
            $d['term'],
        ]);
    }

    public function update(int $id, array $d): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE modules
             SET module_name = ?, module_code = ?, description_mod = ?, tier_id = ?, term = ?
             WHERE module_id = ?"
        );

        $stmt->execute([
            $d['name'],
            $d['code'],
            $d['description'] !== '' ? $d['description'] : null,
            $d['tier_id'],
            $d['term'],
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM modules WHERE module_id = ?");
        $stmt->execute([$id]);
    }
}