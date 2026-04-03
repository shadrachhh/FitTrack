<?php

namespace App\Repositories;

use App\Framework\Repository;
use PDO;

class UserWorkoutPlanRepository extends Repository
{
    public function assignPlan(int $userId, int $planId): void
    {
        $stmt = $this->connection->prepare(
            "INSERT INTO user_workout_plans (user_id, workout_plan_id)
             VALUES (:user_id, :plan_id)
             ON DUPLICATE KEY UPDATE workout_plan_id = :plan_id"
        );

        $stmt->execute([
            'user_id' => $userId,
            'plan_id' => $planId
        ]);
    }

    public function getUserPlan(int $userId): ?array
    {
        $stmt = $this->connection->prepare(
            "SELECT wp.*
             FROM workout_plans wp
             JOIN user_workout_plans uwp ON wp.id = uwp.workout_plan_id
             WHERE uwp.user_id = :user_id"
        );

        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}