<?php

class Controller
{
    public function view($view, $data = [])
    {
        extract($data);

        require dirname(__DIR__) . '/app/views/' . $view . '.php';
    }

    // Only let these role ids in; everyone else goes to the login page
    protected function requireRole(array $allowed): void
    {
        $role = $_SESSION['role_id'] ?? null;

        if (empty($_SESSION['user_id']) || !in_array($role, $allowed, true)) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }
}