<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="py-5 text-center text-white" style="background: linear-gradient(135deg, #1e3c72, #2a5298);">
    <div class="container py-5">
        <h1 class="display-3 fw-bold">Level Up Your Fitness</h1>
        <p class="lead mt-3">
            Plan smarter workouts. Track your progress. Stay consistent.
        </p>

        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="/register" class="btn btn-light btn-lg mt-4 px-5">
                Get Started
            </a>
        <?php else: ?>
            <a href="/dashboard" class="btn btn-light btn-lg mt-4 px-5">
                Go to Dashboard
            </a>
        <?php endif; ?>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row text-center">

            
            <div class="col-md-4 mb-4">
                <div class="p-4 shadow-sm rounded bg-light h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h4 class="fw-bold">Track Workouts</h4>
                        <p>
                            Log sets, reps and weight for every session and monitor
                            your consistency.
                        </p>
                    </div>

                    <a href="/workouts" class="btn btn-dark mt-3">
                        Start Tracking
                    </a>
                </div>
            </div>

            
            <div class="col-md-4 mb-4">
                <div class="p-4 shadow-sm rounded bg-light h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h4 class="fw-bold">Follow Plans</h4>
                        <p>
                            Use structured workout plans designed to maximize
                            muscle growth and strength.
                        </p>
                    </div>

                    <a href="/my-workouts" class="btn btn-dark mt-3">
                        View Plans
                    </a>
                </div>
            </div>

            
            <div class="col-md-4 mb-4">
                <div class="p-4 shadow-sm rounded bg-light h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h4 class="fw-bold">See Progress</h4>
                        <p>
                            View your recent workouts and track your activity.
                        </p>
                    </div>

                    <a href="/dashboard" class="btn btn-dark mt-3">
                        Go to Dashboard
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>