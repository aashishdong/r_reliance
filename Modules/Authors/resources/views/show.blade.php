@extends('layouts.backend_components.layout.app')

@section('content')
<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Author Details</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('authors.index') }}">Authors</a></li>
                            <li class="breadcrumb-item active">{{ $author->name }}</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('authors.edit', $author->id) }}" class="btn btn-warning">
                        <i class="bx bx-edit"></i> Edit
                    </a>
                    <button type="button" class="btn btn-danger" id="deleteBtn">
                        <i class="bx bx-trash"></i> Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Author Profile -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body text-center">
                    @if($author->photo)
                        <img src="{{ asset($author->photo) }}" 
                             alt="{{ $author->name }}" 
                             class="rounded-circle img-fluid mb-3"
                             style="width: 200px; height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                             style="width: 200px; height: 200px; font-size: 60px;">
                            {{ substr($author->name, 0, 2) }}
                        </div>
                    @endif

                    <h3 class="mb-2">{{ $author->name }}</h3>
                    <p class="text-muted mb-3">{{ $author->email }}</p>

                    @if($author->contact)
                        <p class="mb-2">
                            <i class="bx bx-phone"></i> {{ $author->contact }}
                        </p>
                    @endif

                    @if($author->linkedin_profile)
                        <a href="{{ $author->linkedin_profile }}" 
                           target="_blank" 
                           class="btn btn-outline-primary">
                            <i class="bx bxl-linkedin"></i> View LinkedIn Profile
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Author Details -->
        <div class="col-lg-8">
            <!-- Biography -->
            @if($author->bio)
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Biography</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $author->bio }}</p>
                </div>
            </div>
            @endif

            <!-- Books by this Author -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Books by {{ $author->name }}</h5>
                </div>
                <div class="card-body">
                    @if($author->books && $author->books->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Class</th>
                                        <th>Subject</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($author->books as $book)
                                    <tr>
                                        <td>{{ $book->title }}</td>
                                        <td>Grade {{ $book->class }}</td>
                                        <td>{{ $book->subject }}</td>
                                        <td>
                                            <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-info">
                                                <i class="ki-duotone ki-eye fs-6">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                </i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">No books found for this author.</p>
                    @endif
                </div>
            </div>

            <!-- SEO Metadata -->
            <div class="card mb-3">
                <div class="card-header">
                     <h5 class="card-title mb-0">SEO & Metadata</h5>
                </div>
                 <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Meta Title</label>
                        <p class="mb-0">{{ $author->meta_title ?? 'N/A' }}</p>
                    </div>
                     <div class="mb-3">
                        <label class="text-muted small">Meta Description</label>
                         <p class="mb-0">{{ $author->meta_description ?? 'N/A' }}</p>
                    </div>
                     <div>
                        <label class="text-muted small">Meta Keywords</label>
                        <p class="mb-0">
                            @if($author->meta_keywords)
                                @foreach(explode(',', $author->meta_keywords) as $keyword)
                                    <span class="badge badge-light-primary">{{ trim($keyword) }}</span>
                                @endforeach
                            @else
                                N/A
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Metadata -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Metadata</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="text-muted small">Created At</label>
                            <p class="mb-0">{{ $author->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="text-muted small">Last Updated</label>
                            <p class="mb-0">{{ $author->updated_at->format('M d, Y h:i A') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Form -->
<form id="deleteForm" action="{{ route('authors.destroy', $author->id) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $('#deleteBtn').click(function() {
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
                $('#deleteForm').submit();
            }
        });
    });
});
</script>
@endpush
