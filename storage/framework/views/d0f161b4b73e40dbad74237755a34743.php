<div class="card">
    <div class="card-header">
        <h4 class="card-title">Invite User to Company</h4>
    </div>

    <div class="card-body pt-15">
        <form class="row gy-15 validate_form" id="inviteForm" action="<?php echo e(route('company.invite.store')); ?>">

            <div class="col-md-6">
                <label class="form-label">Select Company</label>
                <select name="company_id" class="form-control" required>
                    <!-- <option value="">-- Select Company --</option> -->
                    <?php $__currentLoopData = $companies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($company->id); ?>" selected><?php echo e($company->name); ?> (<?php echo e($company->email); ?>)</option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Invite Email</label>
                <input type="email" class="form-control" name="email" placeholder="Enter user email" required>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary btn-submit">Send Invite</button>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).on('submit', '#inviteForm', function(e) {
        e.preventDefault();

        let form = $(this);
        let url = form.attr('action');
        let formData = form.serialize();
        const csrfToken = $('meta[name="csrf-token"]').attr('content');

        $.ajax({
            type: "POST",
            url: url,
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "X-CSRF-TOKEN": csrfToken
            },
            data: formData,

            beforeSend: function() {
                form.find(".btn-submit").prop('disabled', true).text('Sending...');
            },

            success: function(response) {
                if (response.status === true) {
                    successToast(response.message || "Invitation sent successfully!");
                    $('#app_gloval_modal').modal('hide');
                    $('#datatable').DataTable().ajax.reload(null, false);
                } else {
                    errorToast(response.message || "Something went wrong!");
                }
                form[0].reset();
            },

            error: function(xhr) {
                let err = xhr.responseJSON?.message || "Something went wrong!";
                errorToast(err);
            },

            complete: function() {
                form.find(".btn-submit").prop('disabled', false).text('Send Invite');
            }
        });
    });
</script><?php /**PATH D:\xampp8.2\htdocs\Sam\app\resources\views/admin/company/form.blade.php ENDPATH**/ ?>