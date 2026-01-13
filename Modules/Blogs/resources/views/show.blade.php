@extends('layouts.backend_components.layout.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Blog Details</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('blogs.index') }}">Blogs</a></li>
                            <li class="breadcrumb-item active">{{ $blog->blog_name }}</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-warning"><i class="bx bx-edit"></i> Edit</a>
                    <button type="button" class="btn btn-danger" id="deleteBtn"><i class="bx bx-trash"></i> Delete</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            @if($blog->image)
            <div class="card mb-3">
                <img src="{{ asset($blog->image) }}" class="card-img-top" alt="{{ $blog->blog_name }}">
            </div>
            @endif

            <div class="card mb-3">
                <div class="card-body">
                    <h2 class="mb-3">{{ $blog->blog_name }}</h2>
                    @if($blog->writer_name)
                        <p class="text-muted mb-3"><i class="bx bx-user"></i> By {{ $blog->writer_name }}</p>
                    @endif
                    <p>{{ $blog->description }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header"><h5 class="card-title mb-0">Details</h5></div>
                <div class="card-body">
                    <div class="mb-2">
                        <label class="text-muted small">Status</label>
                        <p><span class="badge bg-{{ $blog->status ? 'success' : 'secondary' }}">{{ $blog->status ? 'Active' : 'Inactive' }}</span></p>
                    </div>
                    @if($blog->tags)
                    <div class="mb-2">
                        <label class="text-muted small">Tags</label>
                        <p>{{ $blog->tags }}</p>
                    </div>
                    @endif
                    @if($blog->file)
                    <div class="mb-2">
                        <label class="text-muted small">Attachment</label>
                        <p><a href="{{ asset($blog->file) }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bx bx-download"></i> Download</a></p>
                    </div>
                    @endif
                    <div class="mb-2">
                        <label class="text-muted small">Created</label>
                        <p>{{ $blog->created_at->format('M d, Y h:i A') }}</p>
                    </div>
                    <div>
                        <label class="text-muted small">Updated</label>
                        <p>{{ $blog->updated_at->format('M d, Y h:i A') }}</p>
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
                        <p class="mb-0">{{ $blog->meta_title ?? 'N/A' }}</p>
                    </div>
                     <div class="mb-3">
                        <label class="text-muted small">Meta Description</label>
                         <p class="mb-0">{{ $blog->meta_description ?? 'N/A' }}</p>
                    </div>
                     <div>
                        <label class="text-muted small">Meta Keywords</label>
                        <p class="mb-0">
                            @if($blog->meta_keywords)
                                @foreach(explode(',', $blog->meta_keywords) as $keyword)
                                    <span class="badge badge-light-primary">{{ trim($keyword) }}</span>
                                @endforeach
                            @else
                                N/A
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="deleteForm" action="{{ route('blogs.destroy', $blog->id) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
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
</script>
@endpush
