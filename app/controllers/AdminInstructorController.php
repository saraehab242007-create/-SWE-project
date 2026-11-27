<?php

require_once dirname(__DIR__) . '/models/InstructorModel.php';

class AdminInstructorController extends Controller
{
    private const DEPARTMENTS = ['Information Technology', 'Business Administration', 'Engineering'];
    private const GENDERS     = ['Male', 'Female'];

    private InstructorModel $model;

    public function __construct()
    {
        $this->requireRole([1]);
        $this->model = new InstructorModel();
    }

    // List + search/filter by department
    public function index()
    {
        $q    = trim($_GET['q'] ?? '');
        $dept = $_GET['department'] ?? '';

        $notice = $_SESSION['flash'] ?? '';
        unset($_SESSION['flash']);

        $this->view('admin/instructors', [
            'instructors' => $this->model->all($q, $dept),
            'totalCount'  => $this->model->count(),
            'notice'      => $notice,
        ]);
    }

    public function create()
    {
        // Typed values after a failed save go in 'old' (not 'instructor'),
        // so the form stays in "add" mode.
        $old    = $_SESSION['old'] ?? [];
        $errors = $this->pullErrors();

        $this->view('admin/instructor-form', [
            'instructor' => null,
            'old'        => $old,
            'errors'     => $errors,
        ]);
    }

    public function edit($id = null)
    {
        $instructor = $this->model->find((int) $id);

        if (!$instructor) {
            $this->redirect('/admin-instructor');
        }

        // If validation failed, show what the admin typed instead of the DB values
        if (!empty($_SESSION['old'])) {
            $instructor = array_merge($instructor, $_SESSION['old']);
        }

        $errors = $this->pullErrors();

        $this->view('admin/instructor-form', [
            'instructor' => $instructor,
            'old'        => [],
            'errors'     => $errors,
        ]);
    }

    public function store()
    {
        $this->requirePost();

        $data   = $this->collect();
        $errors = $this->validate($data, true);

        if (!isset($errors['username']) && $this->model->usernameExists($data['username'])) {
            $errors['username'] = 'This username is already taken.';
        }
        if (!isset($errors['national_id']) && $this->model->nationalIdExists($data['national_id'])) {
            $errors['national_id'] = 'This national ID is already registered.';
        }

        if ($errors) {
            $this->failWith($errors, $data, '/admin-instructor/create');
        }

        try {
            $this->model->create($data);
        } catch (PDOException $e) {
            error_log('Add instructor failed: ' . $e->getMessage());
            $this->failWith(['username' => 'Could not save, please try again.'], $data, '/admin-instructor/create');
        }

        $_SESSION['flash'] = 'Instructor added successfully.';
        $this->redirect('/admin-instructor');
    }

    public function update()
    {
        $this->requirePost();

        $id       = (int) ($_POST['id'] ?? 0);
        $existing = $this->model->find($id);

        if (!$existing) {
            $this->redirect('/admin-instructor');
        }

        $data             = $this->collect();
        $data['username'] = $existing['username'];   // username cannot be changed
        $errors           = $this->validate($data, false);

        if (!isset($errors['national_id']) && $this->model->nationalIdExists($data['national_id'], $id)) {
            $errors['national_id'] = 'This national ID is already registered.';
        }

        if ($errors) {
            $this->failWith($errors, $data, '/admin-instructor/edit/' . $id);
        }

        try {
            $this->model->update($id, $data);
        } catch (PDOException $e) {
            error_log('Update instructor failed: ' . $e->getMessage());
            $this->failWith(['first_name' => 'Could not save, please try again.'], $data, '/admin-instructor/edit/' . $id);
        }

        $_SESSION['flash'] = 'Instructor updated successfully.';
        $this->redirect('/admin-instructor');
    }

    public function delete()
    {
        $this->requirePost();

        try {
            $this->model->delete((int) ($_POST['id'] ?? 0));
            $_SESSION['flash'] = 'Instructor deleted.';
        } catch (PDOException $e) {
            error_log('Delete instructor failed: ' . $e->getMessage());
            $_SESSION['flash'] = 'Could not delete this instructor (they may be linked to courses).';
        }

        $this->redirect('/admin-instructor');
    }

    private function collect(): array
    {
        return [
            'first_name'    => trim($_POST['first_name'] ?? ''),
            'last_name'     => trim($_POST['last_name'] ?? ''),
            'title'         => trim($_POST['title'] ?? ''),
            'gender'        => $_POST['gender'] ?? '',
            'national_id'   => trim($_POST['national_id'] ?? ''),
            'date_of_birth' => $_POST['date_of_birth'] ?? '',
            'department'    => $_POST['department'] ?? '',
            'username'      => trim($_POST['username'] ?? ''),
            'password'      => $_POST['password'] ?? '',
        ];
    }

    private function validate(array $d, bool $isNew): array
    {
        $errors = [];

        if ($d['first_name'] === '') $errors['first_name'] = 'First name is required.';
        if ($d['last_name'] === '')  $errors['last_name']  = 'Last name is required.';
        if ($d['title'] === '')      $errors['title']      = 'Title is required.';

        if (!in_array($d['gender'], self::GENDERS, true)) {
            $errors['gender'] = 'Choose a gender.';
        }

        if (!preg_match('/^\d{14}$/', $d['national_id'])) {
            $errors['national_id'] = 'National ID must be exactly 14 digits.';
        }

        $dob = DateTime::createFromFormat('Y-m-d', $d['date_of_birth']);
        if (!$dob || $dob->format('Y-m-d') !== $d['date_of_birth'] || $dob > new DateTime('today')) {
            $errors['date_of_birth'] = 'Enter a valid date of birth.';
        }

        if (!in_array($d['department'], self::DEPARTMENTS, true)) {
            $errors['department'] = 'Choose a department.';
        }

        // The login page only accepts an email, so the username must be an email
        if ($isNew && !filter_var($d['username'], FILTER_VALIDATE_EMAIL)) {
            $errors['username'] = 'Username must be a valid email address.';
        }

        if ($isNew && strlen($d['password']) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }
        if (!$isNew && $d['password'] !== '' && strlen($d['password']) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }

        return $errors;
    }

    private function failWith(array $errors, array $data, string $to): void
    {
        unset($data['password']);               // never keep the password in the session
        $_SESSION['errors'] = $errors;
        $_SESSION['old']    = $data;
        $this->redirect($to);
    }

    // Returns the saved errors and clears both errors and old values.
    // Callers read $_SESSION['old'] BEFORE calling this.
    private function pullErrors(): array
    {
        $errors = $_SESSION['errors'] ?? [];
        unset($_SESSION['errors'], $_SESSION['old']);

        return $errors;
    }

    private function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin-instructor');
        }
    }

    private function redirect(string $path): void
    {
        header('Location: ' . BASE_URL . $path);
        exit;
    }
}
