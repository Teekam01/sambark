<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo e($title ?? 'GR SILVER DESIGNS'); ?></title>

    <!-- SEO -->
    <meta name="description" content="Dashnix Admin Dashboard Template">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Theme Mode -->
    <meta name="theme-style-mode" content="1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <!-- Favicon -->
    <link rel="shortcut icon" href="<?php echo e(URL::asset('assets/admin/images/logo/favicon.svg')); ?>" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="<?php echo e(URL::asset('assets/admin/css/vendor/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(URL::asset('assets/admin/css/vendor/animate.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(URL::asset('assets/admin/css/vendor/spacing.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(URL::asset('assets/admin/css/vendor/magnific-popup.css')); ?>">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <!-- Custom Blade styles -->
    <?php echo $__env->yieldPushContent('style'); ?>

    <!-- Main CSS -->
    <link rel="stylesheet" href="<?php echo e(URL::asset('assets/admin/css/main.css')); ?>">
</head>

<body class="body-area">

    <!-- Dashboard page wrapper start -->
    <div class="page">

        <!-- Sidebar -->
        <?php echo $__env->make('admin.components.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- Topbar -->
        <?php echo $__env->make('admin.components.topbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- Main content -->
        <?php echo $__env->yieldContent('content'); ?>

        <!-- Footer -->
        <?php echo $__env->make('admin.components.footerbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- Search Modal -->
        <div class="modal fade" id="searchModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="input-group">
                            <input type="search" class="form-control" placeholder="Search...">
                            <button class="btn btn-primary" type="button" id="button-addon1">
                                <i class="ri-search-line"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- Dashboard page wrapper end -->


    <!-- JS -->
    <script src="<?php echo e(asset('assets/admin/js/vendor/jquery-3.7.0.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/admin/js/vendor/bootstrap.bundle.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/admin/js/plugins/developer.js')); ?>"></script>


    
    <script src="https://unpkg.com/just-validate@latest/dist/just-validate.production.min.js"></script>
    <script src="<?php echo e(asset('assets/admin/js/plugins/validation.js')); ?>"></script>


    
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="<?php echo e(asset('assets/admin/js/plugins/toastify/message.js')); ?>"></script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH D:\xampp8.2\htdocs\Sam\app\resources\views/layouts/admin.blade.php ENDPATH**/ ?>