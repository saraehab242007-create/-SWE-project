<?php

require_once dirname(__DIR__) . '/models/ModuleModel.php';
require_once dirname(__DIR__) . '/models/TierModel.php';

class ModuleController extends Controller
{
    private const TERMS = ['Semester 1', 'Semester 2'];

    private ModuleModel $modules;
    private TierModel $tiers;

    public function __construct()
    {
        $this->requireRole([1]);
        $this->modules = new ModuleModel();
        $this->tiers   = new TierModel();
    }

    public function index()
    {
        $editId = (int) ($_GET['edit'] ?? 0);

        $this->render([
            'editing' => $editId > 0 ? ($this->modules->find($editId) ?: null) : null,
        ]);
    }

    public function store()
    {
        $this->requirePost();

        $data   = $this->input();
        $errors = $this->validate($data, 0);

        if ($errors) {
            $this->render(['errors' => $errors]);
            return;
        }

        try {
            $this->modules->create($data);
        } catch (PDOException $e) {
            error_log('Module create failed: ' . $e->getMessage());
            $this->render(['errors' => ['code' => 'Could not save the module. Please try again.']]);
            return;
        }

        $this->backToList('Module saved.');
    }

    public function update()
    {
        $this->requirePost();

        $id      = (int) ($_POST['id'] ?? 0);
        $editing = $id > 0 ? $this->modules->find($id) : false;

        if (!$editing) {
            $this->backToList(null, 'That module no longer exists.');
        }

        $data   = $this->input();
        $errors = $this->validate($data, $id);

        if ($errors) {
            $this->render(['errors' => $errors, 'editing' => $editing]);
            return;
        }

        try {
            $this->modules->update($id, $data);
        } catch (PDOException $e) {
            error_log('Module update failed: ' . $e->getMessage());
            $this->render([
                'errors'  => ['code' => 'Could not save the module. Please try again.'],
                'editing' => $editing,
            ]);
            return;
        }

        $this->backToList('Module saved.');
    }
//////////
  public function delete()
    {
        $this->requirePost();

        header('Content-Type: application/json');
        $id = (int) ($_POST['id'] ?? 0);

        try {
            $this->modules->delete($id);
            echo json_encode(['ok' => true]);
        } catch (PDOException $e) {
            echo json_encode([
                'ok'      => false,
                'message' => 'Cannot delete this module (linked to courses).'
            ]);
        }

        exit;
    }
//////////
    private function input(): array
    {
        return [
            'name'        => trim($_POST['name'] ?? ''),
            'code'        => strtoupper(trim($_POST['code'] ?? '')),
            'description' => trim($_POST['description'] ?? ''),
            'tier_id'     => (int) ($_POST['tier_id'] ?? 0),
            'term'        => $_POST['term'] ?? '',
        ];
    }

    private function validate(array $d, int $id): array
    {
        $errors = [];

        if ($d['name'] === '') {
            $errors['name'] = 'Enter the module name.';
        } elseif (mb_strlen($d['name']) > 100) {
            $errors['name'] = 'Use 100 characters or fewer.';
        }

        if (!preg_match('/^[A-Z]{2,4}\d{3}$/', $d['code'])) {
            $errors['code'] = 'Use 2–4 letters followed by 3 digits, for example IT101.';
        } elseif ($this->modules->codeExists($d['code'], $id)) {
            $errors['code'] = 'This module code already exists.';
        }

        if ($d['tier_id'] <= 0 || !$this->tiers->find($d['tier_id'])) {
            $errors['tier_id'] = 'Choose a tier.';
        }

        if (!in_array($d['term'], self::TERMS, true)) {
            $errors['term'] = 'Choose a term.';
        }

        if (mb_strlen($d['description']) > 500) {
            $errors['description'] = 'Use 500 characters or fewer.';
        }

        return $errors;
    }

    private function render(array $data = []): void
    {
        $filterTier = (int) ($_GET['tier'] ?? 0);

        $notice = $_SESSION['flash_ok'] ?? '';
        $error  = $_SESSION['flash_error'] ?? '';
        unset($_SESSION['flash_ok'], $_SESSION['flash_error']);

        $this->view('admin/modules', [
            'modules'    => $this->modules->all($filterTier),
            'tiers'      => $this->tiers->all(),
            'terms'      => self::TERMS,
            'editing'    => $data['editing'] ?? null,
            'errors'     => $data['errors'] ?? [],
            'notice'     => $notice,
            'error'      => $error,
            'filterTier' => $filterTier,
        ]);
    }

    private function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->backToList();
        }
    }

    private function backToList(?string $ok = null, ?string $error = null): void
    {
        if ($ok !== null) {
            $_SESSION['flash_ok'] = $ok;
        }

        if ($error !== null) {
            $_SESSION['flash_error'] = $error;
        }

        header('Location: ' . BASE_URL . '/module');
        exit;
    }
}