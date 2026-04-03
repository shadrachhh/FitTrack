<?php

namespace App\Controllers;

use App\Framework\Auth;
use App\Repositories\ExerciseRepository;
use App\Services\ExerciseService;

class ExerciseController
{
    private ExerciseService $service;

    public function __construct()
    {
        $repository = new ExerciseRepository();
        $this->service = new ExerciseService($repository);
    }

    private function authorize()
    {
        if (!Auth::check()) {
            header("Location: /login");
            exit;
        }

        if (!Auth::isAdmin()) {
            $_SESSION['error'] = "Admin access required.";
            header("Location: /dashboard");
            exit;
        }
    }

    public function index()
    {
        $this->authorize();

        $exercises = $this->service->getAll();

        require __DIR__ . '/../Views/exercises/index.php';
    }

    public function createForm()
    {
        $this->authorize();
        require __DIR__ . '/../Views/exercises/create.php';
    }

    public function store()
    {
        $this->authorize();

        try {
            $this->service->create(
                $_POST['name'],
                $_POST['muscle_group'],
                $_POST['description']
            );

            $_SESSION['success'] = "Exercise created successfully.";
            header("Location: /admin/exercises");
            exit;

        } catch (\Exception $e) {
            $_SESSION['error'] = "Failed to create exercise.";
            header("Location: /admin/exercises/create");
            exit;
        }
    }

    public function delete($vars)
    {
        $this->authorize();

        $this->service->delete((int)$vars['id']);

        $_SESSION['success'] = "Exercise deleted.";
        header("Location: /admin/exercises");
        exit;
    }

    public function editForm($vars)
    {
        $this->authorize();

        $exercise = $this->service->getById((int)$vars['id']);

        if (!$exercise) {
            $_SESSION['error'] = "Exercise not found.";
            header("Location: /admin/exercises");
            exit;
        }

        require __DIR__ . '/../Views/exercises/edit.php';
    }

    public function update($vars)
    {
        $this->authorize();

        try {
            $this->service->update(
                (int)$vars['id'],
                $_POST['name'],
                $_POST['muscle_group'],
                $_POST['description']
            );

            $_SESSION['success'] = "Exercise updated.";
            header("Location: /admin/exercises");
            exit;

        } catch (\Exception $e) {
            $_SESSION['error'] = "Update failed.";
            header("Location: /admin/exercises/edit/" . $vars['id']);
            exit;
        }
    }
}