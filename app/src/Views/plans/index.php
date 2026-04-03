<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2 class="mb-4">Workout Plans</h2>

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

<a href="/admin/plans/create" class="btn btn-primary mb-3">
    Create Workout Plan
</a>

<table class="table table-bordered table-striped shadow-sm">
    <thead>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th width="200">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($plans as $plan): ?>
            <tr>
                <td><?= htmlspecialchars($plan->name) ?></td>
                <td><?= htmlspecialchars($plan->description) ?></td>
                <td>
                    <a href="/admin/plans/show/<?= $plan->id ?>"
                       class="btn btn-info btn-sm me-1">
                        View
                    </a>

                    <a href="/admin/plans/edit/<?= $plan->id ?>"
                       class="btn btn-success btn-sm me-1">
                        Edit
                    </a>

                    <a href="/admin/plans/delete/<?= $plan->id ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this plan?')">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
