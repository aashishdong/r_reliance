@extends('layouts.backend_components.layout.app')

@push('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Districts Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Locations</li>
                            <li class="breadcrumb-item active">Districts</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('locations.districts.create') }}" class="btn btn-primary"><i class="bx bx-plus"></i> Add District</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="districtsTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>District Name</th>
                            <th>Province</th>
                            <th>Municipalities Count</th>
                            <th>Created</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($districts as $district)
                        <tr>
                            <td>{{ $district->id }}</td>
                            <td>{{ $district->name }}</td>
                            <td>{{ $district->province->name ?? 'N/A' }}</td>
                            <td>{{ $district->municipalities_count ?? 0 }}</td>
                            <td>{{ $district->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('locations.districts.edit', $district->id) }}" class="btn btn-sm btn-warning"><i class="bx bx-edit"></i></a>
                                    <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="{{ $district->id }}"><i class="bx bx-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="bx bx-map fs-1 text-muted"></i>
                                <p class="text-muted mb-0">No districts found</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $('#districtsTable').DataTable();

    $('.delete-btn').click(function() {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post(`/locations/districts/${id}`, {_token: '{{ csrf_token() }}', _method: 'DELETE'}, function() {
                    location.reload();
                });
            }
        });
    });
});
</script>
@endpush
