<?php

namespace App\Repositories;

use App\Models\Exercise;

interface IExerciseRepository
{
    public function getAll(): array;

    public function getById(int $id): ?Exercise;

    public function create(Exercise $exercise): void;

    public function update(Exercise $exercise): void;

    public function delete(int $id): void;
}