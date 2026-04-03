<?php

namespace App\Services;

use App\Models\User;

interface IUserService
{
    public function register(string $name, string $email, string $password): void;

    public function login(string $email, string $password): bool;

    public function logout(): void;

    public function getAllWithWorkoutCounts(): array;
}
