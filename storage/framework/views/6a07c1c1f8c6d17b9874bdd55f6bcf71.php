<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Define form element
        const form = document.getElementById('kt_books_form');

        // Init form validation rules
        var validator = FormValidation.formValidation(
            form,
            {
                fields: {
                    'title': {
                        validators: {
                            notEmpty: {
                                message: 'Book title is required'
                            }
                        }
                    },
                    'author_id': {
                        validators: {
                            notEmpty: {
                                message: 'Author is required'
                            }
                        }
                    },
                    'class': {
                        validators: {
                            notEmpty: {
                                message: 'Class/Grade is required'
                            }
                        }
                    },
                    'subject': {
                        validators: {
                            notEmpty: {
                                message: 'Subject is required'
                            }
                        }
                    },
                    'price': {
                        validators: {
                            notEmpty: {
                                message: 'Price is required'
                            },
                            numeric: {
                                message: 'The value is not a valid number'
                            }
                        }
                    }
                },

                plugins: {
                    trigger: new FormValidation.plugins.Trigger(),
                    bootstrap: new FormValidation.plugins.Bootstrap5({
                        rowSelector: '.fv-row',
                        eleInvalidClass: '',
                        eleValidClass: ''
                    })
                }
            }
        );

        // Submit button handler
        const submitButton = document.getElementById('kt_books_submit');
        submitButton.addEventListener('click', function (e) {
            e.preventDefault();

            if (validator) {
                validator.validate().then(function (status) {
                    if (status == 'Valid') {
                        submitButton.setAttribute('data-kt-indicator', 'on');
                        submitButton.disabled = true;

                        setTimeout(function () {
                            submitButton.removeAttribute('data-kt-indicator');
                            submitButton.disabled = false;
                            form.submit();
                        }, 1000);
                    } else {
                        Swal.fire({
                            text: "Please correct the errors before submitting.",
                            icon: "error",
                            buttonsStyling: false,
                            confirmButtonText: "Ok, got it!",
                            customClass: {
                                confirmButton: "btn btn-primary"
                            }
                        });
                    }
                });
            }
        });
    });
</script>
<?php /**PATH C:\Users\user\Documents\GitHub\reliance_backend\Modules/Books\resources/views/validation.blade.php ENDPATH**/ ?>