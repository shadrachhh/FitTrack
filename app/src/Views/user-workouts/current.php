<?php 
/** @var \App\ViewModels\CurrentWorkoutViewModel $viewModel */
require __DIR__ . '/../layouts/header.php'; ?>

<?php
$plan = $viewModel->plan;
?>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Workout plan updated successfully!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="mb-4">
    <h1 class="fw-bold mb-2">My Current Workout Plan</h1>
    <p class="text-muted">Your active training program.</p>
</div>

<?php if ($plan): ?>
    <div class="card shadow border-0 p-2">
        <div class="card-body">

        <h4 class="fw-bold mb-3">
         <?= htmlspecialchars($plan['name']) ?>
        <span class="badge bg-success ms-2">Active</span>
        </h4>
            <p class="text-muted">
                <?= htmlspecialchars($plan['description']) ?>
            </p>

            <h5 class="fw-semibold mt-4 mb-3">Exercises in this plan</h5>

            <?php if (empty($plan['exercises'])): ?>
                <p class="text-muted mb-0">No exercises have been added to this plan yet.</p>
            <?php else: ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($plan['exercises'] as $exercise): ?>
                        <li class="list-group-item px-0">
                            <?= htmlspecialchars($exercise['name']) ?>
                            <?php if (!empty($exercise['muscle_group'])): ?>
                                <span class="text-muted">
                                    (<?= htmlspecialchars($exercise['muscle_group']) ?>)
                                </span>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <a href="/my-workouts"
               class="btn btn-outline-dark mt-3">
                Change Plan
            </a>

        </div>
    </div>
<?php else: ?>
    <div class="card shadow border-0 p-2">
        <div class="card-body text-center">
            <p class="mb-3">You haven't selected a workout plan yet.</p>

            <a href="/my-workouts"
               class="btn btn-dark">
                Choose Plan
            </a>
        </div>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
