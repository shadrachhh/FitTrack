<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2 class="mb-4">Add Exercise</h2>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

<form method="POST" action="/admin/exercises/create">

    <div class="mb-3">
        <label class="form-label" for="name">Exercise Name</label>
        <input id="name" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label" for="muscle_group">Muscle Group</label>
        <input id="muscle_group" name="muscle_group" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label" for="description">Description</label>
        <textarea id="description" name="description" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Save</button>
    <a href="/admin/exercises" class="btn btn-secondary">Cancel</a>

</form>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
