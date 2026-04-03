<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow-sm border-0 p-4">
            <h3 class="fw-bold mb-3 text-center">Log Workout</h3>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($plan)): ?>
                <div class="alert alert-info">
                    Logging workout for your active plan:
                    <strong><?= htmlspecialchars($plan->name) ?></strong>
                </div>
            <?php endif; ?>

            <form method="POST" action="/workouts/create">

                <div class="mb-3">
                    <label class="form-label" for="date">Date</label>
                    <input id="date" type="date" name="date" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="exercise_id">Exercise</label>
                    <select name="exercise_id" class="form-select" required>
                        <option value="">Select exercise</option>
                        <?php foreach ($exercises as $exercise): ?>
                            <?php
                            $exerciseId = is_array($exercise) ? $exercise['id'] : $exercise->id;
                            $exerciseName = is_array($exercise) ? $exercise['name'] : $exercise->name;
                            ?>
                            <option value="<?= htmlspecialchars((string)$exerciseId) ?>">
                                <?= htmlspecialchars($exerciseName) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="sets">Sets</label>
                    <input id="sets" type="number" name="sets" min="1" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="reps">Reps</label>
                    <input id="reps" type="number" name="reps" min="1" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="weight">Weight (kg)</label>
                    <input id="weight" type="number" step="0.1" min="0" name="weight" class="form-control" required>
                </div>

                <button class="btn btn-dark w-100">
                    Save Workout
                </button>

            </form>
        </div>

    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
