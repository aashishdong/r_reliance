@props(['metaTitle' => null, 'metaDescription' => null, 'metaKeywords' => null])

<div class="card mb-3">
    <div class="card-header">
         <h5 class="card-title mb-0">SEO & Metadata</h5>
    </div>
     <div class="card-body">
        <div class="mb-3">
            <label for="meta_title" class="form-label">Meta Title</label>
            <input type="text" class="form-control @error('meta_title') is-invalid @enderror" id="meta_title" name="meta_title" value="{{ old('meta_title', $metaTitle) }}">
            @error('meta_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
         <div class="mb-3">
            <label for="meta_description" class="form-label">Meta Description</label>
             <textarea class="form-control @error('meta_description') is-invalid @enderror" id="meta_description" name="meta_description" rows="3">{{ old('meta_description', $metaDescription) }}</textarea>
            @error('meta_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
         <div class="mb-3">
            <label for="meta_keywords" class="form-label">Meta Keywords</label>
            <input type="text" class="form-control @error('meta_keywords') is-invalid @enderror" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $metaKeywords) }}" placeholder="keyword1, keyword2, ...">
             @error('meta_keywords')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
