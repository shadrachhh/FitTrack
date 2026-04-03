<?php

namespace App\Repositories;

use App\Models\User;

interface IUserRepository
{
    public function findByEmail(string $email): ?User;

    public function create(User $user): void;

    public function getAllWithWorkoutCounts(): array;
}
