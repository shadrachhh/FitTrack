<?php

namespace App\Services;

use App\Repositories\WorkoutRepository;
use App\Repositories\WorkoutEntryRepository;
use DateTimeImmutable;

class WorkoutService
{
    private WorkoutRepository $workoutRepository;
    private WorkoutEntryRepository $entryRepository;

    public function __construct(
        WorkoutRepository $workoutRepository,
        WorkoutEntryRepository $entryRepository
    ) {
        $this->workoutRepository = $workoutRepository;
        $this->entryRepository = $entryRepository;
    }

    public function createWorkout(
        int $userId,
        string $date,
        int $exerciseId,
        int $sets,
        int $reps,
        float $weight
    ): void {
        $date = trim($date);

        if ($date === '') {
            throw new \Exception("Workout date is required.");
        }

        if (DateTimeImmutable::createFromFormat('Y-m-d', $date) === false) {
            throw new \Exception("Workout date must be valid.");
        }

        if ($exerciseId <= 0 || $sets <= 0 || $reps <= 0 || $weight < 0) {
            throw new \Exception("Workout values must be valid positive numbers.");
        }

        $workoutId = $this->workoutRepository->create($userId, $date);

        $this->entryRepository->create(
            $workoutId,
            $exerciseId,
            $sets,
            $reps,
            $weight
        );
    }

    public function getUserWorkouts(int $userId): array
    {
        return $this->workoutRepository->getByUser($userId);
    }

    public function getUserWorkoutDetails(int $userId): array
    {
        return $this->workoutRepository->getDetailedByUser($userId);
    }

    public function getDashboardStats(int $userId): array
    {
        $summary = $this->workoutRepository->getSummaryByUser($userId);
        $weeklyActivity = $this->workoutRepository->getWeeklyActivityByUser($userId);

        return [
            'summary' => [
                'total_workouts' => (int)($summary['total_workouts'] ?? 0),
                'workouts_this_week' => (int)($summary['workouts_this_week'] ?? 0),
                'total_weight_lifted' => round((float)($summary['total_weight_lifted'] ?? 0), 1),
            ],
            'weekly_activity' => array_map(
                static function (array $week): array {
                    return [
                        'label' => 'Week ' . $week['workout_week'],
                        'count' => (int)$week['workout_count'],
                    ];
                },
                $weeklyActivity
            ),
        ];
    }
}
