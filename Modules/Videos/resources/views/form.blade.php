@extends('layouts.backend_components.layout.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <h4 class="mb-0">{{ isset($video) ? 'Edit Video' : 'Add New Video' }}</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('videos.index') }}">Videos</a></li>
                    <li class="breadcrumb-item active">{{ isset($video) ? 'Edit' : 'Create' }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <form id="kt_videos_form" action="{{ isset($video) ? route('videos.update', $video->id) : route('videos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($video)) @method('PUT') @endif

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3 fv-row">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $video->title ?? '') }}" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3 fv-row">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $video->description ?? '') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>


                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><h5 class="card-title mb-0">Video Source</h5></div>
                    <div class="card-body">
                         <div class="mb-3 fv-row">
                            <label for="video_url" class="form-label">Video URL (YouTube, Vimeo, etc.)</label>
                            <input type="url" class="form-control @error('video_url') is-invalid @enderror" id="video_url" name="video_url" value="{{ old('video_url', $video->video_url ?? '') }}" placeholder="https://youtube.com/watch?v=...">
                            @error('video_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3 fv-row">
                            <label for="video_upload" class="form-label">Or Upload Video File</label>
                            <input type="file" class="form-control @error('video_upload') is-invalid @enderror" id="video_upload" name="video_upload" accept="video/*">
                            @error('video_upload')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if(isset($video) && $video->video_upload)
                                <small class="text-muted d-block mt-1">Current: {{ basename($video->video_upload) }}</small>
                            @endif
                        </div>
                    </div>
                </div>
            
                <div class="mb-3 d-none">
                    <label for="slug" class="form-label">Slug</label>
                    <input type="text" class="form-control" id="slug" name="slug" value="{{ old('slug', $video->slug ?? '') }}">
                </div>
            </div>

            <div class="col-lg-4 mt-4 mt-lg-0">


                <x-forms.seo-card 
                    :metaTitle="$video->meta_title ?? ''" 
                    :metaDescription="$video->meta_description ?? ''" 
                    :metaKeywords="$video->meta_keywords ?? ''" 
                />

                <x-forms.publish-card :update="isset($video)" />
            </div>
        </div>
    </form>
</div>
@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('kt_videos_form');
    var validator = FormValidation.formValidation(
        form,
        {
            fields: {
                'title': {
                    validators: {
                        notEmpty: {
                            message: 'Title is required'
                        }
                    }
                },
                'video_url': {
                    validators: {
                        uri: {
                            message: 'The video URL is not valid'
                        }
                    }
                }
            },
            plugins: {
                trigger: new FormValidation.plugins.Trigger(),
                bootstrap: new FormValidation.plugins.Bootstrap5({
                    rowSelector: '.fv-row',
                    eleInvalidClass: '',
                    eleValidClass: ''
                })
            }
        }
    );

    const submitButton = document.getElementById('kt_videos_submit');
    submitButton.addEventListener('click', function (e) {
        e.preventDefault();
        if (validator) {
            validator.validate().then(function (status) {
                if (status == 'Valid') {
                    submitButton.setAttribute('data-kt-indicator', 'on');
                    submitButton.disabled = true;
                    setTimeout(function () {
                        submitButton.removeAttribute('data-kt-indicator');
                        submitButton.disabled = false;
                        form.submit();
                    }, 1000);
                } else {
                    Swal.fire({
                        text: "Please correct the errors before submitting.",
                        icon: "error",
                        buttonsStyling: false,
                        confirmButtonText: "Ok, got it!",
                        customClass: { confirmButton: "btn btn-primary" }
                    });
                }
            });
        }
    });

    // Auto-generate Slug
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');
    if(titleInput && slugInput) {
        titleInput.addEventListener('input', function() {
            let slug = this.value.toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
            slugInput.value = slug;
        });
    }
</script>
@endpush
