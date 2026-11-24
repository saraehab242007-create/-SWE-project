<?php

require_once dirname(__DIR__) . '/models/UserModel.php';

class LoginController extends Controller
{
    // role_id => route (CHANGE the ids to match your roles table)
    private const DASHBOARDS = [
        1 => '/admin',
        2 => '/instructor',
        3 => '/trainee',
    ];

    public function index()
    {
        // Already logged in? Skip the form.
        if (!empty($_SESSION['role_id'])) {
            $this->redirectToDashboard((int) $_SESSION['role_id']);
        }

        $this->view('login/login');
    }

    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $_SESSION['login_error'] = 'Please fill all fields';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $userModel = new UserModel();
        $user = $userModel->findByUsername($email);

        if (
            !$user
            || !$user['is_active']
            || !password_verify($password, $user['password_hash'])
        ) {
            $_SESSION['login_error'] = 'Invalid email or password';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = (int) $user['users_id'];
        $_SESSION['role_id'] = (int) $user['role_id'];

        $this->redirectToDashboard((int) $user['role_id']);
    }

    private function redirectToDashboard(int $role_id): void
    {
        $route = self::DASHBOARDS[$role_id] ?? '/';

        header('Location: ' . BASE_URL . $route);
        exit;
    }
}