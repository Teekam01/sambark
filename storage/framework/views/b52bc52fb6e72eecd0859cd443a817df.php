
<?php $__env->startSection('content'); ?>
    <div class="app-content-area">
        <div class="app-content-wrap">
            <div class="container-fluid">

                <h4 class="mb-4">Your Invitations</h4>

                <?php $__empty_1 = true; $__currentLoopData = $invitations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invite): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="d-flex align-items-center justify-content-between p-3 mb-3 shadow-sm rounded bg-white">

                        <div>
                            <h6 class="mb-1">
                                <strong><?php echo e($invite->user->name); ?></strong> has invited you to join the company
                            </h6>
                            <p class="text-muted mb-0">
                                If you want to join, please accept the invitation.
                            </p>
                        </div>

                        <div class="d-flex">
                            <a href="<?php echo e(route('invite.accept', $invite->token)); ?>" class="btn btn-success me-2">
                                Accept
                            </a>

                            <a href="<?php echo e(route('invite.reject', $invite->token)); ?>" class="btn btn-danger">
                                Reject
                            </a>
                        </div>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-muted">You have no pending invitations.</p>
                <?php endif; ?>

                
                <div class="mt-5">
                    <h5>Default Users for Testing (after seeding the database, these users work properly)</h5>
                    <table class="table table-bordered mt-2">
                        <thead>
                            <tr>
                                <th>Role</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Password</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>SuperAdmin</td>
                                <td>Super Admin</td>
                                <td>super_admin@gmail.com</td>
                                <td>SuperAdmin@123</td>
                            </tr>
                            <tr>
                                <td>Admin</td>
                                <td>Admin User</td>
                                <td>admin@gmail.com</td>
                                <td>Admin@123</td>
                            </tr>
                            <tr>
                                <td>Member</td>
                                <td>Member User</td>
                                <td>member@gmail.com</td>
                                <td>Member@123</td>
                            </tr>
                            <tr>
                                <td>Sales</td>
                                <td>Sales User</td>
                                <td>sales@gmail.com</td>
                                <td>Sales@123</td>
                            </tr>
                            <tr>
                                <td>Manager</td>
                                <td>Manager User</td>
                                <td>manager@gmail.com</td>
                                <td>Manager@123</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp8.2\htdocs\Sam\app\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>