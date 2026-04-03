<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\IUserRepository;

class UserService implements IUserService
{
    private IUserRepository $userRepository;

    public function __construct(IUserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function register(string $name, string $email, string $password): void
    {
        $name = trim($name);
        $email = trim($email);

        if ($name === '' || $email === '' || $password === '') {
            throw new \Exception("All fields are required.");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \Exception("Invalid email format.");
        }

        if (mb_strlen($name) < 2) {
            throw new \Exception("Name must be at least 2 characters.");
        }

        if (strlen($password) < 8) {
            throw new \Exception("Password must be at least 8 characters.");
        }

        if ($this->userRepository->findByEmail($email)) {
            throw new \Exception("Email already exists.");
        }

        $user = new User();
        $user->name = $name;
        $user->email = $email;
        $user->password_hash = password_hash($password, PASSWORD_DEFAULT);
        $user->role = 'user';

        $this->userRepository->create($user);
    }

    public function login(string $email, string $password): bool
    {
        $email = trim($email);

        $user = $this->userRepository->findByEmail($email);

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user->password_hash)) {
            return false;
        }

        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_name'] = $user->name;
        $_SESSION['user_role'] = $user->role;

        return true;
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
    }

    public function getAllWithWorkoutCounts(): array
    {
        return $this->userRepository->getAllWithWorkoutCounts();
    }
}
