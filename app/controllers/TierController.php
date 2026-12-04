<?php

require_once dirname(__DIR__) . '/models/TierModel.php';

class TierController extends Controller
{
    private const MAX_TIERS = 4;

    private TierModel $tiers;

    public function __construct()
    {
        $this->requireRole([1]);
        $this->tiers = new TierModel();
    }

    public function index()
    {
        $editId = (int) ($_GET['edit'] ?? 0);

        $this->render([
            'editing' => $editId > 0 ? ($this->tiers->find($editId) ?: null) : null,
        ]);
    }

    public function store()
    {
        $this->requirePost();

        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        $errors = $this->validate($name, $description, 0);

        if (!$errors && $this->tiers->count() >= self::MAX_TIERS) {
            $errors['name'] = 'All ' . self::MAX_TIERS . ' tiers already exist.';
        }

        if ($errors) {
            $this->render(['errors' => $errors]);
            return;
        }

        $this->tiers->create($name, $description);
        $this->backToList('Tier saved.');
    }

    public function update()
    {
        $this->requirePost();

        $id      = (int) ($_POST['id'] ?? 0);
        $editing = $id > 0 ? $this->tiers->find($id) : false;

        if (!$editing) {
            $this->backToList(null, 'That tier no longer exists.');
        }

        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        $errors = $this->validate($name, $description, $id);

        if ($errors) {
            $this->render(['errors' => $errors, 'editing' => $editing]);
            return;
        }

        $this->tiers->update($id, $name, $description);
        $this->backToList('Tier saved.');
    }
///////
   public function delete()
    {
        $this->requirePost();

        header('Content-Type: application/json');
        $id = (int) ($_POST['id'] ?? 0);

        if ($this->tiers->moduleCount($id) > 0) {
            echo json_encode([
                'ok'      => false,
                'message' => 'This tier still has modules. Delete or move its modules first.'
            ]);
            exit;
        }

        try {
            $this->tiers->delete($id);
            echo json_encode(['ok' => true]);
        } catch (PDOException $e) {
            echo json_encode([
                'ok'      => false,
                'message' => 'This tier is still in use, so it cannot be deleted.'
            ]);
        }

        exit;
    }
///////
    private function validate(string $name, string $description, int $id): array
    {
        $errors = [];

        if ($name === '') {
            $errors['name'] = 'Enter the tier name, for example Tier 4.';
        } elseif (mb_strlen($name) > 40) {
            $errors['name'] = 'Use 40 characters or fewer.';
        } elseif ($this->tiers->nameExists($name, $id)) {
            $errors['name'] = 'A tier with this name already exists.';
        }

        if (mb_strlen($description) > 255) {
            $errors['description'] = 'Use 255 characters or fewer.';
        }

        return $errors;
    }

    private function render(array $data = []): void
    {
        $tiers   = $this->tiers->all();
        $editing = $data['editing'] ?? null;

        $notice = $_SESSION['flash_ok'] ?? '';
        $error  = $_SESSION['flash_error'] ?? '';
        unset($_SESSION['flash_ok'], $_SESSION['flash_error']);

        $this->view('admin/tiers', [
            'tiers'   => $tiers,
            'editing' => $editing,
            'errors'  => $data['errors'] ?? [],
            'notice'  => $notice,
            'error'   => $error,
            'max'     => self::MAX_TIERS,
            'full'    => count($tiers) >= self::MAX_TIERS && !$editing,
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

        header('Location: ' . BASE_URL . '/tier');
        exit;
    }
}