@extends('layouts.backend_components.layout.app')

@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs5.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <h4 class="mb-0">About Us Content</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item">Settings</li>
                    <li class="breadcrumb-item active">About Us</li>
                </ol>
            </nav>
        </div>
    </div>

    <form action="{{ route('about-us.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-3">
                    <div class="card-header"><h5 class="card-title mb-0">About Reliance Publication House</h5></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="about_title" class="form-label">Title</label>
                            <input type="text" class="form-control @error('about_title') is-invalid @enderror" id="about_title" name="about_title" value="{{ old('about_title', $settings['about_title'] ?? 'About Reliance Publication House') }}">
                            @error('about_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="about_content" class="form-label">Content</label>
                            <textarea class="form-control summernote @error('about_content') is-invalid @enderror" id="about_content" name="about_content" rows="10">{{ old('about_content', $settings['about_content'] ?? '') }}</textarea>
                            @error('about_content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="mission_statement" class="form-label">Mission Statement</label>
                            <textarea class="form-control @error('mission_statement') is-invalid @enderror" id="mission_statement" name="mission_statement" rows="4">{{ old('mission_statement', $settings['mission_statement'] ?? '') }}</textarea>
                            @error('mission_statement')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="vision_statement" class="form-label">Vision Statement</label>
                            <textarea class="form-control @error('vision_statement') is-invalid @enderror" id="vision_statement" name="vision_statement" rows="4">{{ old('vision_statement', $settings['vision_statement'] ?? '') }}</textarea>
                            @error('vision_statement')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>





                
                <div class="mb-3 d-none">
                     <label for="slug" class="form-label">Slug</label>
                     <input type="text" class="form-control" id="slug" name="slug" value="{{ old('slug', $settings['slug'] ?? '') }}">
                </div>

            </div> <!-- End Left Col -->

            <div class="col-lg-4 mt-4 mt-lg-0">






                <!-- SEO Meta Tags -->
                <div class="card mb-3">
                    <div class="card-header"><h5 class="card-title mb-0">SEO Configuration</h5></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="meta_title" class="form-label">Meta Title</label>
                            <input type="text" class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title', $settings['meta_title'] ?? '') }}" placeholder="Title for Search Engines">
                        </div>
                        <div class="mb-3">
                            <label for="meta_description" class="form-label">Meta Description</label>
                            <textarea class="form-control" id="meta_description" name="meta_description" rows="3" placeholder="Description for Search Results">{{ old('meta_description', $settings['meta_description'] ?? '') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="meta_keywords" class="form-label">Meta Keywords</label>
                            <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $settings['meta_keywords'] ?? '') }}" placeholder="keyword1, keyword2, ...">
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><h5 class="card-title mb-0">Publish Status</h5></div>
                     <div class="card-body">
                        <div class="d-grid gap-2">
                             <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Changes</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs5.min.js"></script>
<script>
$(document).ready(function() {
    $('.summernote').summernote({
        height: 300,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link']],
            ['view', ['fullscreen', 'codeview']]
        ]
    });

    // Auto-generate Slug from Title
    const titleInput = document.getElementById('about_title');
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
});
</script>
@endpush
