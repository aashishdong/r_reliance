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
                    <h4 class="mb-0">Blogs Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Blogs</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('blogs.create') }}" class="btn btn-primary">
                        <i class="bx bx-plus"></i> Add New Blog
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('blogs.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Blog name..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Writer</label>
                    <input type="text" name="writer" class="form-control" placeholder="Writer name" value="{{ request('writer') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="{{ route('blogs.index') }}" class="btn btn-secondary">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Blogs Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="blogsTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th width="80">Image</th>
                            <th>Blog Name</th>
                            <th>Writer</th>
                            <th>Status</th>
                            <th>Tags</th>
                            <th>Created</th>
                            <th width="150" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($blogs as $blog)
                        <tr>
                            <td>
                                @if($blog->image)
                                <img src="{{ asset($blog->image) }}"
                                    alt="{{ $blog->blog_name }}"
                                    class="img-thumbnail"
                                    style="width: 50px; height: 50px; object-fit: cover;">
                                @else
                                <div class="bg-light d-flex align-items-center justify-content-center"
                                    style="width: 50px; height: 50px;">
                                    <i class="bx bx-news fs-4 text-muted"></i>
                                </div>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('blogs.show', $blog->id) }}" class="text-decoration-none">
                                    {{ $blog->blog_name }}
                                </a>
                            </td>
                            <td>{{ $blog->writer_name ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-{{ $blog->status ? 'success' : 'secondary' }}">
                                    {{ $blog->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>{{ $blog->tags ?? 'N/A' }}</td>
                            <td>{{ $blog->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <x-action-dropdown
                                    :show="route('blogs.show', $blog->id)"
                                    :edit="route('blogs.edit', $blog->id)"
                                    :delete="route('blogs.destroy', $blog->id)" />
                            </td>
                        </tr>
                  
                        @endforeach

                        
                    </tbody>
                </table>
            </div>

            @if($blogs->hasPages())
            <div class="mt-3">
                {{ $blogs->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('js')

<script>
    $(document).ready(function() {


        $('#blogsTable').DataTable({
            order: [
                [1, 'asc']
            ],
            pageLength: 25
        });



        $('.delete-btn').click(function() {
            const blogId = $(this).data('id');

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
                        url: `/blogs/${blogId}`,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            toastr.success('Blog deleted successfully');
                            location.reload();
                        },
                        error: function(xhr) {
                            toastr.error('Error deleting blog');
                        }
                    });
                }
            });
        });


    });
</script>
@endpush