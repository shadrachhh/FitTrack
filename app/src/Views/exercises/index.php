<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2 class="mb-4">Manage Exercises</h2>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

<a href="/admin/exercises/create" class="btn btn-primary mb-3">
    Add Exercise
</a>

<table class="table table-bordered table-striped shadow-sm">
    <thead>
        <tr>
            <th>Name</th>
            <th>Muscle Group</th>
            <th>Description</th>
            <th width="120">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($exercises as $exercise): ?>
            <tr>
                <td><?= htmlspecialchars($exercise->name) ?></td>
                <td><?= htmlspecialchars($exercise->muscle_group) ?></td>
                <td><?= htmlspecialchars($exercise->description) ?></td>
                <td>

                    <a href="/admin/exercises/edit/<?= $exercise->id ?>"
                       class="btn btn-success btn-sm">
                        Edit
                    </a>
                    <a href="/admin/exercises/delete/<?= $exercise->id ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this exercise?')">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
