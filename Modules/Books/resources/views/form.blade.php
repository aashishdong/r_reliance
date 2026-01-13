<div class="row">
    <!-- Left Column: Main Info -->
    <div class="col-lg-8">
        <!-- Basic Info Card -->
        <div class="card shadow-sm mb-5">
            <div class="card-header collapsible cursor-pointer rotate" data-bs-toggle="collapse" data-bs-target="#kt_docs_card_basic_info">
                <h3 class="card-title"><i class="bx bx-info-circle me-2 fs-3"></i> Basic Information</h3>
                <div class="card-toolbar rotate-180">
                    <i class="bx bx-chevron-down fs-1"></i>
                </div>
            </div>
            <div id="kt_docs_card_basic_info" class="collapse show">
                <div class="card-body">
                    <div class="mb-5 fv-row">
                        <label class="required form-label">Book Title</label>
                        <input type="text" name="title" class="form-control form-control-solid" placeholder="Enter book title" value="{{ old('title', $book->title ?? '') }}" required />
                    </div>

                    <div class="row mb-5">
                        <div class="col-md-6 fv-row">
                            <label class="required form-label">Author</label>
                            <select name="author_id" class="form-select form-select-solid" data-control="select2" data-placeholder="Select an author" required>
                                <option></option>
                                @foreach(\Modules\Authors\Models\Author::all() as $author)
                                    <option value="{{ $author->id }}" {{ (old('author_id', $book->author_id ?? '') == $author->id) ? 'selected' : '' }}>{{ $author->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 fv-row">
                            <label class="required form-label">Price (Rs.)</label>
                            <div class="input-group input-group-solid">
                                <span class="input-group-text">Rs.</span>
                                <input type="number" name="price" class="form-control form-control-solid" placeholder="0.00" step="0.01" value="{{ old('price', $book->price ?? '') }}" required />
                            </div>
                        </div>
                    </div>

                    <div class="mb-5 fv-row">
                        <label class="form-label">About This Book</label>
                        <textarea name="description" class="form-control form-control-solid" rows="4" placeholder="Detailed description of the book">{{ old('description', $book->description ?? '') }}</textarea>
                    </div>
                    
                    <div class="mb-5 fv-row">
                        <label class="form-label">What You'll Learn (Key Features)</label>
                        <textarea name="key_features" class="form-control form-control-solid" rows="4" placeholder="List key learning outcomes or features">{{ old('key_features', $book->key_features ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Publishing Details Card -->
        <div class="card shadow-sm mb-5">
             <div class="card-header collapsible cursor-pointer rotate" data-bs-toggle="collapse" data-bs-target="#kt_docs_card_publishing">
                <h3 class="card-title"><i class="bx bx-book-open me-2 fs-3"></i> Publishing Details</h3>
                <div class="card-toolbar rotate-180">
                    <i class="bx bx-chevron-down fs-1"></i>
                </div>
            </div>
            <div id="kt_docs_card_publishing" class="collapse show">
                <div class="card-body">
                    <div class="row mb-5">
                        <div class="col-md-4 fv-row">
                            <label class="form-label">ISBN</label>
                            <input type="text" name="isbn" class="form-control form-control-solid" placeholder="ISBN Number" value="{{ old('isbn', $book->isbn ?? '') }}" />
                        </div>
                        <div class="col-md-4 fv-row">
                             <label class="required form-label">Published Year</label>
                            <input type="number" name="publication_year" class="form-control form-control-solid" placeholder="YYYY" min="1900" max="{{ date('Y') + 1 }}" value="{{ old('publication_year', $book->publication_year ?? '') }}" required />
                        </div>
                        <div class="col-md-4 fv-row">
                            <label class="form-label">Total Pages</label>
                            <input type="number" name="total_pages" class="form-control form-control-solid" placeholder="Total pages" value="{{ old('total_pages', $book->total_pages ?? '') }}" />
                        </div>
                    </div>
                    
                    <div class="row mb-5">
                        <div class="col-md-4 fv-row">
                            <label class="form-label">Language</label>
                            <input type="text" name="language" class="form-control form-control-solid" placeholder="e.g. English, Nepali" value="{{ old('language', $book->language ?? 'English') }}" />
                        </div>
                        <div class="col-md-4 fv-row">
                            <label class="form-label">Class/Grade</label>
                            <select name="class" class="form-select form-select-solid">
                                <option value="">Select Class</option>
                                @foreach(['Nursery', 'LKG', 'UKG', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12'] as $class)
                                    <option value="{{ $class }}" {{ (old('class', $book->class ?? '') == $class) ? 'selected' : '' }}>Class {{ $class }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 fv-row">
                            <label class="required form-label">Subject</label>
                            <input type="text" name="subject" class="form-control form-control-solid" placeholder="e.g. Mathematics" value="{{ old('subject', $book->subject ?? '') }}" required />
                        </div>
                    </div>
                     <div class="mb-5 fv-row">
                        <label class="form-label">Curriculum Alignment</label>
                        <input type="text" name="curriculum_alignment" class="form-control form-control-solid" placeholder="e.g. CDC, Cambridge" value="{{ old('curriculum_alignment', $book->curriculum_alignment ?? '') }}" />
                    </div>
                </div>
            </div>
        </div>



        <!-- Book PDF (Moved) -->
        <div class="card shadow-sm mb-5">
            <div class="card-header">
                <h3 class="card-title"><i class="bx bxs-file-pdf me-2 fs-3"></i> Book PDF</h3>
            </div>
            <div class="card-body">
                    <div class="fv-row">
                    <label class="form-label">Upload PDF File</label>
                    <input type="file" name="pdf_file" class="form-control form-control-solid" accept="application/pdf" />
                    <div class="form-text">Max size: 20MB</div>
                        @if(isset($book) && $book->pdf_file)
                        <div class="mt-3">
                            <div class="alert alert-dismissible bg-light-primary border border-primary border-dashed d-flex flex-column flex-sm-row w-100 p-5">
                                <i class="bx bxs-file-pdf fs-2hx text-primary me-4 mb-5 mb-sm-0"></i>
                                <div class="d-flex flex-column pe-0 pe-sm-10">
                                    <h5 class="mb-1">Current PDF</h5>
                                    <div><a href="{{ $book->pdf_file }}" target="_blank" class="fw-bold text-primary text-hover-primary">Download</a></div>
                                    <input type="hidden" name="existing_pdf" value="{{ $book->pdf_file }}">
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>


    </div>

    <!-- Right Column: Media & Meta -->
    <div class="col-lg-4 mt-4 mt-lg-0">
        <div>





            <!-- Cover Image Card -->
            <div class="card shadow-sm mb-5">
                <div class="card-header">
                    <h3 class="card-title"><i class="bx bx-image me-2 fs-3"></i> Cover Image</h3>
                </div>
                <div class="card-body text-center pt-0">
                    <style> .image-input-placeholder { background-image: url('{{ asset('metronic/media/svg/avatars/blank.svg') }}'); } [data-bs-theme="dark"] .image-input-placeholder { background-image: url('{{ asset('metronic/media/svg/avatars/blank-dark.svg') }}'); } </style>
                    <div class="image-input image-input-empty image-input-outline image-input-placeholder mb-3" data-kt-image-input="true">
                        <?php 
                            $currentCover = null;
                            if(isset($book) && $book->cover_image) {
                                 $covers = json_decode($book->cover_image, true) ?? [];
                                 $currentCover = $covers[0] ?? null; 
                                 // Handle case where cover_image exists but logic saved specific string instead of array previously (backward compat)
                                 if(!$currentCover && !is_array(json_decode($book->cover_image, true))) $currentCover = $book->cover_image;
                            }
                        ?>
                        <div class="image-input-wrapper w-150px h-150px" style="background-image: url('{{ $currentCover ?? '' }}')"></div>
                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Change cover">
                            <i class="bi bi-pencil-fill fs-7"></i>
                            <input type="file" name="cover_image" accept=".png, .jpg, .jpeg" />
                            <input type="hidden" name="avatar_remove" />
                        </label>
                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel cover">
                            <i class="bi bi-x fs-2"></i>
                        </span>
                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove cover">
                            <i class="bi bi-x fs-2"></i>
                        </span>
                    </div>
                     <div class="text-muted fs-7">Set the book cover image. Only *.png, *.jpg and *.jpeg image files are accepted</div>
                     @if(isset($book) && $book->cover_image)
                        <input type="hidden" name="existing_images" value="{{ $book->cover_image }}">
                     @endif
                </div>
            </div>



            <!-- Rating Card -->
            <div class="card shadow-sm mb-5">
                 <div class="card-header">
                    <h3 class="card-title"><i class="bx bx-star me-2 fs-3"></i> Rating</h3>
                </div>
                <div class="card-body">
                     <div class="fv-row">
                        <label class="form-label">Book Rating (0-5)</label>
                        <input type="number" name="rating" class="form-control form-control-solid" placeholder="0.0 - 5.0" min="0" max="5" step="0.1" value="{{ old('rating', $book->rating ?? 0) }}" />
                        <div class="form-text mt-2">Enter a value between 0 and 5 (e.g., 4.5).</div>
                    </div>
                </div>
            </div>

            <!-- SEO & Metadata Card (Moved to Right) -->
            <x-forms.seo-card 
                :metaTitle="$book->meta_title ?? ''" 
                :metaDescription="$book->meta_description ?? ''" 
                :metaKeywords="$book->meta_keywords ?? ''" 
            />

            <!-- Publish Action Card (Moved to Bottom) -->
            <x-forms.publish-card :update="isset($book)" />
        </div>
    </div>
</div>
