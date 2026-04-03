<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FitTrack</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .shadow-sm:hover {
            transform: translateY(-5px);
            transition: 0.3s ease;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<?php
$currentPath = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';

$isActiveRoute = static function (string $path, bool $prefixMatch = false) use ($currentPath): bool {
    if ($prefixMatch) {
        return str_starts_with($currentPath, $path);
    }

    return $currentPath === $path;
};

$navButtonClass = static function (bool $isActive, string $baseClass = 'btn btn-outline-light btn-sm') : string {
    return $isActive ? 'btn btn-light btn-sm fw-semibold' : $baseClass;
};
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/">FitTrack</a>

        <div class="d-flex align-items-center">

            <?php if (isset($_SESSION['user_id'])): ?>

                <a href="/dashboard" class="<?= $navButtonClass($isActiveRoute('/dashboard')) ?> me-2">
                    Dashboard
                </a>

                <a href="/my-workouts" class="<?= $navButtonClass($isActiveRoute('/my-workouts', true)) ?> me-2">
                    My Workouts
                </a>

                <a href="/workouts" class="<?= $navButtonClass($isActiveRoute('/workouts', true)) ?> me-2">
                 Workouts
                </a>

                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                    <a href="/admin" class="<?= $isActiveRoute('/admin') ? 'btn btn-warning btn-sm fw-semibold me-2' : 'btn btn-outline-warning btn-sm me-2' ?>">
                        Admin
                    </a>

                    <a href="/admin/exercises" class="<?= $navButtonClass($isActiveRoute('/admin/exercises', true)) ?> me-2">
                        Exercises
                     </a>

                     <a href="/admin/plans" class="<?= $navButtonClass($isActiveRoute('/admin/plans', true)) ?> me-2">
                       Workout Plans
                     </a>

                <?php endif; ?>

                <span class="text-white me-3">
                    Hi, <?= htmlspecialchars($_SESSION['user_name']) ?>
                </span>

                <a href="/logout" class="btn btn-outline-light btn-sm">
                    Logout
                </a>

            <?php else: ?>

                <a href="/login" class="<?= $navButtonClass($isActiveRoute('/login')) ?> me-2">
                    Login
                </a>

                <a href="/register" class="<?= $isActiveRoute('/register') ? 'btn btn-light btn-sm fw-semibold' : 'btn btn-light btn-sm' ?>">
                    Register
                </a>

            <?php endif; ?>

        </div>
    </div>
</nav>

<div class="container mt-4">
