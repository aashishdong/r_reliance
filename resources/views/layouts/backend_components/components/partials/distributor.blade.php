@push('css')
<style>
    #table-search {
      overflow-x: auto;
    }

    #table-search .gridjs-wrapper {
      max-height: 500px; /* Adjust to your desired max height */
      overflow-y: auto;
    }

    .gridjs-table {
      width: 100%;
      table-layout: auto;
    }
  </style>
@endpush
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
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDistributorModal"
                id="add-new-distributor-btn">Add a New Distributor</button>
        </div>
    </div>
    <!-- Table -->
    <div id="table-search">
        <div role="complementary" class="gridjs gridjs-container" style="width: 100%;">
            <div class="gridjs-wrapper" style="height: auto; width: 100%;">
                <table role="grid" class="gridjs-table display" style="height: auto; width:100%;"
                    id="distributors-table">
                    <thead class="gridjs-thead">
                        <tr class="gridjs-tr">
                            <th class="gridjs-th">S.No.</th>
                            <th class="gridjs-th">Name</th>
                            <th class="gridjs-th">Contact</th>
                            <th class="gridjs-th">Email</th>
                            <th class="gridjs-th">Province</th>
                            <th class="gridjs-th">District</th>
                            <th class="gridjs-th">Municipality</th>
                            <th class="gridjs-th">Address</th>
                            <th class="gridjs-th">Website</th>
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

<!-- Add Distributor Modal -->
<div class="modal fade" id="addDistributorModal" tabindex="-1" aria-labelledby="addDistributorModalLabel"
    aria-hidden="true">
    <div class="modal-dialog  modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addDistributorModalLabel">Add New Distributor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @include('layouts.backend_components.components.partials.forms.add_distributor')
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $(document).ready(function() {
            // Reset the form when the modal is hidden
            $('#addDistributorModal').on('hidden.bs.modal', function() {
                $('#distributor-form')[0].reset(); // Reset the form
                $('#distributor-form select').val(null).trigger('change'); // Reset select elements
            });

            // Open the modal
            $(document).on('click', '#add-new-distributor-btn', function() {
                $('#distributor-form')[0].reset(); // Reset the form
                $('#distributor-id').val(''); // Clear hidden distributor ID input
                $('#addDistributorModal input').removeClass('is-invalid');
                $('#addDistributorModal select').removeClass('is-invalid');
                $('#distributor-form select').val(null).trigger('change'); // Reset select elements
                $('#addDistributorModalLabel').text('Add New Distributor');
                $('#distributor-save-btn').text('Save'); // Set button text for adding a new distributor
                $('#addDistributorModal').modal('show'); // Show the modal
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            let table = $('#distributors-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('distributors.index') }}", // Route for fetching data
                    type: 'GET',
                },
                dom: '<"top"i>rt<"bottom"lp>',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'contact_number',
                        name: 'contact_number'
                    },
                    {
                        data: 'email_address',
                        name: 'email_address'
                    },
                    {
                        data: 'province',
                        name: 'province'
                    },{
                        data: 'district',
                        name: 'district'
                    },{
                        data: 'municipality',
                        name: 'municipality'
                    },
                    {
                        data:'address',
                        name:'address'
                    },
                    {
                        data: 'website',
                        name: 'website'
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                                <div style="display: flex; gap: 5px; flex-wrap: nowrap;">
                                    <button type="button" class="btn btn-sm btn-light distributor-edit-btn" data-id="${row.id}" title="Edit">
                                        <i class="bx bx-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-light delete-btn_distributors" data-id="${row.id}" title="Delete">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </div>
                            `;
                        }
                    }
                ],
                columnDefs: [
                    {
                        targets: 8, // Adjust this index based on your columns (0-indexed)
                        width: "100px", // Adjust width as needed
                        className: "text-center"
                    }
                ],
                order: [
                    [0, 'desc']
                ],
            });

            // Handle add and edit form submission
            $('#distributor-save-btn').on('click', function(e) {
                e.preventDefault();
                let distributorformData = new FormData($('#distributor-form')[0]);
                let distributorId = $('#distributor-id').val();
                const distributorUrl = distributorId ?
                    '{{ route('distributors.update', ':id') }}'.replace(':id', distributorId) :
                    '{{ route('distributors.store') }}';

                if (distributorId) {
                    distributorformData.append('_method', 'PUT');
                }
                $.ajax({
                    url: distributorUrl,
                    method: 'POST',
                    data: distributorformData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        toastr.success(response.message);
                        $('#addDistributorModal').modal('hide');
                        if (!distributorId) {
                            $('#distributor-form')[0].reset(); // Reset form if it's a create
                        }

                        table.ajax.reload(null, false); // Refresh DataTable after submit
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            toastr.error(Object.values(errors).join('<br>'));
                            $('#addDistributorModal').find('.is-invalid').removeClass('is-invalid');

                            $.each(errors, function(field, messages) {
                                var input = $('#addDistributorModal').find('[name="' + field + '"]');
                                input.addClass('is-invalid');
                            });
                        } else {
                            toastr.error('Something went wrong. Please try again.');
                        }
                    }
                });
            });

            // Edit distributor
            $(document).on('click', '.distributor-edit-btn', function() {
                const distributorId = $(this).data('id');
                $('#addDistributorModal input').removeClass('is-invalid');
                $('#addDistributorModal select').removeClass('is-invalid');
                $('#addDistributorModalLabel').text('Edit Distributor');
                $('#addDistributorModal').modal('show');

                // Fetch distributor data
                $.ajax({
                    url: `{{ route('distributors.show', ':id') }}`.replace(':id', distributorId),
                    method: 'GET',
                    success: function(response) {
                        // Populate the form with the distributor data
                        $('#distributor-id').val(response.id);
                        $('#name').val(response.name);
                        $('#contact_number').val(response.contact_number);
                        $('#email_address').val(response.email_address);
                        $('#city').val(response.city);
                        $('#province_id').val(response.province_id);
                        fetchDistricts(response.province_id, function() {
                            // Set district after its options are loaded
                            $('#district_id').val(response.district_id);
                            fetchMunicipalities(response.district_id, function() {
                                // Set municipality after its options are loaded
                                $('#muncipality_id').val(response.muncipality_id);
                            });
                        });
                        $('#website').val(response.website);
                        $('#remarks').val(response.remarks);

                        $('#distributor-save-btn').text('Update'); // Change button text for update
                    },
                    error: function(xhr) {
                        toastr.error('Failed to fetch distributor data.');
                    }
                });
            });

            // Delete distributor
            $(document).on('click', '.delete-btn_distributors', function() {
                const distributorId = $(this).data('id');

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
                            url: `{{ route('distributors.destroy', ':id') }}`.replace(':id',
                                distributorId),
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
                                toastr.error(xhr.responseJSON.message || 'Failed to delete distributor.');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
