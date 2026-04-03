<?php

namespace App\Controllers;

use App\Framework\Auth;
use App\Services\WorkoutService;
use App\Repositories\WorkoutRepository;
use App\Repositories\WorkoutEntryRepository;

class DashboardController
{
    private WorkoutService $workoutService;

    public function __construct()
    {
        $this->workoutService = new WorkoutService(
            new WorkoutRepository(),
            new WorkoutEntryRepository()
        );
    }

    public function index()
    {
        if (!Auth::check()) {
            header("Location: /login");
            exit;
        }

        $workouts = $this->workoutService->getUserWorkoutDetails($_SESSION['user_id']);
        $stats = $this->workoutService->getDashboardStats($_SESSION['user_id']);

        require __DIR__ . '/../Views/dashboard/index.php';
    }
}
