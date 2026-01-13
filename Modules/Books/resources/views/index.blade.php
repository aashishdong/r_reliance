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
                    <h4 class="mb-0">Books Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Books</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('books.create') }}" class="btn btn-primary">
                        <i class="bx bx-plus"></i> Add New Book
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('books.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Title, ISBN..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Class</label>
                    <select name="class" class="form-select">
                        <option value="">All Classes</option>
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ request('class') == $i ? 'selected' : '' }}>Grade {{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" class="form-control" placeholder="Subject" value="{{ request('subject') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Author</label>
                    <select name="author_id" class="form-select">
                        <option value="">All Authors</option>
                        @foreach($authors ?? [] as $author)
                            <option value="{{ $author->id }}" {{ request('author_id') == $author->id ? 'selected' : '' }}>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="{{ route('books.index') }}" class="btn btn-secondary">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Books Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="booksTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th width="80">Cover</th>
                            <th>Title</th>
                            <th>Class</th>
                            <th>Subject</th>
                            <th>Author</th>
                            <th>Price</th>
                            <th>ISBN</th>
                            <th width="150" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($books as $book)
                        <tr>
                            <td>
                                @php
                                    $images = json_decode($book->cover_image, true);
                                    $coverImage = is_array($images) && !empty($images) ? $images[0] : null;
                                @endphp

                                @if($coverImage)
                                    <img src="{{ asset($coverImage) }}" 
                                         alt="{{ $book->title }}" 
                                         class="img-thumbnail" 
                                         style="width: 50px; height: 70px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 70px;">
                                        <i class="bx bx-book fs-4 text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('books.show', $book->id) }}" class="text-decoration-none">
                                    {{ $book->title }}
                                </a>
                            </td>
                            <td>Grade {{ $book->class }}</td>
                            <td>{{ $book->subject }}</td>
                            <td>{{ $book->author ?? 'N/A' }}</td>
                            <td>{{ $book->price ? 'Rs. ' . number_format((float)$book->price, 2) : 'N/A' }}</td>
                            <td>{{ $book->isbn ?? 'N/A' }}</td>
                            <td class="text-end">
                                <x-action-dropdown 
                                    :show="route('books.show', $book->id)"
                                    :edit="route('books.edit', $book->id)"
                                    :delete="route('books.destroy', $book->id)"
                                />
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="bx bx-book fs-1 text-muted"></i>
                                <p class="text-muted mb-0">No books found</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
           {{-- @if($books->hasPages())
            <div class="mt-3">
                {{ $books->links() }}
            </div>
            @endif  --}}
        </div>
    </div>
</div>
@endsection

@push('js')


<script>
                        $('#booksTable').DataTable({
        order: [[1, 'asc']],
        pageLength: 25
    });

$(document).ready(function() {
    // Delete book




    $('.delete-btn').click(function() {
        const bookId = $(this).data('id');
        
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
                    url: `/books/${bookId}`,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        toastr.success('Book deleted successfully');
                        location.reload();
                    },
                    error: function(xhr) {
                        toastr.error('Error deleting book');
                    }
                });
            }
        });
    });

    // Show success message if exists

});
</script>
@endpush
