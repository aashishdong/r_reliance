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
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPostModal"
                id="add-new-post-btn">Add a New Blogs</button>
        </div>
    </div>
    <!-- Table -->
    <div id="table-search">
        <div role="complementary" class="gridjs gridjs-container" style="width: 100%;">
            <div class="gridjs-wrapper" style="height: auto;">
                <table role="grid" class="gridjs-table display" style="height: auto;width:100%;" id="post-table">
                    <thead class="gridjs-thead">
                        <tr class="gridjs-tr">
                            <th class="gridjs-th">S.No.</th>
                            <th class="gridjs-th">Title</th>
                            <th class="gridjs-th">Auther Name</th>

                            
                            <th class="gridjs-th">Description	</th>
                            <th class="gridjs-th">Blog Image</th>

                            {{-- <th class="gridjs-th">Email</th>
                            <th class="gridjs-th">Linkedin Profile</th>

                            <th class="gridjs-th">Bio</th>--}}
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

<div class="modal fade" id="addPostModal" tabindex="-1" aria-labelledby="addPostModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addPostModalLabel">Add New Post</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @include('layouts.backend_components.components.partials.forms.add_blog')
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $(document).ready(function() {
            const table = $('#post-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('blogs.index') }}", // Route for fetching data
                    type: 'GET',
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'blog_name', name: 'blog_name' },
                    { data: 'writer_name', name: 'writer_name' },

                    { data: 'description', name: 'description' },
                    {
                        data: 'image',
                        name: 'image',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            if (row.image) {
                                const baseUrl = "{{ env('APP_URL') }}"; // Base URL from .env
                                const imgSrc = `${row.image}`;
                                return `<a href="${imgSrc}" class="viewbox">
                                    <img src="${imgSrc}" alt="Photo" class="img-thumbnail" style="width: 50px; height: 50px;">
                                </a>`;
                            }
                            return 'No Photo';
                        },
                    },

                    // { data: 'linkedin_profile', name: 'linkedin_profile' },
                    // { data: 'bio', name: 'bio' },

                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: true,
                        render: function(data, type, row) {
                            return `
                            <button type="button" class="btn btn-sm btn-light post-edit-btn" data-id="${row.id}" title="Edit">
                                <i class="bx bx-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-light delete-btn_posts" data-id="${row.id}" title="Delete">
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

            $(document).on('click', '#add-new-post-btn', function() {
                $('#post-form')[0].reset(); // Reset form
                $('#addPostModal input').removeClass('is-invalid');
                $('#addPostModal select').removeClass('is-invalid');
                $('#addPostModal #post-image-preview').html('');
                $('#addPostModalLabel').text('Add New Blogs');
                $('#addPostModal #author-id').val('');
                $('#post-save-btn').text('Save'); // Set button text
                $('#addPostModal').modal('show'); // Show modal
            });


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            let Posttable = $('#post-table').DataTable();
            // Handle form submit for create and update
            $('#post-form').on('submit', function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                let blogId = $('#post_id').val();
                // alert(blogId);
                const PostUrl = blogId ?
                    '{{ route("blogs.update", ":id") }}'.replace(':id', blogId) :
                    '{{ route("blogs.store") }}';
                if (blogId) {
                    formData.append('_method', 'PUT'); // Laravel will treat it as PUT
                }
                $.ajax({
                    url: PostUrl,
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        toastr.success(response.message);
                        if (!blogId) {
                            $('#post-form')[0].reset(); // Reset form if it's a create
                        }
                        $('#post-form')[0].reset();
                        $('#addPostModal').modal('hide');
                        Posttable.ajax.reload(null, false); // Refresh DataTable after submit
                    },
                    error: function(xhr) {
                        const errors = xhr.responseJSON.errors;
                        toastr.error(Object.values(errors).join('<br>'));
                        $('#addPostModal').find('.is-invalid').removeClass('is-invalid');

                        $.each(errors, function(field, messages) {
                            var input = $('#addPostModal').find('[name="' + field + '"]');
                            input.addClass('is-invalid');
                        });
                    }
                });
            });

            $(document).on('click', '.post-edit-btn', function() {
                const postId = $(this).data('id');
                // alert(postId);
                $('#addPostModal input').removeClass('is-invalid');
                $('#addPostModal select').removeClass('is-invalid');
                $('#addPostModalLabel').text('Edit Blogs');
                $('#post-save-btn').text('Update'); // Set button text
                $('#addPostModal').modal('show');
                $.ajax({
                    url: `{{ route('blogs.show', ':id') }}`.replace(':id', postId),
                    method: 'GET',
                    success: function(response) {
                        console.log(response);
                        
                        $('#post_id').val(response.id);
                        $('#blog_name').val(response.blog_name);
                        $('#p_description').val(response.description);
                        $('#p_writer_name').val(response.writer_name);

                        

                        if (response.image) {
                            const PostimagePreviewContainer = $('#post-image-preview');
                            const imageUrl = response.image.replace('public/', '');
                            PostimagePreviewContainer.html(`
                                <img src="${imageUrl}" alt="Photo" class="img-thumbnail" style="width: 300px; height: auto;margin-bottom:20px;">
                            `);
                        }
                        $('#post-photo-preview').val(response.photo)
                        $('#save-post-btn').text('Update');
                    },
                    error: function(xhr) {
                        toastr.error('Failed to fetch blogs data.');
                    },
                });
            });

            $(document).on('click', '.delete-btn_posts', function() {
                const postId = $(this).data('id');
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
                            url: `{{ route('blogs.destroy', ':id') }}`.replace(':id', postId),
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            method: 'DELETE',
                            success: function(response) {
                                toastr.success(response.message);
                                Posttable.ajax.reload(null, false);
                            },
                            error: function(xhr) {
                                toastr.error('Failed to delete the post.');
                            },
                        });
                    }
                });
            });
        });
    </script>
@endpush
