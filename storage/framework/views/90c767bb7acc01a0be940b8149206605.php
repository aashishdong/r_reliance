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
                            <input type="text" name="name" class="form-control form-control-solid" placeholder="Enter author name" value="<?php echo e(old('name', $author->name ?? '')); ?>" required />
                        </div>
                        <div class="col-lg-6 mb-4 fv-row">
                            <label class="form-label fw-bold fs-6">Tag</label>
                            <input type="text" name="tag" class="form-control form-control-solid" placeholder="e.g. Bestseller, New" value="<?php echo e(old('tag', $author->tag ?? '')); ?>" />
                        </div>
                    </div>
                     <div class="row">
                        <div class="col-12 fv-row">
                            <label class="form-label fw-bold fs-6">About Author</label>
                            <textarea name="bio" class="form-control form-control-solid" rows="4" placeholder="Short biography..."><?php echo e(old('bio', $author->bio ?? '')); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-6">
                <div class="col-12 mb-4 fv-row">
                    <label class="form-label fw-bold fs-6">Achievements & Recognition</label>
                    <textarea name="achievements_recognition" class="form-control form-control-solid" rows="4" placeholder="Notable achievements..."><?php echo e(old('achievements_recognition', $author->achievements_recognition ?? '')); ?></textarea>
                </div>
            </div>

            <div class="row mb-6">
                <div class="col-12 mb-4 fv-row">
                    <label class="form-label fw-bold fs-6">Published Books (List)</label>
                    <textarea name="published_works" class="form-control form-control-solid" rows="4" placeholder="List of published books..."><?php echo e(old('published_works', $author->published_works ?? '')); ?></textarea>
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
                    <input type="email" name="email" class="form-control form-control-solid" placeholder="Enter email address" value="<?php echo e(old('email', $author->email ?? '')); ?>" />
                </div>
                <!-- Contact Number -->
                <div class="col-lg-4 mb-4 fv-row">
                    <label class="form-label fw-bold fs-6">Contact Number</label>
                    <input type="text" name="contact" class="form-control form-control-solid" placeholder="Enter contact number" value="<?php echo e(old('contact', $author->contact ?? '')); ?>" />
                </div>
                <!-- Books Published -->
                <div class="col-lg-4 mb-4 fv-row">
                    <label class="form-label fw-bold fs-6">Number of Books Published</label>
                    <input type="number" name="books_published" class="form-control form-control-solid" placeholder="e.g. 5" value="<?php echo e(old('books_published', $author->books_published ?? '')); ?>" />
                </div>
            </div>

            <div class="row mb-6">
                <div class="col-lg-6 mb-4 fv-row">
                    <label class="form-label fw-bold fs-6">LinkedIn Profile</label>
                    <input type="url" name="linkedin_profile" class="form-control form-control-solid" placeholder="https://linkedin.com/in/..." value="<?php echo e(old('linkedin_profile', $author->linkedin_profile ?? '')); ?>" />
                </div>
                <div class="col-lg-6 mb-4 fv-row">
                    <label class="form-label fw-bold fs-6">Website</label>
                    <input type="url" name="website" class="form-control form-control-solid" placeholder="https://example.com" value="<?php echo e(old('website', $author->website ?? '')); ?>" />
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
                            background-image: url('<?php echo e(asset('metronic/media/svg/avatars/blank.svg')); ?>');
                        }
                        [data-bs-theme="dark"] .image-input-placeholder {
                            background-image: url('<?php echo e(asset('metronic/media/svg/avatars/blank-dark.svg')); ?>');
                        }
                    </style>
                    
                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('<?php echo e(asset('metronic/media/svg/avatars/blank.svg')); ?>')">
                        <div class="image-input-wrapper w-150px h-150px" style="background-image: url('<?php echo e(isset($author) && $author->photo ? asset($author->photo) : asset('metronic/media/svg/avatars/blank.svg')); ?>')"></div>
                        
                        <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                        data-kt-image-input-action="change"
                        data-bs-toggle="tooltip"
                        title="Change avatar">
                            <i class="ki-duotone ki-pencil fs-6"><span class="path1"></span><span class="path2"></span></i>
                            <input type="file" name="photo" accept=".png, .jpg, .jpeg" />
                            <input type="hidden" name="avatar_remove" />
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($author) && $author->photo): ?>
                                 <input type="hidden" name="existing_author_photo" value="<?php echo e($author->photo); ?>">
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
            <?php if (isset($component)) { $__componentOriginalb514f3476f0dba32bc9497f2320fd6d3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb514f3476f0dba32bc9497f2320fd6d3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.forms.seo-card','data' => ['metaTitle' => $author->meta_title ?? '','metaDescription' => $author->meta_description ?? '','metaKeywords' => $author->meta_keywords ?? '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('forms.seo-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['metaTitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($author->meta_title ?? ''),'metaDescription' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($author->meta_description ?? ''),'metaKeywords' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($author->meta_keywords ?? '')]); ?>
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

            <!-- Actions -->
            <?php if (isset($component)) { $__componentOriginald4d946f45bf2d42637b1cdc2fb2d463d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald4d946f45bf2d42637b1cdc2fb2d463d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.forms.publish-card','data' => ['update' => isset($author)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('forms.publish-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['update' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(isset($author))]); ?>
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

    </div>

 <?php echo $__env->yieldPushContent('js'); ?>
<?php /**PATH C:\Users\user\Documents\GitHub\reliance_backend\Modules/Authors\resources/views/form.blade.php ENDPATH**/ ?>