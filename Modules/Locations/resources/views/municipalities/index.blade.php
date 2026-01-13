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
                    <h4 class="mb-0">Municipalities Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Locations</li>
                            <li class="breadcrumb-item active">Municipalities</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('locations.municipalities.create') }}" class="btn btn-primary"><i class="bx bx-plus"></i> Add Municipality</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="municipalitiesTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Municipality Name</th>
                            <th>District</th>
                            <th>Province</th>
                            <th>Created</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($municipalities as $municipality)
                        <tr>
                            <td>{{ $municipality->id }}</td>
                            <td>{{ $municipality->name }}</td>
                            <td>{{ $municipality->district->name ?? 'N/A' }}</td>
                            <td>{{ $municipality->district->province->name ?? 'N/A' }}</td>
                            <td>{{ $municipality->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('locations.municipalities.edit', $municipality->id) }}" class="btn btn-sm btn-warning"><i class="bx bx-edit"></i></a>
                                    <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="{{ $municipality->id }}"><i class="bx bx-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="bx bx-map fs-1 text-muted"></i>
                                <p class="text-muted mb-0">No municipalities found</p>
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
    $('#municipalitiesTable').DataTable();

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
                $.post(`/locations/municipalities/${id}`, {_token: '{{ csrf_token() }}', _method: 'DELETE'}, function() {
                    location.reload();
                });
            }
        });
    });
});
</script>
@endpush
