<?php

namespace App\Services;

use App\Models\WorkoutPlan;

interface IWorkoutPlanService
{
    public function getAll(): array;

    public function getById(int $id): ?WorkoutPlan;

    public function create(string $name, ?string $description): void;

    public function update(int $id, string $name, ?string $description): void;

    public function delete(int $id): void;

    public function addExercise(int $planId, int $exerciseId): void;

    public function getExercisesForPlan(int $planId): array;
}
