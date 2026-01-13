<div class="row">
    <div class="col-lg-12">
    </div>
 <div class="col-lg-8">
    <div class="card mb-5 mb-xl-10">
        <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_author_details" aria-expanded="true" aria-controls="kt_author_details">
            <div class="card-title m-0">
                <h3 class="fw-bold m-0">Author Details</h3>
            </div>
        </div>
        <div id="kt_author_details" class="collapse show">
        <div class="card-body border-top p-9">
            <!-- Basic Info Row -->
            <div class="row mb-6">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-6 mb-4 fv-row">
                            <label class="required form-label fw-bold fs-6">Name</label>
                            <input type="text" name="name" class="form-control form-control-solid" placeholder="Enter author name" value="{{ old('name', $author->name ?? '') }}" required />
                        </div>
                        <div class="col-lg-6 mb-4 fv-row">
                            <label class="form-label fw-bold fs-6">Tag</label>
                            <input type="text" name="tag" class="form-control form-control-solid" placeholder="e.g. Bestseller, New" value="{{ old('tag', $author->tag ?? '') }}" />
                        </div>
                    </div>
                     <div class="row">
                        <div class="col-12 fv-row">
                            <label class="form-label fw-bold fs-6">About Author</label>
                            <textarea name="bio" class="form-control form-control-solid" rows="4" placeholder="Short biography...">{{ old('bio', $author->bio ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-6">
                <div class="col-12 mb-4 fv-row">
                    <label class="form-label fw-bold fs-6">Achievements & Recognition</label>
                    <textarea name="achievements_recognition" class="form-control form-control-solid" rows="4" placeholder="Notable achievements...">{{ old('achievements_recognition', $author->achievements_recognition ?? '') }}</textarea>
                </div>
            </div>

            <div class="row mb-6">
                <div class="col-12 mb-4 fv-row">
                    <label class="form-label fw-bold fs-6">Published Books (List)</label>
                    <textarea name="published_works" class="form-control form-control-solid" rows="4" placeholder="List of published books...">{{ old('published_works', $author->published_works ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </div>
    </div>


       <div class="card mb-5 mb-xl-10">
        <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_author_contact" aria-expanded="true" aria-controls="kt_author_contact">
          <div class="card-title m-0">
            <h3 class="fw-bold m-0">Contact Info</h3>
        </div>
    </div>
    <div id="kt_author_contact" class="collapse show">
        <div class="card-body border-top p-9">
            <div class="row mb-6">
                <!-- Email -->
                <div class="col-lg-4 mb-4 fv-row">
                    <label class="form-label fw-bold fs-6">Email</label>
                    <input type="email" name="email" class="form-control form-control-solid" placeholder="Enter email address" value="{{ old('email', $author->email ?? '') }}" />
                </div>
                <!-- Contact Number -->
                <div class="col-lg-4 mb-4 fv-row">
                    <label class="form-label fw-bold fs-6">Contact Number</label>
                    <input type="text" name="contact" class="form-control form-control-solid" placeholder="Enter contact number" value="{{ old('contact', $author->contact ?? '') }}" />
                </div>
                <!-- Books Published -->
                <div class="col-lg-4 mb-4 fv-row">
                    <label class="form-label fw-bold fs-6">Number of Books Published</label>
                    <input type="number" name="books_published" class="form-control form-control-solid" placeholder="e.g. 5" value="{{ old('books_published', $author->books_published ?? '') }}" />
                </div>
            </div>

            <div class="row mb-6">
                <div class="col-lg-6 mb-4 fv-row">
                    <label class="form-label fw-bold fs-6">LinkedIn Profile</label>
                    <input type="url" name="linkedin_profile" class="form-control form-control-solid" placeholder="https://linkedin.com/in/..." value="{{ old('linkedin_profile', $author->linkedin_profile ?? '') }}" />
                </div>
                <div class="col-lg-6 mb-4 fv-row">
                    <label class="form-label fw-bold fs-6">Website</label>
                    <input type="url" name="website" class="form-control form-control-solid" placeholder="https://example.com" value="{{ old('website', $author->website ?? '') }}" />
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>


    <div class="col-lg-4 mt-4 mt-lg-0">



     <div class="col-lg-12">
            <!-- Author Photo -->
            <div class="card mb-5 mb-xl-10">
                <div class="card-header border-0">
                    <div class="card-title m-0"><h3 class="fw-bold m-0">Author Photo</h3></div>
                </div>
                <div class="card-body border-top p-9 text-center">
                    <style>
                        .image-input-placeholder {
                            background-image: url('{{ asset('metronic/media/svg/avatars/blank.svg') }}');
                        }
                        [data-bs-theme="dark"] .image-input-placeholder {
                            background-image: url('{{ asset('metronic/media/svg/avatars/blank-dark.svg') }}');
                        }
                    </style>
                    
                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('{{ asset('metronic/media/svg/avatars/blank.svg') }}')">
                        <div class="image-input-wrapper w-150px h-150px" style="background-image: url('{{ isset($author) && $author->photo ? asset($author->photo) : asset('metronic/media/svg/avatars/blank.svg') }}')"></div>
                        
                        <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                        data-kt-image-input-action="change"
                        data-bs-toggle="tooltip"
                        title="Change avatar">
                            <i class="ki-duotone ki-pencil fs-6"><span class="path1"></span><span class="path2"></span></i>
                            <input type="file" name="photo" accept=".png, .jpg, .jpeg" />
                            <input type="hidden" name="avatar_remove" />
                            @if(isset($author) && $author->photo)
                                 <input type="hidden" name="existing_author_photo" value="{{ $author->photo }}">
                            @endif
                        </label>
                        
                        <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                        data-kt-image-input-action="cancel"
                        title="Cancel avatar">
                            <i class="ki-outline ki-cross fs-3"></i>
                        </span>
                        
                        <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                        data-kt-image-input-action="remove"
                        title="Remove avatar">
                            <i class="ki-outline ki-cross fs-3"></i>
                        </span>
                    </div>
                    <div class="text-muted fs-7 mt-2">Allowed file types: png, jpg, jpeg.</div>
                </div>
            </div>

            <!-- SEO Card -->
            <x-forms.seo-card 
                :metaTitle="$author->meta_title ?? ''" 
                :metaDescription="$author->meta_description ?? ''" 
                :metaKeywords="$author->meta_keywords ?? ''" 
            />

            <!-- Actions -->
            <x-forms.publish-card :update="isset($author)" />
    </div>
</div>
    </div>

    </div>

 @stack('js')
