<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config('app.name', 'QuitBuddy')); ?> - <?php echo $__env->yieldContent('title', 'Dashboard'); ?></title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #818cf8;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
        }

        body {
            background-color: #f1f5f9;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        .navbar-brand span {
            font-weight: 800;
            font-size: 1.4rem;
            background: linear-gradient(135deg, #4f46e5, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .navbar {
            background: #fff !important;
            box-shadow: 0 1px 3px rgba(0,0,0,.08);
        }

        .sidebar {
            width: 240px;
            min-height: calc(100vh - 56px);
            background: #fff;
            border-right: 1px solid #e2e8f0;
            padding-top: 1.5rem;
        }

        .sidebar .nav-link {
            color: #64748b;
            border-radius: 8px;
            margin: 2px 12px;
            padding: 10px 14px;
            font-weight: 500;
            transition: all .15s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #ede9fe;
            color: var(--primary);
        }

        .sidebar .nav-link i {
            width: 20px;
            margin-right: 8px;
        }

        .main-content {
            flex: 1;
            padding: 2rem;
            overflow-y: auto;
        }

        .stat-card {
            border: none;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,.06);
            transition: transform .15s, box-shadow .15s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,.1);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: #4338ca;
            border-color: #4338ca;
        }

        .alert {
            border-radius: 12px;
            border: none;
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,.06);
        }

        .progress {
            border-radius: 100px;
            height: 10px;
        }

        /* Chat styles */
        .chat-bubble {
            max-width: 78%;
            border-radius: 18px;
            padding: 10px 16px;
            margin-bottom: 8px;
            line-height: 1.5;
        }

        .chat-bubble.user {
            background: var(--primary);
            color: #fff;
            margin-left: auto;
            border-bottom-right-radius: 4px;
        }

        .chat-bubble.assistant {
            background: #f1f5f9;
            color: #1e293b;
            border-bottom-left-radius: 4px;
        }

        <?php echo $__env->yieldContent('extra-css'); ?>
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?php echo e(route('dashboard')); ?>">
            <span>🚭 QuitBuddy</span>
        </a>

        <div class="ms-auto d-flex align-items-center gap-3">
            <?php if(auth()->guard()->check()): ?>
                <span class="text-muted small"><?php echo e(Auth::user()->name); ?></span>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            <?php endif; ?>

            <?php if(auth()->guard()->guest()): ?>
                <a href="<?php echo e(route('login')); ?>" class="btn btn-sm btn-primary">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Layout wrapper -->
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar d-none d-md-block">
        <nav class="nav flex-column">
            <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a class="nav-link <?php echo e(request()->routeIs('chat.*') ? 'active' : ''); ?>" href="<?php echo e(route('chat.index')); ?>">
                <i class="bi bi-chat-heart"></i> AI Coach
            </a>
            <a class="nav-link <?php echo e(request()->routeIs('settings.*') ? 'active' : ''); ?>" href="<?php echo e(route('settings.index')); ?>">
                <i class="bi bi-gear"></i> Settings
            </a>
        </nav>

        <hr class="mx-3 mt-4">

        <div class="px-4 py-2">
            <p class="small text-muted mb-1"><strong>Quick tip</strong></p>
            <p class="small text-muted">Drink water when a craving hits — it really helps! 💧</p>
        </div>
    </div>

    <!-- Main content -->
    <main class="main-content">
        <!-- Mobile nav -->
        <div class="d-md-none mb-3">
            <div class="d-flex gap-2">
                <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-sm <?php echo e(request()->routeIs('dashboard') ? 'btn-primary' : 'btn-outline-secondary'); ?>">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="<?php echo e(route('chat.index')); ?>" class="btn btn-sm <?php echo e(request()->routeIs('chat.*') ? 'btn-primary' : 'btn-outline-secondary'); ?>">
                    <i class="bi bi-chat-heart"></i> Coach
                </a>
                <a href="<?php echo e(route('settings.index')); ?>" class="btn btn-sm <?php echo e(request()->routeIs('settings.*') ? 'btn-primary' : 'btn-outline-secondary'); ?>">
                    <i class="bi bi-gear"></i> Settings
                </a>
            </div>
        </div>

        <!-- Flash messages -->
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i><?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\lytho\Downloads\ez\quitbuddy_fixed_v2\quitbuddy\resources\views/layouts/app.blade.php ENDPATH**/ ?>