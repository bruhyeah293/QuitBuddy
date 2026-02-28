<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Your Progress</h1>
        <p class="text-muted mb-0"><?php echo e(now()->format('l, F j, Y')); ?></p>
    </div>
    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cravingModal">
        <i class="bi bi-heart-pulse-fill me-2"></i>I Have a Craving!
    </button>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <!-- Today's cigarettes -->
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted small mb-1">Today's Cigarettes</p>
                    <h2 class="fw-bold mb-0"><?php echo e($todayCigarettes); ?></h2>
                </div>
                <div class="stat-icon" style="background:#ede9fe">
                    <span>🚬</span>
                </div>
            </div>
            <div class="mt-2">
                <small class="text-muted">
                    <?php if($todayCigarettes == 0): ?>
                        <span class="text-success fw-semibold">🎉 Smoke-free today!</span>
                    <?php else: ?>
                        <?php echo e($todayCigarettes); ?> smoked so far
                    <?php endif; ?>
                </small>
            </div>
        </div>
    </div>

    <!-- Weekly total -->
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted small mb-1">Weekly Total</p>
                    <h2 class="fw-bold mb-0"><?php echo e($weeklyTotal); ?></h2>
                </div>
                <div class="stat-icon" style="background:#fef3c7">
                    <span>📅</span>
                </div>
            </div>
            <div class="mt-2">
                <small class="text-muted">Last 7 days</small>
            </div>
        </div>
    </div>

    <!-- Money saved -->
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted small mb-1">Money Saved</p>
                    <h2 class="fw-bold mb-0">$<?php echo e(number_format($moneySaved, 2)); ?></h2>
                </div>
                <div class="stat-icon" style="background:#d1fae5">
                    <span>💰</span>
                </div>
            </div>
            <div class="mt-2">
                <small class="text-muted">Since you started</small>
            </div>
        </div>
    </div>

    <!-- Progress -->
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted small mb-1">Reduction Progress</p>
                    <h2 class="fw-bold mb-0"><?php echo e($progressPercentage); ?>%</h2>
                </div>
                <div class="stat-icon" style="background:#dbeafe">
                    <span>📈</span>
                </div>
            </div>
            <div class="mt-2">
                <div class="progress">
                    <div class="progress-bar bg-primary"
                         role="progressbar"
                         style="width: <?php echo e($progressPercentage); ?>%"
                         aria-valuenow="<?php echo e($progressPercentage); ?>"
                         aria-valuemin="0"
                         aria-valuemax="100">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Log cigarettes + Chart row -->
<div class="row g-4">
    <!-- Log form -->
    <div class="col-lg-4">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-1">Log Today's Count</h5>
            <p class="text-muted small mb-3">How many cigarettes have you had today?</p>

            <form method="POST" action="<?php echo e(route('smoking-log.store')); ?>">
                <?php echo csrf_field(); ?>
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger small py-2">
                        <?php echo e($errors->first()); ?>

                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Cigarettes smoked today</label>
                    <input type="number"
                           name="cigarettes_count"
                           class="form-control form-control-lg text-center"
                           min="0"
                           max="200"
                           value="<?php echo e(old('cigarettes_count', $todayLog?->cigarettes_count ?? 0)); ?>"
                           placeholder="0"
                           required>
                    <div class="form-text">Enter 0 if you didn't smoke at all 🎉</div>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-check-circle me-2"></i>Save Log
                </button>
            </form>

            <?php if(!$setting): ?>
            <hr>
            <div class="alert alert-warning small py-2 mb-0">
                <i class="bi bi-info-circle me-1"></i>
                Set your <a href="<?php echo e(route('settings.index')); ?>">cigarette price</a> to see money saved!
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Chart -->
    <div class="col-lg-8">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-1">7-Day Progress Chart</h5>
            <p class="text-muted small mb-3">Actual vs. your quit plan target</p>
            <canvas id="progressChart" height="200"></canvas>
        </div>
    </div>
</div>

<!-- Craving Modal -->
<div class="modal fade" id="cravingModal" tabindex="-1" aria-labelledby="cravingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="cravingModalLabel">
                    💪 You've Got This!
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3">Cravings typically last only <strong>3–5 minutes</strong>. Try one of these right now:</p>
                <div class="list-group list-group-flush">
                    <div class="list-group-item px-0 border-0">🚰 Drink a glass of cold water slowly</div>
                    <div class="list-group-item px-0 border-0">🌬️ Take 5 deep breaths (4 counts in, 4 out)</div>
                    <div class="list-group-item px-0 border-0">🚶 Take a quick 2-minute walk</div>
                    <div class="list-group-item px-0 border-0">🍎 Chew gum or eat a healthy snack</div>
                    <div class="list-group-item px-0 border-0">📱 Call or text a supportive friend</div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <a href="<?php echo e(route('chat.index')); ?>" class="btn btn-primary">
                    <i class="bi bi-chat-heart me-2"></i>Talk to My AI Coach
                </a>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">I Can Do This! ✊</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const labels = <?php echo json_encode($chartLabels, 15, 512) ?>;
    const actualData = <?php echo json_encode($chartActual, 15, 512) ?>;
    const planData = <?php echo json_encode($chartPlan, 15, 512) ?>;

    const ctx = document.getElementById('progressChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Actual',
                    data: actualData,
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79,70,229,.1)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#4f46e5',
                    spanGaps: true,
                },
                {
                    label: 'Plan Target',
                    data: planData,
                    borderColor: '#10b981',
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    borderDash: [6, 4],
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#10b981',
                    spanGaps: true,
                }
            ]
        },
        options: {
            responsive: true,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { position: 'top' },
                tooltip: {
                    callbacks: {
                        label: ctx => `${ctx.dataset.label}: ${ctx.parsed.y ?? 'No data'} cigarettes`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 },
                    grid: { color: '#f1f5f9' }
                },
                x: {
                    grid: { color: '#f1f5f9' }
                }
            }
        }
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\lytho\Downloads\ez\quitbuddy_fixed_v2\quitbuddy\resources\views/dashboard/index.blade.php ENDPATH**/ ?>