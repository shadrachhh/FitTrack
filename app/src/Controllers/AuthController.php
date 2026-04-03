<?php

namespace App\Controllers;

use App\Repositories\UserRepository;
use App\Services\UserService;

class AuthController
{
    private UserService $userService;

    public function __construct()
    {
        $userRepository = new UserRepository();
        $this->userService = new UserService($userRepository);
    }

    public function showRegister()
    {
        require __DIR__ . '/../Views/auth/register.php';
    }

    public function register()
    {
        try {
            $this->userService->register(
                $_POST['name'] ?? '',
                $_POST['email'] ?? '',
                $_POST['password'] ?? ''
            );

            $_SESSION['success'] = "Account created successfully. You can now log in.";
            header("Location: /login");
            exit;

        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header("Location: /register");
            exit;
        }
    }

    public function showLogin()
    {
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function login()
    {
        $success = $this->userService->login(
            $_POST['email'] ?? '',
            $_POST['password'] ?? ''
        );

        if ($success) {
            header("Location: /dashboard");
            exit;
        } else {
            $_SESSION['error'] = "Invalid email or password.";
            header("Location: /login");
            exit;
        }
    }

    public function logout()
    {
        $this->userService->logout();
        header("Location: /");
        exit;
    }
}
