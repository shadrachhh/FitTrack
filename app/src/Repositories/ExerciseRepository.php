<?php

namespace App\Repositories;

use App\Framework\Repository;
use App\Models\Exercise;
use PDO;

class ExerciseRepository extends Repository implements IExerciseRepository
{
    public function getAll(): array
    {
        $stmt = $this->connection->query("SELECT * FROM exercises ORDER BY id DESC");

        return $stmt->fetchAll(PDO::FETCH_CLASS, Exercise::class);
    }

    public function getById(int $id): ?Exercise
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM exercises WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);

        $stmt->setFetchMode(PDO::FETCH_CLASS, Exercise::class);

        $exercise = $stmt->fetch();

        return $exercise ?: null;
    }

    public function create(Exercise $exercise): void
    {
        $stmt = $this->connection->prepare(
            "INSERT INTO exercises (name, muscle_group, description)
             VALUES (:name, :muscle_group, :description)"
        );

        $stmt->execute([
            'name' => $exercise->name,
            'muscle_group' => $exercise->muscle_group,
            'description' => $exercise->description
        ]);
    }

    public function update(Exercise $exercise): void
    {
        $stmt = $this->connection->prepare(
            "UPDATE exercises
             SET name = :name,
                 muscle_group = :muscle_group,
                 description = :description
             WHERE id = :id"
        );

        $stmt->execute([
            'id' => $exercise->id,
            'name' => $exercise->name,
            'muscle_group' => $exercise->muscle_group,
            'description' => $exercise->description
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->connection->prepare(
            "DELETE FROM exercises WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);
    }
}