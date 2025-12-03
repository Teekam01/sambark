$(document).ready(function () {

    $(document).on("click", ".click_ajax_button", function (e) {
        e.preventDefault();

        let btn = $(this);
        let url = btn.data("url");
        let method = btn.data("method") || "POST";
        let redirect = btn.data("redirect") || null;
        let confirmMsg = btn.data("confirm") || null;

        // Confirm dialog
        if (confirmMsg && !confirm(confirmMsg)) {
            return false;
        }

        let csrfToken = $('meta[name="csrf-token"]').attr("content");

        // Disable button
        btn.prop("disabled", true);
        let oldHtml = btn.html();
        btn.html(`<span class="spinner-border spinner-border-sm"></span> Processing...`);

        $.ajax({
            url: url,
            type: method,
            headers: {
                "X-CSRF-TOKEN": csrfToken,
                "X-Requested-With": "XMLHttpRequest"
            },
            success: function (data) {

                if (data.status) {
                    successToast(data.message || "Success"); // your toast
                } else {
                    errorToast(data.message || "Something went wrong!");
                }

                // Redirect if exists
                if (data.redirect_url || redirect) {
                    setTimeout(() => {
                        window.location.href = data.redirect_url || redirect;
                    }, 500);
                }
            },
            error: function (xhr) {
                errorToast("Request failed! Try again.");
                console.error(xhr.responseText);
            },
            complete: function () {
                btn.prop("disabled", false);
                btn.html(oldHtml);
            }
        });

    });




    $(document).on('click', '.modal_open', function (event) {
        event.preventDefault();


        var url = $(this).attr("href");

        var $ajaxResponse = $('.modal_content');
        var $manageDataModel = $('#app_gloval_modal');



        $.ajax({
            url: url,
            type: 'GET', // Use uppercase for HTTP methods
            dataType: 'html',
            success: function (data) {
                // Clear the previous content before appending new data
                $ajaxResponse.empty();
                $manageDataModel.modal('show');
                $ajaxResponse.html(data);
            },
            error: function (xhr, status, error) {
                // Log the error details
                console.error(error);
            }
        });
    });




});
