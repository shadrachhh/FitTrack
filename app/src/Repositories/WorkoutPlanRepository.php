<?php

namespace App\Repositories;

use App\Framework\Repository;
use App\Models\WorkoutPlan;
use PDO;

class WorkoutPlanRepository extends Repository implements IWorkoutPlanRepository
{
    public function getAll(): array
    {
        $stmt = $this->connection->query("SELECT * FROM workout_plans ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_CLASS, WorkoutPlan::class);
    }

    public function getById(int $id): ?WorkoutPlan
    {
        $stmt = $this->connection->prepare("SELECT * FROM workout_plans WHERE id = :id");
        $stmt->execute(['id' => $id]);

        $stmt->setFetchMode(PDO::FETCH_CLASS, WorkoutPlan::class);
        $plan = $stmt->fetch();

        return $plan ?: null;
    }

    public function create(WorkoutPlan $plan): void
    {
        $stmt = $this->connection->prepare(
            "INSERT INTO workout_plans (name, description, created_by_admin_id)
             VALUES (:name, :description, :admin_id)"
        );

        $stmt->execute([
            'name' => $plan->name,
            'description' => $plan->description,
            'admin_id' => $_SESSION['user_id']
        ]);
    }

    public function update(WorkoutPlan $plan): void
    {
        $stmt = $this->connection->prepare(
            "UPDATE workout_plans
             SET name = :name,
                 description = :description
             WHERE id = :id"
        );

        $stmt->execute([
            'id' => $plan->id,
            'name' => $plan->name,
            'description' => $plan->description
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->connection->prepare(
            "DELETE FROM workout_plans WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);
    }

    public function addExercise(int $planId, int $exerciseId): void
    {
        $stmt = $this->connection->prepare(
            "INSERT INTO plan_exercises (workout_plan_id, exercise_id, order_number)
             VALUES (:plan_id, :exercise_id, 1)"
        );

        $stmt->execute([
            'plan_id' => $planId,
            'exercise_id' => $exerciseId
        ]);
    }

    public function getExercisesForPlan(int $planId): array
    {
        $stmt = $this->connection->prepare(
            "SELECT e.*
             FROM exercises e
             JOIN plan_exercises pe ON e.id = pe.exercise_id
             WHERE pe.workout_plan_id = :plan_id"
        );

        $stmt->execute(['plan_id' => $planId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
