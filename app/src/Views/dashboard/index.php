<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2 class="mb-4">Dashboard</h2>

<div class="card shadow-sm p-4 mb-4">
    <h4>Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?></h4>
    <p class="text-muted mb-0">
        This is your personal fitness dashboard.
    </p>
</div>

<div class="row g-3 mb-4" id="stats-summary">
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Total workouts</p>
                <h3 class="fw-bold mb-0" data-stat="total_workouts">
                    <?= htmlspecialchars((string)$stats['summary']['total_workouts']) ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Workouts this week</p>
                <h3 class="fw-bold mb-0" data-stat="workouts_this_week">
                    <?= htmlspecialchars((string)$stats['summary']['workouts_this_week']) ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Total weight lifted</p>
                <h3 class="fw-bold mb-0">
                    <span data-stat="total_weight_lifted">
                        <?= htmlspecialchars((string)$stats['summary']['total_weight_lifted']) ?>
                    </span> kg
                </h3>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Weekly Activity</h4>
        <span class="text-muted small">Updated from the API without reloading the page</span>
    </div>

    <div id="weekly-activity-chart" class="d-flex align-items-end gap-3 flex-wrap" aria-live="polite">
        <?php foreach ($stats['weekly_activity'] as $week): ?>
            <div class="text-center">
                <div class="bg-dark text-white rounded-top d-flex align-items-end justify-content-center px-3"
                     style="height: <?= max(48, $week['count'] * 28) ?>px; min-width: 56px;">
                    <?= htmlspecialchars((string)$week['count']) ?>
                </div>
                <small class="text-muted d-block mt-2"><?= htmlspecialchars($week['label']) ?></small>
            </div>
        <?php endforeach; ?>

        <?php if (empty($stats['weekly_activity'])): ?>
            <p class="text-muted mb-0">Log workouts to see weekly activity.</p>
        <?php endif; ?>
    </div>
</div>

<div class="card shadow-sm p-4">
    <h4 class="fw-bold mb-3">Recent Workouts</h4>

    <?php if (empty($workouts)): ?>
        <p class="text-muted">No workouts yet.</p>
    <?php else: ?>
        <?php foreach (array_slice($workouts, 0, 3) as $workout): ?>
            <div class="card mb-2 p-2">
                <strong><?= htmlspecialchars($workout['exercise_name'] ?? 'Exercise unavailable') ?></strong>
                - <?= htmlspecialchars((string)($workout['sets'] ?? 0)) ?>x<?= htmlspecialchars((string)($workout['reps'] ?? 0)) ?>
                (<?= htmlspecialchars((string)($workout['weight'] ?? 0)) ?>kg)
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    fetch('/api/dashboard-stats')
        .then(function (response) {
            if (!response.ok) {
                throw new Error('Failed to load dashboard stats.');
            }

            return response.json();
        })
        .then(function (data) {
            document.querySelector('[data-stat="total_workouts"]').textContent = data.summary.total_workouts;
            document.querySelector('[data-stat="workouts_this_week"]').textContent = data.summary.workouts_this_week;
            document.querySelector('[data-stat="total_weight_lifted"]').textContent = data.summary.total_weight_lifted;

            const chart = document.getElementById('weekly-activity-chart');

            if (!Array.isArray(data.weekly_activity) || data.weekly_activity.length === 0) {
                chart.innerHTML = '<p class="text-muted mb-0">Log workouts to see weekly activity.</p>';
                return;
            }

            chart.innerHTML = data.weekly_activity.map(function (week) {
                const height = Math.max(48, week.count * 28);

                return `
                    <div class="text-center">
                        <div class="bg-dark text-white rounded-top d-flex align-items-end justify-content-center px-3"
                             style="height: ${height}px; min-width: 56px;">
                            ${week.count}
                        </div>
                        <small class="text-muted d-block mt-2">${week.label}</small>
                    </div>
                `;
            }).join('');
        })
        .catch(function () {
            const chart = document.getElementById('weekly-activity-chart');
            chart.insertAdjacentHTML(
                'beforeend',
                '<p class="text-danger small mt-3 mb-0">Live statistics could not be refreshed.</p>'
            );
        });
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
