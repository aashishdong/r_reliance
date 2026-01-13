@extends('layouts.backend_components.layout.app')

@push('css')

@endpush

@section('content')
<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Authors Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Authors</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('authors.create') }}" class="btn btn-primary">
                        <i class="bx bx-plus"></i> Add New Author
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Authors Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="authorsTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th width="80">Photo</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>LinkedIn</th>
                            <th width="150" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($authors as $author)
                        <tr>
                            <td>
                                @if($author->photo)
                                    <img src="{{ asset($author->photo) }}" 
                                         alt="{{ $author->name }}" 
                                         class="rounded-circle" 
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                @else
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 50px;">
                                        <span class="fw-bold">{{ substr($author->name, 0, 2) }}</span>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('authors.show', $author->id) }}" class="text-decoration-none">
                                    {{ $author->name }}
                                </a>
                            </td>
                            <td>{{ $author->email }}</td>
                            <td>{{ $author->contact ?? 'N/A' }}</td>
                            <td>
                                @if($author->linkedin_profile)
                                    <a href="{{ $author->linkedin_profile }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="bx bxl-linkedin"></i>
                                    </a>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td class="text-end">
                                <x-action-dropdown 
                                    :show="route('authors.show', $author->id)"
                                    :edit="route('authors.edit', $author->id)"
                                    :delete="route('authors.destroy', $author->id)"
                                />
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="bx bx-user fs-1 text-muted"></i>
                                <p class="text-muted mb-0">No authors found</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($authors->hasPages())
            <div class="mt-3">
                {{ $authors->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('js')


<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#authorsTable').DataTable({
        order: [[1, 'asc']],
        pageLength: 25
    });

    // Delete author
    $('.delete-btn').click(function() {
        const authorId = $(this).data('id');
        
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/authors/${authorId}`,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        toastr.success('Author deleted successfully');
                        location.reload();
                    },
                    error: function(xhr) {
                        toastr.error('Error deleting author');
                    }
                });
            }
        });
    });

    // Show messages

});
</script>
@endpush
