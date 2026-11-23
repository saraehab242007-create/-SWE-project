<?php

require_once dirname(__DIR__) . '/helper/SignupValidator.php';
require_once dirname(__DIR__) . '/models/UserModel.php';

class SignupController
{
    public function index()
    {
        require dirname(__DIR__) . '/views/signup/signup.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/signup');
            exit;
        }

        $full_name = trim($_POST['full_name'] ?? '');
        $age       = trim($_POST['age'] ?? '');
        $tier      = trim($_POST['tier'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $phone     = trim($_POST['phone_number'] ?? '');
        $password  = $_POST['password'] ?? '';

        $errors = [];

        if (SignupValidator::isInputEmpty(
            $full_name, $age, $tier, $email, $phone, $password
        )) {
            $errors[] = 'Fill in all fields';
        }

        if (SignupValidator::isEmailInvalid($email)) {
            $errors[] = 'Invalid email address';
        }

        if (SignupValidator::isPhoneInvalid($phone)) {
            $errors[] = 'Invalid phone number';
        }

        if (SignupValidator::isAgeInvalid($age)) {
            $errors[] = 'Invalid age';
        }

        if (SignupValidator::isTierInvalid($tier)) {
            $errors[] = 'Invalid tier';
        }

        if (SignupValidator::isPasswordWeak($password)) {
            $errors[] = 'Password must be at least 8 characters';
        }

        $userModel = new UserModel();

        if ($userModel->emailExists($email)) {
            $errors[] = 'Email already registered';
        }

        if (!empty($errors)) {
            $_SESSION['signup_errors'] = $errors;

            // Keep what the user typed (key name must match old() in helpers.php)
            $_SESSION['signup_data'] = [
                'full_name'    => $full_name,
                'age'          => $age,
                'tier'         => $tier,
                'email'        => $email,
                'phone_number' => $phone,
            ];

            header('Location: ' . BASE_URL . '/signup');
            exit;
        }

        try {
            $userModel->createUser(
                $full_name,
                (int) $age,
                (int) $tier,
                $email,
                $phone,
                $password
            );
        } catch (PDOException $e) {
            error_log('Signup failed: ' . $e->getMessage());

            $_SESSION['signup_errors'] = ['Could not create account, please try again'];
            header('Location: ' . BASE_URL . '/signup');
            exit;
        }

        header('Location: ' . BASE_URL . '/login');
        exit;
    }
}