

<?php $__env->startPush('style'); ?>
    <link rel="stylesheet" href="<?php echo e(URL::asset('assets/admin/js/plugins/datatables/datatables.min.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="app-content-area">
        <div class="app-content-wrap">
            <div class="container-fluid">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header justify-between">
                            <h4 class="">Companies</h4>

                            <div class="col-auto text-end float-end ms-auto download-grp">
                                <a href="<?php echo e(route('company.form')); ?>" class="btn btn-outline-primary btn-sm modal_open">
                                    Invite User
                                </a>
                            </div>
                        </div>

                        <div class="card-body pt-15">
                            <div class="table-responsive">
                                <table id="datatable" class="display table" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Total Users</th>
                                            <th>Total Generated Links</th>
                                            <th>Total URL Hits</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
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
    <script src="<?php echo e(URL::asset('assets/admin/js/plugins/datatables/jquery.dataTables.min.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('assets/admin/js/plugins/datatables/datatables.min.js')); ?>"></script>

    <script>
        $(document).ready(function() {

            $('#datatable').DataTable({
                processing: true,
                serverSide: true,
                lengthMenu: [10, 20, 50, 100],

                order: [
                    [6, 'desc']
                ],

                ajax: {
                    url: "<?php echo e(route('company.index')); ?>",
                    type: "GET",
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                },

                columns: [{
                        data: 'id',
                        name: 'id',
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'users_count',
                        name: 'users_count',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'total_generate_link',
                        name: 'total_generate_link',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'total_url_hit',
                        name: 'total_url_hit',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    }
                ],
            });

        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\xampp8.2\htdocs\Sam\app\resources\views/admin/company/index.blade.php ENDPATH**/ ?>