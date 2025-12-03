<div class="card">
    <div class="card-header">
        <h4 class="card-title"> Add New Short Link.</h4>
    </div>

    <div class="card-body pt-15">
        <form class="row gy-15 validate_form" id="shortUrlForm" action="<?php echo e(route('shorturl.store')); ?>">
            <div class="col-md-6">
                <label class="form-label">Original URL</label>
                <input type="url" class="form-control" name="url"
                    placeholder="Enter the original URL (e.g., https://example.com)">
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary">Generate URL</button>
            </div>
        </form>
    </div>
</div>


<script>
    $(document).on('submit', '#shortUrlForm', function(e) {
        e.preventDefault();

        let form = $(this);
        let url = form.attr('action');
        let formData = form.serialize();

        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        $.ajax({
            type: "POST",
            url: url,
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "X-CSRF-TOKEN": csrfToken
            }, // ✅ FIXED missing comma

            data: formData,

            beforeSend: function() {
                form.find('button[type="submit"]').prop('disabled', true).text('Processing...');
            },

            success: function(response) {
                if (response.status === true) {
                    successToast(response.message || "Action completed successfully!");
                    $('#app_gloval_modal').modal('hide');
                    $('#datatable').DataTable().ajax.reload(null, false);


                } else {
                    errorToast(response.message || "Something went wrong!");
                }
                form[0].reset();
            },

            error: function(xhr) {
                let error = xhr.responseJSON?.message || "Something went wrong!";
                errorToast(error);
            },

            complete: function() {
                form.find('button[type="submit"]').prop('disabled', false).text('Generate URL');
            }
        });
    });
</script>
<?php /**PATH D:\xampp8.2\htdocs\Sam\app\resources\views/admin/sort_url/form.blade.php ENDPATH**/ ?>