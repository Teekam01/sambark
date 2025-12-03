
<?php $__env->startPush('style'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/admin/css/plugins/simplebar.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/admin/css/plugins/waves.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/admin/css/plugins/nano.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/admin/css/plugins/line-awesome.min.css')); ?>">
    
    <link rel="stylesheet" href="<?php echo e(asset('assets/admin/css/plugins/tabler-icons.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/admin/css/plugins/jsvectormap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/admin/css/plugins/swiper.min.css')); ?>">
<?php $__env->stopPush(); ?>


<?php $__env->startSection('content'); ?>
    <div class="app-content-area">
        <div class="app-content-wrap">
            <div class="container-fluid">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header justify-between">
                            <h4 class="">Recent Orders</h4>
                            <div class="card-dropdown">
                                <div class="dropdown">
                                    <a class="card-dropdown-icon" href="javascript:void(0);" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="ri-more-2-fill"></i>
                                    </a>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="javascript:void(0);">This Week</a>
                                        <a class="dropdown-item" href="javascript:void(0);">Last Week</a>
                                        <a class="dropdown-item" href="javascript:void(0);">This Month</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-15">
                            <div class="table-responsive">
                                <table class="table text-nowrap w-100">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Customer</th>
                                            <th>Product</th>
                                            <th>Quantity</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Rating</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><a href="ecommerce-order-details.html">#DN-2024-001</a></td>
                                            <td>
                                                <div class="d-flex-items gap-10">
                                                    <div class="avatar avatar-md radius-100">
                                                        <img class="radius-100"
                                                            src="<?php echo e(URL::asset('assets/admin/images/avatar/avatar-thumb-001.webp')); ?>"
                                                            alt="image not found">
                                                    </div>
                                                    <div>
                                                        <h6>Sarah Johnson</h6>
                                                        <span class="fs-12 text-muted"><a
                                                                href="https://demo.topylo.com/cdn-cgi/l/email-protection"
                                                                class="__cf_email__"
                                                                data-cfemail="6c1f0d1e0d04060304021f03022c010d0500420f0301">[email&#160;protected]</a></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex-items gap-10">
                                                    <div class="avatar avatar-md radius-6">
                                                        <img class="radius-6"
                                                            src="<?php echo e(URL::asset('assets/admin/images/product/item3.png')); ?>"
                                                            alt="image not found">
                                                    </div>
                                                    <span class="fw-6 text-muted">Wireless Earbuds Pro</span>
                                                </div>
                                            </td>
                                            <td>1</td>
                                            <td>$129.99</td>
                                            <td><span class="badge bg-label-success">Delivered</span></td>
                                            <td>
                                                <div class="rating">
                                                    <i class="ri-star-fill text-warning"></i>
                                                    <i class="ri-star-fill text-warning"></i>
                                                    <i class="ri-star-fill text-warning"></i>
                                                    <i class="ri-star-fill text-warning"></i>
                                                    <i class="ri-star-half-fill text-warning"></i>
                                                    <span class="ms-1">4.5</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex-items gap-10">
                                                    <a class="btn-icon btn-success-light"
                                                        href="ecommerce-order-details.html" data-bs-toggle="tooltip"
                                                        data-bs-placement="top" data-bs-title="View">
                                                        <i class="ri-eye-line"></i>
                                                    </a>
                                                    <a class="btn-icon btn-info-light" href="ecommerce-order-details.html"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        data-bs-title="Edit">
                                                        <i class="ri-edit-line"></i>
                                                    </a>
                                                    <a class="btn-icon btn-danger-light" href="javascript:void(0);"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        data-bs-title="Delete">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td><a href="ecommerce-order-details.html">#DN-2024-002</a></td>
                                            <td>
                                                <div class="d-flex-items gap-10">
                                                    <div class="avatar avatar-md radius-100">
                                                        <img class="radius-100"
                                                            src="<?php echo e(URL::asset('assets/admin/images/avatar/avatar-thumb-002.webp')); ?>"
                                                            alt="image not found">
                                                    </div>
                                                    <div>
                                                        <h6>Michael Kim</h6>
                                                        <span class="fs-12 text-muted"><a
                                                                href="https://demo.topylo.com/cdn-cgi/l/email-protection"
                                                                class="__cf_email__"
                                                                data-cfemail="bbc8dac9dad3d1d4d3d5c8d4d5fbd6dad2d795d8d4d6">[email&#160;protected]</a></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex-items gap-10">
                                                    <div class="avatar avatar-md radius-6">
                                                        <img class="radius-6"
                                                            src="<?php echo e(URL::asset('assets/admin/images/product/item4.png')); ?>"
                                                            alt="image not found">
                                                    </div>
                                                    <span class="fw-6 text-muted">Smart Watch Series 5</span>
                                                </div>
                                            </td>
                                            <td>1</td>
                                            <td>$129.99</td>
                                            <td><span class="badge bg-label-info">Shipped</span></td>
                                            <td>
                                                <div class="rating">
                                                    <i class="ri-star-fill text-warning"></i>
                                                    <i class="ri-star-fill text-warning"></i>
                                                    <i class="ri-star-fill text-warning"></i>
                                                    <i class="ri-star-fill text-warning"></i>
                                                    <i class="ri-star-half-fill text-warning"></i>
                                                    <span class="ms-1">4.5</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex-items gap-10">
                                                    <a class="btn-icon btn-success-light"
                                                        href="ecommerce-order-details.html" data-bs-toggle="tooltip"
                                                        data-bs-placement="top" data-bs-title="View">
                                                        <i class="ri-eye-line"></i>
                                                    </a>
                                                    <a class="btn-icon btn-info-light" href="ecommerce-order-details.html"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        data-bs-title="Edit">
                                                        <i class="ri-edit-line"></i>
                                                    </a>
                                                    <a class="btn-icon btn-danger-light" href="javascript:void(0);"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        data-bs-title="Delete">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td><a href="ecommerce-order-details.html">#DN-2024-003</a></td>
                                            <td>
                                                <div class="d-flex-items gap-10">
                                                    <div class="avatar avatar-md radius-100">
                                                        <img class="radius-100"
                                                            src="<?php echo e(URL::asset('assets/admin/images/avatar/avatar-thumb-003.webp')); ?>"
                                                            alt="image not found">
                                                    </div>
                                                    <div>
                                                        <h6>Emily Chen</h6>
                                                        <span class="fs-12 text-muted"><a
                                                                href="https://demo.topylo.com/cdn-cgi/l/email-protection"
                                                                class="__cf_email__"
                                                                data-cfemail="83f0e2f1e2ebe9ecebedf0ecedc3eee2eaefade0ecee">[email&#160;protected]</a></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex-items gap-10">
                                                    <div class="avatar avatar-md radius-6">
                                                        <img class="radius-6"
                                                            src="<?php echo e(URL::asset('assets/admin/images/product/item5.png')); ?>"
                                                            alt="image not found">
                                                    </div>
                                                    <span class="fw-6 text-muted">Bluetooth Speaker</span>
                                                </div>
                                            </td>
                                            <td>1</td>
                                            <td>$129.99</td>
                                            <td><span class="badge bg-label-warning">Processing</span></td>
                                            <td>
                                                <div class="rating">
                                                    <i class="ri-star-line text-muted"></i>
                                                    <i class="ri-star-line text-muted"></i>
                                                    <i class="ri-star-line text-muted"></i>
                                                    <i class="ri-star-line text-muted"></i>
                                                    <i class="ri-star-line text-muted"></i>
                                                    <span class="ms-1">-</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex-items gap-10">
                                                    <a class="btn-icon btn-success-light"
                                                        href="ecommerce-order-details.html" data-bs-toggle="tooltip"
                                                        data-bs-placement="top" data-bs-title="View">
                                                        <i class="ri-eye-line"></i>
                                                    </a>
                                                    <a class="btn-icon btn-info-light" href="ecommerce-order-details.html"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        data-bs-title="Edit">
                                                        <i class="ri-edit-line"></i>
                                                    </a>
                                                    <a class="btn-icon btn-danger-light" href="javascript:void(0);"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        data-bs-title="Delete">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td><a href="ecommerce-order-details.html">#DN-2024-004</a></td>
                                            <td>
                                                <div class="d-flex-items gap-10">
                                                    <div class="avatar avatar-md radius-100">
                                                        <img class="radius-100"
                                                            src="<?php echo e(URL::asset('assets/admin/images/avatar/avatar-thumb-004.webp')); ?>"
                                                            alt="image not found">
                                                    </div>
                                                    <div>
                                                        <h6>David Lopez</h6>
                                                        <span class="fs-12 text-muted"><a
                                                                href="https://demo.topylo.com/cdn-cgi/l/email-protection"
                                                                class="__cf_email__"
                                                                data-cfemail="c4b7a5b6a5acaeabacaab7abaa84a9a5ada8eaa7aba9">[email&#160;protected]</a></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex-items gap-10">
                                                    <div class="avatar avatar-md radius-6">
                                                        <img class="radius-6"
                                                            src="<?php echo e(URL::asset('assets/admin/images/product/item6.png')); ?>"
                                                            alt="image not found">
                                                    </div>
                                                    <span class="fw-6 text-muted">Gaming Mouse</span>
                                                </div>
                                            </td>
                                            <td>1</td>
                                            <td>$129.99</td>
                                            <td><span class="badge bg-label-danger">Returned</span></td>
                                            <td>
                                                <div class="rating">
                                                    <i class="ri-star-fill text-warning"></i>
                                                    <i class="ri-star-line text-warning"></i>
                                                    <i class="ri-star-line text-warning"></i>
                                                    <i class="ri-star-line text-warning"></i>
                                                    <i class="ri-star-line text-warning"></i>
                                                    <span class="ms-1">4.5</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex-items gap-10">
                                                    <a class="btn-icon btn-success-light"
                                                        href="ecommerce-order-details.html" data-bs-toggle="tooltip"
                                                        data-bs-placement="top" data-bs-title="View">
                                                        <i class="ri-eye-line"></i>
                                                    </a>
                                                    <a class="btn-icon btn-info-light" href="ecommerce-order-details.html"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        data-bs-title="Edit">
                                                        <i class="ri-edit-line"></i>
                                                    </a>
                                                    <a class="btn-icon btn-danger-light" href="javascript:void(0);"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        data-bs-title="Delete">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td><a href="ecommerce-order-details.html">#DN-2024-005</a></td>
                                            <td>
                                                <div class="d-flex-items gap-10">
                                                    <div class="avatar avatar-md radius-100">
                                                        <img class="radius-100"
                                                            src="<?php echo e(URL::asset('assets/admin/images/avatar/avatar-thumb-005.webp')); ?>"
                                                            alt="image not found">
                                                    </div>
                                                    <div>
                                                        <h6>Jessica Williams</h6>
                                                        <span class="fs-12 text-muted"><a
                                                                href="https://demo.topylo.com/cdn-cgi/l/email-protection"
                                                                class="__cf_email__"
                                                                data-cfemail="4d3e2c3f2c25272225233e22230d202c2421632e2220">[email&#160;protected]</a></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex-items gap-10">
                                                    <div class="avatar avatar-md radius-6">
                                                        <img class="radius-6"
                                                            src="<?php echo e(URL::asset('assets/admin/images/product/item7.png')); ?>"
                                                            alt="image not found">
                                                    </div>
                                                    <span class="fw-6 text-muted">Fitness Tracker</span>
                                                </div>
                                            </td>
                                            <td>1</td>
                                            <td>$129.99</td>
                                            <td><span class="badge bg-label-danger">On Hold</span></td>
                                            <td>
                                                <div class="rating">
                                                    <i class="ri-star-line text-muted"></i>
                                                    <i class="ri-star-line text-muted"></i>
                                                    <i class="ri-star-line text-muted"></i>
                                                    <i class="ri-star-line text-muted"></i>
                                                    <i class="ri-star-line text-muted"></i>
                                                    <span class="ms-1">-</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex-items gap-10">
                                                    <a class="btn-icon btn-success-light"
                                                        href="ecommerce-order-details.html" data-bs-toggle="tooltip"
                                                        data-bs-placement="top" data-bs-title="View">
                                                        <i class="ri-eye-line"></i>
                                                    </a>
                                                    <a class="btn-icon btn-info-light" href="ecommerce-order-details.html"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        data-bs-title="Edit">
                                                        <i class="ri-edit-line"></i>
                                                    </a>
                                                    <a class="btn-icon btn-danger-light" href="javascript:void(0);"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        data-bs-title="Delete">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>
    <script src="<?php echo e(asset('assets/admin/js/vendor/bootstrap.bundle.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/admin/js/plugins/popper.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/admin/js/plugins/simplebar.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/admin/js/plugins/simplebar-active.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/admin/js/vendor/height-equal.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/admin/js/vendor/isotope.pkgd.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/admin/js/vendor/magnific-popup.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/admin/js/vendor/backtotop.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/admin/js/plugins/smooth-scrollbar.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/admin/js/plugins/apexcharts.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/admin/js/plugins/jsvectormap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/admin/js/plugins/world-merc.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/admin/js/plugins/swiper.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/admin/js/vendor/ecommerce-dashboard.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/admin/js/main.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/admin/js/vendor/sidebar.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp8.2\htdocs\Sam\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>