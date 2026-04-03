<?php

namespace App\Controllers;

use App\Framework\Auth;
use App\Repositories\UserWorkoutPlanRepository;
use App\Repositories\WorkoutPlanRepository;
use App\Services\WorkoutPlanService;
use App\ViewModels\WorkoutPlanViewModel;
use App\ViewModels\CurrentWorkoutViewModel;

class UserWorkoutController
{
    private WorkoutPlanService $planService;
    private UserWorkoutPlanRepository $userPlanRepository;

    public function __construct()
    {
        $this->planService = new WorkoutPlanService(new WorkoutPlanRepository());
        $this->userPlanRepository = new UserWorkoutPlanRepository();
    }

    private function authorize()
    {
        if (!Auth::check()) {
            header("Location: /login");
            exit;
        }
    }

    public function index()
    {
        $this->authorize();

        $plans = $this->planService->getAll();

        $currentPlan = $this->userPlanRepository->getUserPlan($_SESSION['user_id']);
        $currentPlanId = $currentPlan ? $currentPlan['id'] : null;

        $viewModel = new WorkoutPlanViewModel($plans, $currentPlanId); 

        require __DIR__ . '/../Views/user-workouts/index.php';
    }

    public function assign($vars)
    {
        $this->authorize();

        $this->userPlanRepository->assignPlan(
            $_SESSION['user_id'],
            (int)$vars['id']
        );

        header("Location: /my-workouts/current?success=1");
        exit;
    }

    public function current()
    {
        $this->authorize();

        $plan = $this->userPlanRepository->getUserPlan($_SESSION['user_id']);

        if ($plan !== null) {
            $planDetails = $this->planService->getById((int)$plan['id']);
            $plan['exercises'] = $planDetails?->exercises ?? [];
        }

        $viewModel = new CurrentWorkoutViewModel($plan);

        require __DIR__ . '/../Views/user-workouts/current.php';
    }
}
