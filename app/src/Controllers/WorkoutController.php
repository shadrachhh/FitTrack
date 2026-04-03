<?php

namespace App\Controllers;

use App\Framework\Auth;
use App\Repositories\ExerciseRepository;
use App\Repositories\UserWorkoutPlanRepository;
use App\Repositories\WorkoutPlanRepository;
use App\Repositories\WorkoutRepository;
use App\Repositories\WorkoutEntryRepository;
use App\Services\WorkoutPlanService;
use App\Services\WorkoutService;

class WorkoutController
{
    private WorkoutService $workoutService;
    private ExerciseRepository $exerciseRepository;
    private UserWorkoutPlanRepository $userWorkoutPlanRepository;
    private WorkoutPlanService $workoutPlanService;

    public function __construct()
    {
        $workoutRepository = new WorkoutRepository();
        $entryRepository = new WorkoutEntryRepository();

        $this->workoutService = new WorkoutService(
            $workoutRepository,
            $entryRepository
        );

        $this->exerciseRepository = new ExerciseRepository();
        $this->userWorkoutPlanRepository = new UserWorkoutPlanRepository();
        $this->workoutPlanService = new WorkoutPlanService(new WorkoutPlanRepository());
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

        $workouts = $this->workoutService->getUserWorkoutDetails($_SESSION['user_id']);

        require __DIR__ . '/../Views/workouts/index.php';
    }

    public function create()
    {
        $this->authorize();

        $currentPlan = $this->userWorkoutPlanRepository->getUserPlan($_SESSION['user_id']);

        if ($currentPlan !== null) {
            $plan = $this->workoutPlanService->getById((int)$currentPlan['id']);
            $exercises = $plan?->exercises ?? [];
        } else {
            $plan = null;
            $exercises = $this->exerciseRepository->getAll();
        }

        require __DIR__ . '/../Views/workouts/create.php';
    }

    public function store()
    {
        $this->authorize();

        try {
            $this->workoutService->createWorkout(
                $_SESSION['user_id'],
                $_POST['date'] ?? '',
                (int)($_POST['exercise_id'] ?? 0),
                (int)($_POST['sets'] ?? 0),
                (int)($_POST['reps'] ?? 0),
                (float)($_POST['weight'] ?? 0)
            );

            $_SESSION['success'] = "Workout logged successfully!";
            header("Location: /workouts");
            exit;

        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header("Location: /workouts/create");
            exit;
        }
    }
}
