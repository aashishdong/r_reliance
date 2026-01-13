<script src="{{ asset('assets/js/custom/validation-helper.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Validation Helper
        ValidationHelper.init('kt_authors_form', {
            'books_published': {
                validators: {
                    integer: {
                        message: 'The value is not a valid integer'
                    }
                }
            },
            'slug': { // Custom rule for slug if needed, though usually standard
                 validators: {
                    notEmpty: {
                        message: 'Slug is required'
                    }
                 }
            }
        });
    });
</script>
