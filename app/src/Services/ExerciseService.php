<?php

namespace App\Services;

use App\Models\Exercise;
use App\Repositories\IExerciseRepository;

class ExerciseService implements IExerciseService
{
    private IExerciseRepository $repository;

    public function __construct(IExerciseRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function getById(int $id): ?Exercise
    {
        return $this->repository->getById($id);
    }

    public function create(string $name, string $muscleGroup, ?string $description): void
    {
        $exercise = new Exercise();
        $this->hydrateExercise($exercise, $name, $muscleGroup, $description);

        $this->repository->create($exercise);
    }

    public function update(int $id, string $name, string $muscleGroup, ?string $description): void
    {
        if ($this->repository->getById($id) === null) {
            throw new \Exception("Exercise not found.");
        }

        $exercise = new Exercise();
        $exercise->id = $id;
        $this->hydrateExercise($exercise, $name, $muscleGroup, $description);

        $this->repository->update($exercise);
    }

    public function delete(int $id): void
    {
        $this->repository->delete($id);
    }

    private function hydrateExercise(Exercise $exercise, string $name, string $muscleGroup, ?string $description): void
    {
        $name = trim($name);
        $muscleGroup = trim($muscleGroup);
        $description = $description !== null ? trim($description) : null;

        if ($name === '' || $muscleGroup === '') {
            throw new \Exception("Name and muscle group are required.");
        }

        $exercise->name = $name;
        $exercise->muscle_group = $muscleGroup;
        $exercise->description = $description !== '' ? $description : null;
    }
}
