<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2 class="mb-4"><?= htmlspecialchars($plan->name) ?></h2>

<p><?= htmlspecialchars($plan->description) ?></p>

<hr>

<h4 class="mt-4">Exercises in this Plan</h4>

<ul class="list-group mb-4">
    <?php if (empty($planExercises)): ?>
        <li class="list-group-item text-muted">
            No exercises added yet.
        </li>
    <?php else: ?>
        <?php foreach ($planExercises as $exercise): ?>
            <li class="list-group-item">
                <?= htmlspecialchars($exercise['name']) ?>
                (<?= htmlspecialchars($exercise['muscle_group']) ?>)
            </li>
        <?php endforeach; ?>
    <?php endif; ?>
</ul>

<h4>Add Exercise to Plan</h4>

<form method="POST" action="/admin/plans/show/<?= $plan->id ?>">

    <div class="mb-3">
        <select name="exercise_id" class="form-select" required>
            <option value="">Select Exercise</option>
            <?php foreach ($exercises as $exercise): ?>
                <option value="<?= $exercise->id ?>">
                    <?= htmlspecialchars($exercise->name) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button class="btn btn-primary">Add Exercise</button>
</form>

<a href="/admin/plans" class="btn btn-secondary mt-4">
    Back to Plans
</a>

<?php require __DIR__ . '/../layouts/footer.php'; ?>