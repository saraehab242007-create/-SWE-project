<?php

require_once dirname(__DIR__, 2) . '/config/Database.php';

class TraineeAdminModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->connect();
    }

    public function getAllTrainees(): array
    {
        $sql = "SELECT tr.trainees_id,
                       tr.trainees_name,
                       tr.trainees_age,
                       tr.trainees_email,
                       tr.trainees_phone,
                       t.tier_name
                FROM trainees tr
                JOIN Tiers t ON t.tier_id = tr.tier_id
                ORDER BY tr.trainees_id ASC";

        return $this->pdo->query($sql)->fetchAll();
    }
}