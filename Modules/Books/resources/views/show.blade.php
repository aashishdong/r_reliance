@extends('layouts.backend_components.layout.app')

@section('content')
<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Book Details</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('books.index') }}">Books</a></li>
                            <li class="breadcrumb-item active">{{ $book->title }}</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning">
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
        <!-- Book Cover and Basic Info -->
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-body text-center">
                    @if($book->cover_image)
                        <img src="{{ asset(json_decode($book->cover_image)[0] ?? '') }}" 
                             alt="{{ $book->title }}" 
                             class="img-fluid rounded shadow-sm mb-3"
                             style="max-height: 400px;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center rounded mb-3" 
                             style="height: 400px;">
                            <i class="bx bx-book" style="font-size: 100px; color: #ddd;"></i>
                        </div>
                    @endif

                    <h3 class="mb-2">{{ $book->title }}</h3>
                    <p class="text-muted mb-3">Grade {{ $book->class }} - {{ $book->subject }}</p>

                    @if($book->price)
                        <h4 class="text-primary mb-3">Rs. {{ number_format($book->price, 2) }}</h4>
                    @endif

                    @if($book->isbn)
                        <p class="mb-0"><small class="text-muted">ISBN: {{ $book->isbn }}</small></p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Book Details -->
        <div class="col-lg-8">
            <!-- Description -->
            @if($book->description)
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Description</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $book->description }}</p>
                </div>
            </div>
            @endif

            <!-- Book Information -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Book Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Class/Grade</label>
                            <p class="mb-0 fw-semibold">Grade {{ $book->class }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Subject</label>
                            <p class="mb-0 fw-semibold">{{ $book->subject ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Author</label>
                            <p class="mb-0 fw-semibold">{{ $book->author->name ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Language</label>
                            <p class="mb-0 fw-semibold">{{ $book->language ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Publication Year</label>
                            <p class="mb-0 fw-semibold">{{ $book->publication_year ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Total Pages</label>
                            <p class="mb-0 fw-semibold">{{ $book->total_pages ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Curriculum & Features -->
            @if($book->curriculum_alignment || $book->key_features)
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Curriculum & Features</h5>
                </div>
                <div class="card-body">
                    @if($book->curriculum_alignment)
                    <div class="mb-3">
                        <label class="text-muted small">Curriculum Alignment</label>
                        <p class="mb-0">{{ $book->curriculum_alignment }}</p>
                    </div>
                    @endif

                    @if($book->key_features)
                    <div>
                        <label class="text-muted small">Key Features</label>
                        <p class="mb-0">{{ $book->key_features }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Rating & PDF -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Additional Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Rating</label>
                            <div class="d-flex align-items-center">
                                <span class="fw-bold me-2">{{ $book->rating ?? 'N/A' }}</span>
                                @if($book->rating)
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bx {{ $i <= $book->rating ? 'bxs-star' : 'bx-star' }} text-warning"></i>
                                    @endfor
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">PDF File</label>
                            <div>
                                @if($book->pdf_file)
                                    <a href="{{ $book->pdf_file }}" target="_blank" class="btn btn-sm btn-light-primary">
                                        <i class="bx bxs-file-pdf"></i> Download PDF
                                    </a>
                                @else
                                    <span class="text-muted">Not available</span>
                                @endif
                            </div>
                        </div>
                    </div>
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
                        <p class="mb-0">{{ $book->meta_title ?? 'N/A' }}</p>
                    </div>
                     <div class="mb-3">
                        <label class="text-muted small">Meta Description</label>
                         <p class="mb-0">{{ $book->meta_description ?? 'N/A' }}</p>
                    </div>
                     <div>
                        <label class="text-muted small">Meta Keywords</label>
                        <p class="mb-0">
                            @if($book->meta_keywords)
                                @foreach(explode(',', $book->meta_keywords) as $keyword)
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
                            <p class="mb-0">{{ $book->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="text-muted small">Last Updated</label>
                            <p class="mb-0">{{ $book->updated_at->format('M d, Y h:i A') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Form -->
<form id="deleteForm" action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-none">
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
