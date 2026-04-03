<?php

namespace App\Repositories;

use App\Framework\Repository;
use PDO;

class WorkoutRepository extends Repository
{
    public function create(int $userId, string $date): int
    {
        $stmt = $this->connection->prepare(
            "INSERT INTO workouts (user_id, workout_date)
             VALUES (:user_id, :workout_date)"
        );

        $stmt->execute([
            'user_id' => $userId,
            'workout_date' => $date
        ]);

        return (int)$this->connection->lastInsertId();
    }

    public function getByUser(int $userId): array
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM workouts 
             WHERE user_id = :user_id 
             ORDER BY workout_date DESC"
        );

        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getDetailedByUser(int $userId): array
    {
        $stmt = $this->connection->prepare("
            SELECT 
                w.id,
                w.workout_date,
                e.name AS exercise_name,
                we.sets,
                we.reps,
                we.weight
            FROM workouts w
            JOIN workout_entries we ON w.id = we.workout_id
            JOIN exercises e ON we.exercise_id = e.id
            WHERE w.user_id = :user_id
            ORDER BY w.workout_date DESC
        ");

        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSummaryByUser(int $userId): array
    {
        $stmt = $this->connection->prepare(
            "SELECT
                COUNT(DISTINCT w.id) AS total_workouts,
                COUNT(DISTINCT CASE
                    WHEN YEARWEEK(w.workout_date, 1) = YEARWEEK(CURDATE(), 1)
                    THEN w.id
                END) AS workouts_this_week,
                COALESCE(SUM(we.sets * we.reps * we.weight), 0) AS total_weight_lifted
             FROM workouts w
             LEFT JOIN workout_entries we ON w.id = we.workout_id
             WHERE w.user_id = :user_id"
        );

        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [
            'total_workouts' => 0,
            'workouts_this_week' => 0,
            'total_weight_lifted' => 0,
        ];
    }

    public function getWeeklyActivityByUser(int $userId, int $limit = 6): array
    {
        $stmt = $this->connection->prepare(
            "SELECT
                YEAR(w.workout_date) AS workout_year,
                WEEK(w.workout_date, 1) AS workout_week,
                MIN(w.workout_date) AS week_start,
                COUNT(DISTINCT w.id) AS workout_count
             FROM workouts w
             WHERE w.user_id = :user_id
             GROUP BY YEAR(w.workout_date), WEEK(w.workout_date, 1)
             ORDER BY week_start DESC
             LIMIT :limit"
        );

        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return array_reverse($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
}
