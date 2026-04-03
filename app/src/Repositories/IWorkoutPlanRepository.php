<?php

namespace App\Repositories;

use App\Models\WorkoutPlan;

interface IWorkoutPlanRepository
{
    public function getAll(): array;

    public function getById(int $id): ?WorkoutPlan;

    public function create(WorkoutPlan $plan): void;

    public function update(WorkoutPlan $plan): void;

    public function delete(int $id): void;

    public function addExercise(int $planId, int $exerciseId): void;

    public function getExercisesForPlan(int $planId): array;
}
