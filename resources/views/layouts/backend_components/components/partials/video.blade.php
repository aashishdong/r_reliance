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
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addVideoModal"
                id="add-new-video-btn">Add a New Video</button>
        </div>
    </div>
    <!-- Table -->
    <div id="table-search">
        <div role="complementary" class="gridjs gridjs-container" style="width: 100%;">
            <div class="gridjs-wrapper" style="height: auto; width: 100%;">
                <table role="grid" class="gridjs-table display" style="height: auto;width:100%;" id="videos-table">
                    <thead class="gridjs-thead">
                        <tr class="gridjs-tr">
                            <th class="gridjs-th">S.No.</th>
                            <th class="gridjs-th">Title</th>
                            <th class="gridjs-th">Description</th>
                            <th class="gridjs-th">Video URL</th>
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

<div class="modal fade" id="addVideoModal" tabindex="-1" aria-labelledby="addVideoModalLabel" aria-hidden="true">
    <div class="modal-dialog  modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addVideoModalLabel">Add New Video</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @include('layouts.backend_components.components.partials.forms.add_video')
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $(document).on('click', '#add-new-video-btn', function() {
            $('#video-form')[0].reset();
            $('#addVideoModal input').removeClass('is-invalid');
            $('#addVideoModal select').removeClass('is-invalid');
            $('#addVideoModal textarea').removeClass('is-invalid');
            $('#video-id').val('');
            $('#addVideoModalLabel').text('Add New Video');
            $('#save-video-btn').text('Save'); // Change button text for adding a new video
            $('#addVideoModal').modal('show'); // Show the modal
        });
    </script>
    <script>
        $(document).ready(function() {
            const table = $('#videos-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('videos.index') }}", // Route for fetching data
                    type: 'GET',
                },
                dom: '<"top"i>rt<"bottom"lp>',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'title', name: 'title' },
                    { data: 'description', name: 'description' },
                    {
                        data: 'video_url',
                        name: 'video_url',
                        render: function(data, type, row) {
                            return data ? `<a href="${data}" target="_blank">${data}</a>` : 'No URL';
                        }
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                            <button type="button" class="btn btn-sm btn-light video-edit-btn" data-id="${row.id}" title="Edit">
                                <i class="bx bx-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-light delete-btn" data-id="${row.id}" title="Delete">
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

            // Add video
            $('#save-video-btn').on('click', function(e) {
                e.preventDefault();
                const formData = new FormData($('#video-form')[0]);
                const table = $('#videos-table').DataTable();
                let videoId = $('#video-id').val();
                const videoUrl = videoId ? '{{ route('videos.update', ':id') }}'.replace(':id', videoId) :
                    '{{ route('videos.store') }}';
                let method = videoId ? 'POST' :
                'POST'; // Laravel requires POST for file uploads even for updates

                if (videoId) {
                    formData.append('_method', 'PUT'); // Add hidden method for update
                }

                $.ajax({
                    url: videoUrl,
                    method: method,
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        toastr.success(response.message);
                        if (!videoId) {
                            $('#video-form')[0].reset(); // Reset form if it's a create
                        }
                        table.ajax.reload(null, false); // Refresh DataTable after submit
                        $('#addVideoModal').modal('hide');
                    },
                    error: function(xhr) {
                        const errors = xhr.responseJSON.errors;
                        toastr.error(Object.values(errors).join('<br>'));
                        $('#addVideoModal').find('.is-invalid').removeClass('is-invalid');

                        $.each(errors, function(field, messages) {
                            var input = $('#addVideoModal').find('[name="' + field + '"]');
                            input.addClass('is-invalid');
                        });
                    }
                });
            });

            // Edit video
            $(document).on('click', '.video-edit-btn', function() {
                const videoId = $(this).data('id');
                $('#addVideoModalLabel').text('Edit Video');
                $('#addVideoModal input').removeClass('is-invalid');
                $('#addVideoModal select').removeClass('is-invalid');
                $('#addVideoModal textarea').removeClass('is-invalid');
                $('#save-video-btn').text('Update'); // Change button text for adding a new video
                $('#addVideoModal').modal('show');
                // Fetch the video data
                $.ajax({
                    url: `{{ route('videos.show', ':id') }}`.replace(':id', videoId),
                    method: 'GET',
                    success: function(response) {
                        $('#video-id').val(response.id);
                        $('#vtitle').val(response.title);
                        $('#vdescription').val(response.description);
                        $('#video_url').val(response.video_url);
                        $('#save-video-btn').text('Update');
                    },
                    error: function(xhr) {
                        toastr.error('Failed to fetch video data.');
                    }
                });
            });

            // Delete video
            $(document).on('click', '.delete-btn', function() {
                const videoId = $(this).data('id');
                const table = $('#videos-table').DataTable();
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
                            url: `{{ route('videos.destroy', ':id') }}`.replace(':id', videoId),
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            method: 'DELETE',
                            success: function(response) {
                                toastr.success(response.message);
                                table.ajax.reload(null, false);
                            },
                            error: function(xhr) {
                                toastr.error('Failed to delete the video.');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
