<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2 class="mb-4">Edit Exercise</h2>

<form method="POST" action="/admin/exercises/edit/<?= $exercise->id ?>">

    <div class="mb-3">
        <label class="form-label">Exercise Name</label>
        <input name="name" class="form-control"
               value="<?= htmlspecialchars($exercise->name) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Muscle Group</label>
        <input name="muscle_group" class="form-control"
               value="<?= htmlspecialchars($exercise->muscle_group) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description"
                  class="form-control"><?= htmlspecialchars($exercise->description) ?></textarea>
    </div>

    <button class="btn btn-success">Update</button>
    <a href="/admin/exercises" class="btn btn-secondary">Cancel</a>

</form>

<?php require __DIR__ . '/../layouts/footer.php'; ?>