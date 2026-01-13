<div class="">
    <!-- Search Input -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <!-- Search Input -->
        <div class="gridjs-search flex-grow">
            <input type="search" placeholder="Type a keyword..." aria-label="Type a keyword..."
                class="gridjs-input gridjs-search-input form-control">
        </div>

        <!-- Add New Button -->
        <div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBookModal"
                id="add-new-book-btn">Add a New
                Book</button>
        </div>
    </div>
    <!-- Table -->
    <div id="table-search">
        <div role="complementary" class="gridjs gridjs-container" style="width: 100%;">
            <div class="gridjs-wrapper" style="height: auto; width: 100%;">
                <table role="grid" class="gridjs-table display" style="height: auto; width: 100%;" id="books-table">
                    <thead class="gridjs-thead">
                        <tr class="gridjs-tr">
                            <th class="gridjs-th">S.No.</th>
                            <th class="gridjs-th">Title</th>
                            <th class="gridjs-th">Class</th>
                            <th class="gridjs-th">Subject</th>
                            <th class="gridjs-th">Author</th>
                            <th class="gridjs-th">Price</th>
                            <th class="gridjs-th">Publication Year</th>
                            <th class="gridjs-th">ISBN No.</th>
                            <th class="gridjs-th">Language</th>
                            <th class="gridjs-th">Total Pages</th>
                            <th class="gridjs-th">Cover Images (click to enlarge)</th>
                            <th class="gridjs-th" style="width: 100px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="gridjs-tbody">

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="addBookModal" tabindex="-1" aria-labelledby="addBookModalLabel" aria-hidden="true">
    <div class="modal-dialog  modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addBookModalLabel">Add New Book</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @include('layouts.backend_components.components.partials.forms.add_book')
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $(document).on('click', '#add-new-book-btn', function() {
            $('#addBookModalLabel').text('Add New Book');
            $('#book-save-btn').text('Save'); // Change button text for adding a new book
            $('#addBookModal').modal('show'); // Show the modal
        });

        $('#addBookModal').on('hidden.bs.modal', function() {
            $('#book-form')[0].reset();
            $('#book-id').val(''); // Clear the hidden book ID field
            $('#addBookModal input').val('');
            $('#addBookModal select').val('');
            $('#addBookModal input').removeClass('is-invalid');
            $('#addBookModal select').removeClass('is-invalid');
        });

    </script>
    <script>
        $(document).ready(function() {
            let Booktable = $('#books-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('books.index') }}", // Route for fetching data
                    type: 'GET',
                },
                dom: '<"top"i>rt<"bottom"lp>',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'class',
                        name: 'class'
                    },
                    {
                        data: 'subject',
                        name: 'subject'
                    },
                    {
                        data: 'author_name',
                        name: 'author_name'
                    }, // Ensure this matches the name from the backend
                    {
                        data: 'price',
                        name: 'price'
                    },
                    {
                        data: 'publication_year',
                        name: 'publication_year'
                    },
                    {
                        data: 'isbn',
                        name: 'isbn'
                    },
                    {
                        data: 'language',
                        name: 'language'
                    },
                    {
                        data: 'total_pages',
                        name: 'total_pages'
                    },
                    {
                        data: 'cover_image',
                        name: 'cover_image',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            if (row.cover_image) {
                                const images = JSON.parse(row.cover_image);
                                const baseUrl =
                                "{{ env('APP_URL') }}"; // Get the base URL from your .env
                                return images.map(image => {
                                    const imgSrc =
                                        `${baseUrl}/${image.replace('public/', '')}`;
                                    return `<a href="${image}" class="viewbox">
                                  <img src="${image}" alt="Cover" class="img-thumbnail img-fluid" style="width: 50px; height: 50px;">
                                </a>`;
                                }).join(' ');
                            }
                            return 'No Images';
                        },
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                    <button type="button" class="btn btn-sm btn-light book-edit-btn" data-id="${row.id}" title="Edit">
                        <i class="bx bx-edit"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-light delete-btn_books" data-id="${row.id}" title="Delete">
                        <i class="bx bx-trash"></i>
                    </button>
                `;
                        },
                    },
                ],
                order: [
                    [0, 'desc']
                ],
            });
            $(document).on('click', '.viewbox', function(e) {
                e.preventDefault();
                $(this).viewbox(); // Open image in Viewbox
            });
            // Refresh the table after inserting new data
            $('#book-save-btn').on('click', function(e) {
                e.preventDefault();
                const formData = new FormData($('#book-form')[0]);
                let bookId = $('#book-id').val();

                const Bookurl = bookId ? '{{ route('books.update', ':id') }}'.replace(':id', bookId) :
                    '{{ route('books.store') }}';
                let method = bookId ? 'PUT' : 'POST';
                // Add _method=PUT for update requests
                if (bookId) {
                    formData.append('_method', 'PUT');
                }

                $.ajax({
                    url: Bookurl,
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        toastr.success(response.message);
                        if (!bookId) {
                            $('#book-form')[0].reset();
                        }
                        $('#addBookModal').modal('hide');
                        Booktable.ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        const errors = xhr.responseJSON.errors;
                        toastr.error(Object.values(errors).join('<br>'));
                        $('#addBookModal').find('.is-invalid').removeClass('is-invalid');

                        $.each(errors, function(field, messages) {
                            // Try to find the input with the field name directly
                            let input = $('#addBookModal').find('[name="' + field + '"]');
                            // If not found, try with an appended [] (for array fields)
                            if (!input.length) {
                                input = $('#addBookModal').find('[name="' + field + '[]"]');
                            }
                            input.addClass('is-invalid');
                        });
                    },
                });
            });
        });
    </script>
    <script>
        $(document).on('click', '.book-edit-btn', function() {
            const bookId = $(this).data('id');
            $('#addBookModal input').removeClass('is-invalid');
            $('#addBookModal select').removeClass('is-invalid');
            $('#addBookModalLabel').text('Edit Book');
            $('#book-save-btn').text('Update');
            $('#addBookModal').modal('show');
            // Fetch the book data
            $.ajax({
                url: `{{ route('books.show', ':id') }}`.replace(':id', bookId),
                method: 'GET',
                success: function(response) {
                    // Populate the form with the book data
                    $('#book-id').val(response.id);
                    $('#title').val(response.title);
                    $('#class').val(response.class);
                    $('#subject').val(response.subject);
                    $('#description').val(response.description);
                    $('#author').val(response.author_id);
                    $('#curriculum_alignment').val(response.curriculum_alignment);
                    $('#key_features').val(response.key_features);
                    $('#price').val(response.price);
                    $('#isbn').val(response.isbn);
                    $('#publication_year').val(response.publication_year);
                    $('#language').val(response.language);
                    $('#total_pages').val(response.total_pages);

                    const images = response.cover_image ? JSON.parse(response.cover_image) : [];
                    const imagePreviewContainer = $('#image-preview');
                    imagePreviewContainer.html(''); // Clear previous images
                    images.forEach(image => {
                        const imageUrl = `${image.replace('public/', '')}`;
                        imagePreviewContainer.append(`
                            <div class="preview-container">
                                <img src="${imageUrl}" class="img-fluid img-thumbnail" alt="Cover">
                                <span class="text-danger close-btn remove-image" data-image="${image}"><i class="bx bx-trash"></i></span>
                            </div>
                        `);
                    });

                    $('#existing-images').val(response.cover_image);

                    $('#book-save-btn').text('Update');
                },
                error: function(xhr) {
                    toastr.error('Failed to fetch book data.');
                }
            });
        });
    </script>
    <script>
        $(document).on('click', '.delete-btn_books', function() {
            const bookId = $(this).data('id');
            const table = $('#books-table').DataTable();
            // Trigger SweetAlert2 confirmation dialog
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to undo this action!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed with the AJAX delete request if confirmed
                    $.ajax({
                        url: `{{ route('books.destroy', ':id') }}`.replace(':id', bookId),
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                'content') // Include CSRF token
                        },
                        method: 'DELETE',
                        success: function(response) {
                            toastr.success(response.message); // Show success message
                            table.ajax.reload(null, false); // Reload DataTable
                        },
                        error: function(xhr) {
                            toastr.error('Failed to delete the book.'); // Error message
                        }
                    });
                }
            });
        });
    </script>
@endpush
