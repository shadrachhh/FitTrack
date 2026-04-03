<?php

namespace App\Repositories;

use App\Framework\Repository;

class WorkoutEntryRepository extends Repository
{
    public function create(
        int $workoutId,
        int $exerciseId,
        int $sets,
        int $reps,
        float $weight
    ): void {
        $stmt = $this->connection->prepare(
            "INSERT INTO workout_entries 
             (workout_id, exercise_id, sets, reps, weight)
             VALUES (:workout_id, :exercise_id, :sets, :reps, :weight)"
        );

        $stmt->execute([
            'workout_id' => $workoutId,
            'exercise_id' => $exerciseId,
            'sets' => $sets,
            'reps' => $reps,
            'weight' => $weight
        ]);
    }
}