<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">My Workouts</h2>

    <a href="/workouts/create" class="btn btn-dark">
        + Log Workout
    </a>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <?= $_SESSION['success']; unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<?php if (empty($workouts)): ?>
    <div class="card p-4 text-center">
        <p class="mb-3">No workouts logged yet.</p>
        <a href="/workouts/create" class="btn btn-primary">
            Log Your First Workout
        </a>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($workouts as $workout): ?>
              <div class="col-md-6">
    <div class="card shadow-sm p-3">

        <h5 class="fw-bold mb-2">
            Workout on <?= htmlspecialchars($workout['workout_date']) ?>
        </h5>

        <p class="mb-1">
            <strong>Exercise:</strong> <?= htmlspecialchars($workout['exercise_name']) ?>
        </p>

        <p class="mb-1">
            <strong>Sets:</strong> <?= $workout['sets'] ?>
        </p>

        <p class="mb-1">
            <strong>Reps:</strong> <?= $workout['reps'] ?>
        </p>

        <p class="mb-0">
            <strong>Weight:</strong> <?= $workout['weight'] ?> kg
        </p>

    </div>
</div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>