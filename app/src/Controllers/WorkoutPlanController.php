<?php

namespace App\Controllers;

use App\Framework\Auth;
use App\Repositories\WorkoutPlanRepository;
use App\Repositories\ExerciseRepository;
use App\Services\WorkoutPlanService;

class WorkoutPlanController
{
    private WorkoutPlanService $service;
    private ExerciseRepository $exerciseRepository;

    public function __construct()
    {
        
    
    $repository = new WorkoutPlanRepository();
        $this->service = new WorkoutPlanService($repository);

        $this->exerciseRepository = new ExerciseRepository();
    }

    private function authorize()
    {
        if (!Auth::check()) {
            header("Location: /login");
            exit;
        }

        if (!Auth::isAdmin()) {
            http_response_code(403);
            echo "403 - Admin Access Required";
            exit;
        }
    }

    public function index()
    {
        $this->authorize();

        $plans = $this->service->getAll();

        require __DIR__ . '/../Views/plans/index.php';
    }

    public function createForm()
    {
        $this->authorize();

        require __DIR__ . '/../Views/plans/create.php';
    }

    public function editForm($vars)
    {
        $this->authorize();

        $plan = $this->service->getById((int)$vars['id']);

        if ($plan === null) {
            $_SESSION['error'] = "Workout plan not found.";
            header("Location: /admin/plans");
            exit;
        }

        require __DIR__ . '/../Views/plans/edit.php';
    }

    public function store()
    {
        $this->authorize();

        try {
            $this->service->create(
                $_POST['name'] ?? '',
                $_POST['description'] ?? null
            );

            $_SESSION['success'] = "Workout plan created successfully.";
            header("Location: /admin/plans");
            exit;

        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header("Location: /admin/plans/create");
            exit;
        }
    }

    public function show($vars)
    {
        $this->authorize();

        $plan = $this->service->getById((int)$vars['id']);
        $exercises = $this->exerciseRepository->getAll();
        $planExercises = $this->service->getExercisesForPlan((int)$vars['id']);

        require __DIR__ . '/../Views/plans/show.php';
    }

    public function update($vars)
    {
        $this->authorize();

        try {
            $this->service->update(
                (int)$vars['id'],
                $_POST['name'] ?? '',
                $_POST['description'] ?? null
            );

            $_SESSION['success'] = "Workout plan updated.";
            header("Location: /admin/plans");
            exit;
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header("Location: /admin/plans/edit/" . (int)$vars['id']);
            exit;
        }
    }

    public function addExercise($vars)
    {
        $this->authorize();

        $this->service->addExercise(
            (int)$vars['id'],
            (int)$_POST['exercise_id']
        );

        header("Location: /admin/plans/show/" . $vars['id']);
        exit;
    }

    public function delete($vars)
    {
        $this->authorize();

        $this->service->delete((int)$vars['id']);

        $_SESSION['success'] = "Workout plan deleted.";
        header("Location: /admin/plans");
        exit;
    }
}
