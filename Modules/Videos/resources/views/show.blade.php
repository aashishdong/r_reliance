@extends('layouts.backend_components.layout.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Video Details</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('videos.index') }}">Videos</a></li>
                            <li class="breadcrumb-item active">{{ $video->title }}</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('videos.edit', $video->id) }}" class="btn btn-warning"><i class="bx bx-edit"></i> Edit</a>
                    <button type="button" class="btn btn-danger" id="deleteBtn"><i class="bx bx-trash"></i> Delete</button>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h3 class="mb-3">{{ $video->title }}</h3>
            
            @if($video->video_url)
                <div class="ratio ratio-16x9 mb-3">
                    <iframe src="{{ $video->video_url }}" allowfullscreen></iframe>
                </div>
            @elseif($video->video_upload)
                <video controls class="w-100 mb-3">
                    <source src="{{ asset($video->video_upload) }}" type="video/mp4">
                </video>
            @endif

            @if($video->description)
                <p>{{ $video->description }}</p>
            @endif

           

            <!-- SEO Metadata -->
            <div class="card mt-4 mb-3">
                <div class="card-header">
                     <h5 class="card-title mb-0">SEO & Metadata</h5>
                </div>
                 <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Meta Title</label>
                        <p class="mb-0">{{ $video->meta_title ?? 'N/A' }}</p>
                    </div>
                     <div class="mb-3">
                        <label class="text-muted small">Meta Description</label>
                         <p class="mb-0">{{ $video->meta_description ?? 'N/A' }}</p>
                    </div>
                     <div>
                        <label class="text-muted small">Meta Keywords</label>
                        <p class="mb-0">
                            @if($video->meta_keywords)
                                @foreach(explode(',', $video->meta_keywords) as $keyword)
                                    <span class="badge badge-light-primary">{{ trim($keyword) }}</span>
                                @endforeach
                            @else
                                N/A
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <hr>
            <small class="text-muted">Created: {{ $video->created_at->format('M d, Y h:i A') }}</small>
        </div>
    </div>
</div>

<form id="deleteForm" action="{{ route('videos.destroy', $video->id) }}" method="POST" class="d-none">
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
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $('#deleteForm').submit();
        }
    });
});
</script>
@endpush
