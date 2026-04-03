<?php

namespace App\Services;

use App\Models\Exercise;

interface IExerciseService
{
    public function getAll(): array;

    public function getById(int $id): ?Exercise;

    public function create(string $name, string $muscleGroup, ?string $description): void;

    public function update(int $id, string $name, string $muscleGroup, ?string $description): void;

    public function delete(int $id): void;
}