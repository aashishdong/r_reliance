"use strict";

/**
 * Generic Form Validation Helper
 * Initializes Metronic FormValidation based on declarative data attributes or standard HTML5 attributes.
 * 
 * Usage:
 * initFormValidation('my_form_id', {
 *    'field_name': { validators: { ... } } // Optional custom overrides
 * });
 * 
 * Automatically detects:
 * - required
 * - type="email"
 * - type="url"
 * - min/max/step (for numbers, future enhancement)
 */

var ValidationHelper = function() {
    return {
        init: function(formId, customFields = {}) {
            const form = document.getElementById(formId);
            if (!form) return;

            const submitButton = form.querySelector('[type="submit"]');
            let fields = {};

            // Auto-detect fields from inputs
            const inputs = form.querySelectorAll('input[name], textarea[name], select[name]');
            inputs.forEach(input => {
                const name = input.name;
                if (!name || name === '_token' || name === '_method') return;

                let validators = {};

                // Required
                if (input.hasAttribute('required') || input.classList.contains('required')) {
                    validators.notEmpty = {
                        message: 'This field is required'
                    };
                }

                // Email
                if (input.type === 'email') {
                    validators.emailAddress = {
                        message: 'The value is not a valid email address'
                    };
                }

                // URL
                if (input.type === 'url') {
                    validators.uri = {
                        message: 'The website address is not valid'
                    };
                }

                // Integer/Number (Basic heuristic)
                if (input.type === 'number') {
                     validators.numeric = {
                        message: 'The value is not a valid number'
                    };
                }

                // Merge with existing validators for this field if any found
                if (Object.keys(validators).length > 0) {
                    fields[name] = { validators: validators };
                }
            });

            // Merge custom fields configuration (allows overriding or adding complex rules)
            // Using deep merge or simple spread? Simple spread for now.
            // Note: If you want to Append rules, you'd need deep merge. Here we overwrite if name exists.
            fields = { ...fields, ...customFields };

            // Initialize FormValidation
            var validator = FormValidation.formValidation(
                form,
                {
                    fields: fields,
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

            // Handle Submit
            if (submitButton) {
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
                                }, 1000); // 1s delay for visual effect
                            } else {
                                Swal.fire({
                                    text: "Sorry, looks like there are some errors detected, please try again.",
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
            }
            
            return validator;
        }
    };
}();
