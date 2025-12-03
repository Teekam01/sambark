// =============================
// GLOBAL VALIDATION + AJAX FILE (Optimized)
// =============================
document.addEventListener("DOMContentLoaded", function () {

    // ---------- ALL RULES ----------
    const RULES = {
        email: [
            { rule: 'required', errorMessage: 'Email is required' },
            { rule: 'email', errorMessage: 'Enter a valid email' },
            { rule: 'maxLength', value: 50, errorMessage: 'Max 50 characters allowed' }
        ],
        name: [
            { rule: 'required', errorMessage: 'Name is required' },
            { rule: 'minLength', value: 3, errorMessage: 'Minimum 3 characters' },
            { rule: 'maxLength', value: 30, errorMessage: 'Maximum 30 characters' }
        ],

        url: [
            { rule: 'required', errorMessage: 'URL is required' },
            { rule: 'url', errorMessage: 'Enter a valid URL (example: https://example.com)' },
            { rule: 'maxLength', value: 255, errorMessage: 'Maximum 255 characters allowed' }
        ],




        password: [
            { rule: 'required', errorMessage: 'Password is required' },
            { rule: 'minLength', value: 6, errorMessage: 'Minimum 6 characters' },
            { rule: 'maxLength', value: 30, errorMessage: 'Maximum 30 characters' },
            { rule: 'customRegexp', value: /[a-z]/, errorMessage: 'Must contain lowercase letter' },
            { rule: 'customRegexp', value: /[A-Z]/, errorMessage: 'Must contain uppercase letter' },
            { rule: 'customRegexp', value: /[0-9]/, errorMessage: 'Must contain a number' },
            { rule: 'customRegexp', value: /[!@#$%^&*(),.?":{}|<>]/, errorMessage: 'Must contain special character' },
            { rule: 'customRegexp', value: /^\S+$/, errorMessage: 'Spaces are not allowed' }
        ],
        confirm_password: [
            { rule: 'required', errorMessage: 'Confirm password is required' },
            {
                rule: 'custom',
                errorMessage: 'Passwords do not match',
                validator: (value, fields) => value === fields['#password'].elem.value
            }
        ]
    };

    // ---------- SELECT ALL FORMS ----------
    document.querySelectorAll('.validate_form').forEach((form) => {

        const validator = new JustValidate(form, {
            errorFieldCssClass: 'is-invalid',
            successFieldCssClass: 'is-valid',
        });

        // ---------- ADD RULES ----------
        form.querySelectorAll('[name]').forEach((input) => {
            const r = RULES[input.name];
            if (r) validator.addField(`[name="${input.name}"]`, r);
        });

        // ---------- AJAX SUBMIT ----------
        validator.onSuccess(async function () {
            const action = form.action;
            const method = form.method || "POST";
            const formData = new FormData(form);
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const submitBtn = form.querySelector('[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            try {
                const response = await fetch(action, {
                    method,
                    body: formData,
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        "X-CSRF-TOKEN": csrfToken
                    }
                });


                const data = await response.json().catch(() => ({}));

                // -------- TOAST BASED ON RESPONSE --------
                if (data.status === true) {
                    successToast(data.message || "Action completed successfully!");
                } else {
                    errorToast(data.message || "Something went wrong!");
                }

                // -------- REDIRECT IF VALID URL --------
                if (data.redirect_url && data.redirect_url.trim() !== "") {
                    window.location.href = data.redirect_url;
                }

            } catch (err) {
                console.log("AJAX Error:", err);
                errorToast("Failed to submit form! Please try again.");
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });

    });
});
