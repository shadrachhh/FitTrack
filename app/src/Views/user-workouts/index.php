<?php
/** @var \App\ViewModels\WorkoutPlanViewModel $viewModel */

require __DIR__ . '/../layouts/header.php';

$plans = $viewModel->plans;
$currentPlanId = $viewModel->currentPlanId ?? null;
?>

<div class="mb-5">
    <h1 class="fw-bold mb-2">Choose Your Workout Plan</h1>
    <p class="text-muted">Select a training plan that fits your goal.</p>
</div>

<div class="row g-4">
    <?php foreach ($plans as $plan): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold mb-3">
                        <?= htmlspecialchars($plan->name) ?>
                    </h5>

                    <p class="text-muted flex-grow-1">
                        <?= htmlspecialchars($plan->description ?? '') ?>
                    </p>

                    <div class="mt-3">
                        <h6 class="fw-semibold mb-2">Exercises in this plan</h6>

                        <?php if (empty($plan->exercises)): ?>
                            <p class="text-muted small mb-0">
                                No exercises have been added to this plan yet.
                            </p>
                        <?php else: ?>
                            <ul class="list-group list-group-flush small">
                                <?php foreach ($plan->exercises as $exercise): ?>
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
                    </div>

                    <?php if ($currentPlanId === $plan->id): ?>
                        <button class="btn btn-success mt-3 w-100" disabled>
                            Active Plan
                        </button>
                    <?php else: ?>
                        <a href="/my-workouts/assign/<?= $plan->id ?>"
                           class="btn btn-dark mt-3 w-100">
                            Select Plan
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
