<?php

namespace App\Services;

use App\Models\WorkoutPlan;
use App\Repositories\IWorkoutPlanRepository;

class WorkoutPlanService implements IWorkoutPlanService
{
    private IWorkoutPlanRepository $repository;

    public function __construct(IWorkoutPlanRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll(): array
    {
        $plans = $this->repository->getAll();

        foreach ($plans as $plan) {
            $plan->exercises = $this->repository->getExercisesForPlan($plan->id);
        }

        return $plans;
    }

    public function getById(int $id): ?WorkoutPlan
    {
        $plan = $this->repository->getById($id);

        if ($plan !== null) {
            $plan->exercises = $this->repository->getExercisesForPlan($plan->id);
        }

        return $plan;
    }

    public function create(string $name, ?string $description): void
    {
        $plan = new WorkoutPlan();
        $this->hydratePlan($plan, $name, $description);

        $this->repository->create($plan);
    }

    public function update(int $id, string $name, ?string $description): void
    {
        $plan = $this->repository->getById($id);

        if ($plan === null) {
            throw new \Exception("Workout plan not found.");
        }

        $this->hydratePlan($plan, $name, $description);

        $this->repository->update($plan);
    }

    public function delete(int $id): void
    {
        $this->repository->delete($id);
    }

    public function addExercise(int $planId, int $exerciseId): void
    {
        $this->repository->addExercise($planId, $exerciseId);
    }

    public function getExercisesForPlan(int $planId): array
    {
        return $this->repository->getExercisesForPlan($planId);
    }

    private function hydratePlan(WorkoutPlan $plan, string $name, ?string $description): void
    {
        $name = trim($name);
        $description = $description !== null ? trim($description) : null;

        if ($name === '') {
            throw new \Exception("Workout plan name is required.");
        }

        $plan->name = $name;
        $plan->description = $description !== '' ? $description : null;
    }
}
