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
                        <input type="text" name="title" class="form-control form-control-solid" placeholder="Enter book title" value="<?php echo e(old('title', $book->title ?? '')); ?>" required />
                    </div>

                    <div class="row mb-5">
                        <div class="col-md-6 fv-row">
                            <label class="required form-label">Author</label>
                            <select name="author_id" class="form-select form-select-solid" data-control="select2" data-placeholder="Select an author" required>
                                <option></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = \Modules\Authors\Models\Author::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $author): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($author->id); ?>" <?php echo e((old('author_id', $book->author_id ?? '') == $author->id) ? 'selected' : ''); ?>><?php echo e($author->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-6 fv-row">
                            <label class="required form-label">Price (Rs.)</label>
                            <div class="input-group input-group-solid">
                                <span class="input-group-text">Rs.</span>
                                <input type="number" name="price" class="form-control form-control-solid" placeholder="0.00" step="0.01" value="<?php echo e(old('price', $book->price ?? '')); ?>" required />
                            </div>
                        </div>
                    </div>

                    <div class="mb-5 fv-row">
                        <label class="form-label">About This Book</label>
                        <textarea name="description" class="form-control form-control-solid" rows="4" placeholder="Detailed description of the book"><?php echo e(old('description', $book->description ?? '')); ?></textarea>
                    </div>
                    
                    <div class="mb-5 fv-row">
                        <label class="form-label">What You'll Learn (Key Features)</label>
                        <textarea name="key_features" class="form-control form-control-solid" rows="4" placeholder="List key learning outcomes or features"><?php echo e(old('key_features', $book->key_features ?? '')); ?></textarea>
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
                            <input type="text" name="isbn" class="form-control form-control-solid" placeholder="ISBN Number" value="<?php echo e(old('isbn', $book->isbn ?? '')); ?>" />
                        </div>
                        <div class="col-md-4 fv-row">
                             <label class="required form-label">Published Year</label>
                            <input type="number" name="publication_year" class="form-control form-control-solid" placeholder="YYYY" min="1900" max="<?php echo e(date('Y') + 1); ?>" value="<?php echo e(old('publication_year', $book->publication_year ?? '')); ?>" required />
                        </div>
                        <div class="col-md-4 fv-row">
                            <label class="form-label">Total Pages</label>
                            <input type="number" name="total_pages" class="form-control form-control-solid" placeholder="Total pages" value="<?php echo e(old('total_pages', $book->total_pages ?? '')); ?>" />
                        </div>
                    </div>
                    
                    <div class="row mb-5">
                        <div class="col-md-4 fv-row">
                            <label class="form-label">Language</label>
                            <input type="text" name="language" class="form-control form-control-solid" placeholder="e.g. English, Nepali" value="<?php echo e(old('language', $book->language ?? 'English')); ?>" />
                        </div>
                        <div class="col-md-4 fv-row">
                            <label class="form-label">Class/Grade</label>
                            <select name="class" class="form-select form-select-solid">
                                <option value="">Select Class</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['Nursery', 'LKG', 'UKG', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($class); ?>" <?php echo e((old('class', $book->class ?? '') == $class) ? 'selected' : ''); ?>>Class <?php echo e($class); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-4 fv-row">
                            <label class="required form-label">Subject</label>
                            <input type="text" name="subject" class="form-control form-control-solid" placeholder="e.g. Mathematics" value="<?php echo e(old('subject', $book->subject ?? '')); ?>" required />
                        </div>
                    </div>
                     <div class="mb-5 fv-row">
                        <label class="form-label">Curriculum Alignment</label>
                        <input type="text" name="curriculum_alignment" class="form-control form-control-solid" placeholder="e.g. CDC, Cambridge" value="<?php echo e(old('curriculum_alignment', $book->curriculum_alignment ?? '')); ?>" />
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
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($book) && $book->pdf_file): ?>
                        <div class="mt-3">
                            <div class="alert alert-dismissible bg-light-primary border border-primary border-dashed d-flex flex-column flex-sm-row w-100 p-5">
                                <i class="bx bxs-file-pdf fs-2hx text-primary me-4 mb-5 mb-sm-0"></i>
                                <div class="d-flex flex-column pe-0 pe-sm-10">
                                    <h5 class="mb-1">Current PDF</h5>
                                    <div><a href="<?php echo e($book->pdf_file); ?>" target="_blank" class="fw-bold text-primary text-hover-primary">Download</a></div>
                                    <input type="hidden" name="existing_pdf" value="<?php echo e($book->pdf_file); ?>">
                                </div>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
                    <style> .image-input-placeholder { background-image: url('<?php echo e(asset('metronic/media/svg/avatars/blank.svg')); ?>'); } [data-bs-theme="dark"] .image-input-placeholder { background-image: url('<?php echo e(asset('metronic/media/svg/avatars/blank-dark.svg')); ?>'); } </style>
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
                        <div class="image-input-wrapper w-150px h-150px" style="background-image: url('<?php echo e($currentCover ?? ''); ?>')"></div>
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
                     <?php if(isset($book) && $book->cover_image): ?>
                        <input type="hidden" name="existing_images" value="<?php echo e($book->cover_image); ?>">
                     <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
                        <input type="number" name="rating" class="form-control form-control-solid" placeholder="0.0 - 5.0" min="0" max="5" step="0.1" value="<?php echo e(old('rating', $book->rating ?? 0)); ?>" />
                        <div class="form-text mt-2">Enter a value between 0 and 5 (e.g., 4.5).</div>
                    </div>
                </div>
            </div>

            <!-- SEO & Metadata Card (Moved to Right) -->
            <?php if (isset($component)) { $__componentOriginalb514f3476f0dba32bc9497f2320fd6d3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb514f3476f0dba32bc9497f2320fd6d3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.forms.seo-card','data' => ['metaTitle' => $book->meta_title ?? '','metaDescription' => $book->meta_description ?? '','metaKeywords' => $book->meta_keywords ?? '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('forms.seo-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['metaTitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($book->meta_title ?? ''),'metaDescription' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($book->meta_description ?? ''),'metaKeywords' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($book->meta_keywords ?? '')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb514f3476f0dba32bc9497f2320fd6d3)): ?>
<?php $attributes = $__attributesOriginalb514f3476f0dba32bc9497f2320fd6d3; ?>
<?php unset($__attributesOriginalb514f3476f0dba32bc9497f2320fd6d3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb514f3476f0dba32bc9497f2320fd6d3)): ?>
<?php $component = $__componentOriginalb514f3476f0dba32bc9497f2320fd6d3; ?>
<?php unset($__componentOriginalb514f3476f0dba32bc9497f2320fd6d3); ?>
<?php endif; ?>

            <!-- Publish Action Card (Moved to Bottom) -->
            <?php if (isset($component)) { $__componentOriginald4d946f45bf2d42637b1cdc2fb2d463d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald4d946f45bf2d42637b1cdc2fb2d463d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.forms.publish-card','data' => ['update' => isset($book)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('forms.publish-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['update' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(isset($book))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald4d946f45bf2d42637b1cdc2fb2d463d)): ?>
<?php $attributes = $__attributesOriginald4d946f45bf2d42637b1cdc2fb2d463d; ?>
<?php unset($__attributesOriginald4d946f45bf2d42637b1cdc2fb2d463d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald4d946f45bf2d42637b1cdc2fb2d463d)): ?>
<?php $component = $__componentOriginald4d946f45bf2d42637b1cdc2fb2d463d; ?>
<?php unset($__componentOriginald4d946f45bf2d42637b1cdc2fb2d463d); ?>
<?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH D:\laragon\www\reliance_backend\Modules/Books\resources/views/form.blade.php ENDPATH**/ ?>