<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">

        <div class="card shadow-sm border-0 p-4">
            <h3 class="fw-bold mb-3 text-center">Register</h3>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/register">

                <div class="mb-3">
                    <label class="form-label" for="name">Name</label>
                    <input id="name" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input id="email" name="email" type="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input id="password" name="password" type="password" class="form-control" minlength="8" required>
                </div>

                <button class="btn btn-dark w-100">
                    Register
                </button>

            </form>

            <p class="text-muted small mt-3 mb-0">
                FitTrack only stores the personal data needed to authenticate your account and track your workouts.
                If you want your account data removed, contact the administrator.
            </p>

        </div>

    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
