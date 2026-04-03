<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2 class="mb-4">Edit Workout Plan</h2>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

<form method="POST" action="/admin/plans/edit/<?= $plan->id ?>">
    <div class="mb-3">
        <label class="form-label" for="name">Plan Name</label>
        <input id="name"
               name="name"
               class="form-control"
               value="<?= htmlspecialchars($plan->name) ?>"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label" for="description">Description</label>
        <textarea id="description"
                  name="description"
                  class="form-control"
                  rows="4"><?= htmlspecialchars($plan->description ?? '') ?></textarea>
    </div>

    <button class="btn btn-success">Save Changes</button>
    <a href="/admin/plans" class="btn btn-secondary">Cancel</a>
</form>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
