<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config('app.name', 'QuitBuddy')); ?> - <?php echo $__env->yieldContent('title', 'Welcome'); ?></title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4f46e5 0%, #818cf8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,.15);
            padding: 2.5rem;
            width: 100%;
            max-width: 440px;
        }

        .auth-logo {
            font-size: 2rem;
            font-weight: 900;
            background: linear-gradient(135deg, #4f46e5, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79,70,229,.15);
        }

        .btn-primary {
            background: #4f46e5;
            border-color: #4f46e5;
            border-radius: 10px;
            padding: 10px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: #4338ca;
            border-color: #4338ca;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px 14px;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="text-center mb-4">
            <div class="auth-logo">🚭 QuitBuddy</div>
            <p class="text-muted small mt-1">Your journey to a smoke-free life</p>
        </div>

        <?php echo e($slot); ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\Users\lytho\Downloads\ez\quitbuddy_fixed_v2\quitbuddy\resources\views/layouts/guest.blade.php ENDPATH**/ ?>