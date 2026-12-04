<?php

require_once dirname(__DIR__, 2) . '/config/Database.php';
require_once dirname(__DIR__) . '/models/InstructorModel.php';

class AdminController extends Controller
{
    public function __construct()
    {
        $this->requireRole([1]);
    }

    public function index()
    {
        $pdo = Database::getInstance()->connect();

        $this->view('admin/dashboard', [
            'tierCount'       => $this->countRows($pdo, 'Tiers'),
            'moduleCount'     => $this->countRows($pdo, 'Modules'),
            'instructorCount' => $this->countRows($pdo, 'Instructors'),
            'traineeCount'    => $this->countRows($pdo, 'trainees'),
            'recent'          => (new InstructorModel())->recent(3),
        ]);
    }

    private function countRows(PDO $pdo, string $table): int
    {
        $allowed = ['Tiers', 'Modules', 'Instructors', 'trainees'];

        if (!in_array($table, $allowed, true)) {
            return 0;
        }

        try {
            return (int) $pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
        } catch (PDOException $e) {
            error_log('Dashboard count failed for ' . $table . ': ' . $e->getMessage());
            return 0;
        }
    }
}