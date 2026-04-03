<?php

namespace App\Repositories;

use App\Framework\Repository;
use App\Models\User;
use PDO;

class UserRepository extends Repository implements IUserRepository
{
    public function findByEmail(string $email): ?User
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM users WHERE email = :email LIMIT 1"
        );

        $stmt->execute(['email' => $email]);

        $stmt->setFetchMode(PDO::FETCH_CLASS, User::class);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function create(User $user): void
    {
        $stmt = $this->connection->prepare(
            "INSERT INTO users (name, email, password_hash, role)
             VALUES (:name, :email, :password_hash, :role)"
        );

        $stmt->execute([
            'name' => $user->name,
            'email' => $user->email,
            'password_hash' => $user->password_hash,
            'role' => $user->role
        ]);
    }

    public function getAllWithWorkoutCounts(): array
    {
        $stmt = $this->connection->query(
            "SELECT
                u.id,
                u.name,
                u.email,
                u.role,
                COUNT(w.id) AS total_workouts
             FROM users u
             LEFT JOIN workouts w ON w.user_id = u.id
             GROUP BY u.id, u.name, u.email, u.role
             ORDER BY u.role DESC, u.name ASC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
