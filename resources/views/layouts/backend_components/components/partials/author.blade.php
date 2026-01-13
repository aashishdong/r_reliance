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
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAuthorModal"
                id="add-new-author-btn">Add a New Author</button>
        </div>
    </div>
    <!-- Table -->
    <div id="table-search">
        <div role="complementary" class="gridjs gridjs-container" style="width: 100%;">
            <div class="gridjs-wrapper" style="height: auto;">
                <table role="grid" class="gridjs-table display" style="height: auto;width:100%;" id="authors-table">
                    <thead class="gridjs-thead">
                        <tr class="gridjs-tr">
                            <th class="gridjs-th">S.No.</th>
                            <th class="gridjs-th">Name</th>
                            <th class="gridjs-th">Contact</th>
                            <th class="gridjs-th">Email</th>
                            <th class="gridjs-th">Photo</th>
                            <th class="gridjs-th">Linkedin Profile</th>

                            <th class="gridjs-th">Bio</th>
                            <th class="gridjs-th">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="gridjs-tbody">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addAuthorModal" tabindex="-1" aria-labelledby="addAuthorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addAuthorModalLabel">Add New Author</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @include('layouts.backend_components.components.partials.forms.add_author')
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $(document).ready(function() {
            const table = $('#authors-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('authors.index') }}", // Route for fetching data
                    type: 'GET',
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'contact', name: 'contact' },
                    { data: 'email', name: 'email' },
                    {
                        data: 'photo',
                        name: 'photo',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            if (row.photo) {
                                const baseUrl = "{{ env('APP_URL') }}"; // Base URL from .env
                                const imgSrc = `${row.photo}`;
                                return `<a href="${imgSrc}" class="viewbox">
                                    <img src="${imgSrc}" alt="Photo" class="img-thumbnail" style="width: 50px; height: 50px;">
                                </a>`;
                            }
                            return 'No Photo';
                        },
                    },

                    { data: 'linkedin_profile', name: 'linkedin_profile' },
                    { data: 'bio', name: 'bio' },

                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                            <button type="button" class="btn btn-sm btn-light author-edit-btn" data-id="${row.id}" title="Edit">
                                <i class="bx bx-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-light delete-btn_authors" data-id="${row.id}" title="Delete">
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

            $(document).on('click', '#add-new-author-btn', function() {
                $('#author-form')[0].reset(); // Reset form
                $('#addAuthorModalLabel').text('Add New Author');
                $('#author-save-btn').text('Save'); // Set button text
                $('#addAuthorModal').modal('show'); // Show modal
            });

            $('#addAuthorModal').on('hidden.bs.modal', function() {
                $('#author-form')[0].reset(); // Reset form
                $('#addAuthorModal #author-image-preview').html('');
                $('#addAuthorModal #author-id').val('');
                $('#addAuthorModal input').val('');
                $('#addAuthorModal select').val('');
                $('#addAuthorModal input').removeClass('is-invalid');
                $('#addAuthorModal select').removeClass('is-invalid');
            });


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            let Authortable = $('#authors-table').DataTable();
            // Handle form submit for create and update
            $('#author-form').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                let authorId = $('#author-id').val();
                const AuthorUrl = authorId ?
                    '{{ route("authors.update", ":id") }}'.replace(':id', authorId) :
                    '{{ route("authors.store") }}';
                if (authorId) {
                    formData.append('_method', 'PUT'); // Laravel will treat it as PUT
                }
                $.ajax({
                    url: AuthorUrl,
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        toastr.success(response.message);
                        if (!authorId) {
                            $('#author-form')[0].reset(); // Reset form if it's a create
                        }
                        $('#author-form')[0].reset();
                        $('#addAuthorModal').modal('hide');
                        Authortable.ajax.reload(null, false); // Refresh DataTable after submit
                    },
                    error: function(xhr) {
                        const errors = xhr.responseJSON.errors;
                        toastr.error(Object.values(errors).join('<br>'));
                        $('#addAuthorModal').find('.is-invalid').removeClass('is-invalid');

                        $.each(errors, function(field, messages) {
                            var input = $('#addAuthorModal').find('[name="' + field + '"]');
                            input.addClass('is-invalid');
                        });
                    }
                });
            });

            $(document).on('click', '.author-edit-btn', function() {
                const authorId = $(this).data('id');
                $('#addAuthorModal input').removeClass('is-invalid');
                $('#addAuthorModal select').removeClass('is-invalid');
                $('#addAuthorModalLabel').text('Edit Author');
                $('#author-save-btn').text('Update'); // Set button text
                $('#addAuthorModal').modal('show');
                $.ajax({
                    url: `{{ route('authors.show', ':id') }}`.replace(':id', authorId),
                    method: 'GET',
                    success: function(response) {
                        $('#author-id').val(response.id);
                        $('#author_name').val(response.name);
                        $('#author_contact').val(response.contact);
                        $('#author_email').val(response.email);
                        $('#bio').val(response.bio);
                        $('#linkedin_profile').val(response.linkedin_profile);
                        if (response.photo) {
                            const AuthorimagePreviewContainer = $('#author-image-preview');
                            const imageUrl = response.photo.replace('public/', '');
                            AuthorimagePreviewContainer.html(`
                                <div class="author-preview-container">
                                    <img src="${imageUrl}" alt="Photo" class="img-thumbnail img-fluid" style="width: 300px; height: auto;margin-bottom:20px;">
                                    <span class="text-danger remove-author-image" data-image="${imageUrl}"><i class="bx bx-trash"></i></span>
                                </div>
                            `);
                        }
                        $('#author-photo-preview').val(response.photo)
                        $('#author-save-btn').text('Update');
                    },
                    error: function(xhr) {
                        toastr.error('Failed to fetch author data.');
                    },
                });
            });

            $(document).on('click', '.delete-btn_authors', function() {
                const authorId = $(this).data('id');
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
                        $.ajax({
                            url: `{{ route('authors.destroy', ':id') }}`.replace(':id', authorId),
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            method: 'DELETE',
                            success: function(response) {
                                toastr.success(response.message);
                                Authortable.ajax.reload(null, false);
                            },
                            error: function(xhr) {
                                toastr.error('Failed to delete the author.');
                            },
                        });
                    }
                });
            });
        });
    </script>
@endpush
