<?php

namespace App\Controllers;

use App\Framework\Auth;
use App\Repositories\UserRepository;
use App\Services\UserService;

class AdminController
{
    private UserService $userService;

    public function __construct()
    {
        $this->userService = new UserService(new UserRepository());
    }

    public function index()
    {
        if (!Auth::check()) {
            header("Location: /login");
            exit;
        }

        if (!Auth::isAdmin()) {
            http_response_code(403);
            echo "403 - Forbidden (Admin Only)";
            exit;
        }

        $users = $this->userService->getAllWithWorkoutCounts();

        require __DIR__ . '/../Views/admin/index.php';
    }
}
