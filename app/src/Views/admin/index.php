<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2 class="mb-4">Admin Panel</h2>

<div class="card p-4 shadow-sm mb-4">
    <p>Welcome, Admin <?= htmlspecialchars($_SESSION['user_name']) ?>.</p>
    <p class="mb-0">Manage exercises, workout plans, and review member activity from one place.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="/admin/exercises" class="card text-decoration-none text-dark shadow-sm h-100">
            <div class="card-body">
                <h5 class="fw-bold">Manage Exercises</h5>
                <p class="mb-0 text-muted">Create, edit, and delete exercise definitions.</p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="/admin/plans" class="card text-decoration-none text-dark shadow-sm h-100">
            <div class="card-body">
                <h5 class="fw-bold">Manage Plans</h5>
                <p class="mb-0 text-muted">Build workout plans and assign exercises to them.</p>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="fw-bold">User Overview</h5>
                <p class="mb-0 text-muted">Quick summary of each user and their total workouts.</p>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold mb-3">Users and Workout Totals</h4>

        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Total Workouts</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= htmlspecialchars($user['name']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <span class="badge <?= $user['role'] === 'admin' ? 'bg-warning text-dark' : 'bg-secondary' ?>">
                                    <?= htmlspecialchars(ucfirst($user['role'])) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars((string)$user['total_workouts']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
