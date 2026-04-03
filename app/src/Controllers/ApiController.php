<?php

namespace App\Controllers;

use App\Framework\Auth;
use App\Repositories\WorkoutEntryRepository;
use App\Repositories\WorkoutPlanRepository;
use App\Repositories\WorkoutRepository;
use App\Services\WorkoutPlanService;
use App\Services\WorkoutService;

class ApiController
{
    private WorkoutPlanService $planService;
    private WorkoutService $workoutService;

    public function __construct()
    {
        $this->planService = new WorkoutPlanService(new WorkoutPlanRepository());
        $this->workoutService = new WorkoutService(
            new WorkoutRepository(),
            new WorkoutEntryRepository()
        );
    }

    public function plans()
    {
        header('Content-Type: application/json');

        if (!Auth::check()) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        $plans = $this->planService->getAll();

        echo json_encode($plans);
    }

    public function dashboardStats()
    {
        header('Content-Type: application/json');

        if (!Auth::check()) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        echo json_encode(
            $this->workoutService->getDashboardStats($_SESSION['user_id'])
        );
    }
}
