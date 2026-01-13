<?php $__env->startPush('css'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .image-preview { max-width: 200px; max-height: 200px; object-fit: cover; border: 2px dashed #ddd; padding: 5px; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <h4 class="mb-0"><?php echo e(isset($blog) ? 'Edit Blog' : 'Add New Blog'); ?></h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('blogs.index')); ?>">Blogs</a></li>
                    <li class="breadcrumb-item active"><?php echo e(isset($blog) ? 'Edit' : 'Create'); ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <form id="kt_blogs_form" action="<?php echo e(isset($blog) ? route('blogs.update', $blog->id) : route('blogs.store')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($blog)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<div class="row">
    <!-- Left Column: Main Info -->
    <div class="col-lg-8">
        <!-- Blog Information Card -->
        <div class="card shadow-sm mb-5">
            <div class="card-header collapsible cursor-pointer rotate" data-bs-toggle="collapse" data-bs-target="#kt_docs_card_blog_info">
                <h3 class="card-title"><i class="bx bx-news me-2 fs-3"></i> Blog Information</h3>
                <div class="card-toolbar rotate-180">
                    <i class="bx bx-chevron-down fs-1"></i>
                </div>
            </div>
             <div id="kt_docs_card_blog_info" class="collapse show">
                <div class="card-body">
                    <div class="mb-5 fv-row">
                        <label for="blog_name" class="form-label">Blog Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-solid <?php $__errorArgs = ['blog_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="blog_name" name="blog_name" value="<?php echo e(old('blog_name', $blog->blog_name ?? '')); ?>" required placeholder="Enter blog title">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['blog_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="row mb-5">
                        <div class="col-md-6 fv-row">
                            <label for="author_id" class="form-label">Author <span class="text-danger">*</span></label>
                            <select name="author_id" id="author_id" class="form-select form-select-solid" data-control="select2" data-placeholder="Select an author" required>
                                <option></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = \Modules\Authors\Models\Author::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $author): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($author->id); ?>" <?php echo e((old('author_id', $blog->author_id ?? '') == $author->id) ? 'selected' : ''); ?>><?php echo e($author->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </select>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['author_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="col-md-6 fv-row">
                            <label for="writer_name" class="form-label">Writer Name (Display)</label>
                            <input type="text" class="form-control form-control-solid <?php $__errorArgs = ['writer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="writer_name" name="writer_name" value="<?php echo e(old('writer_name', $blog->writer_name ?? '')); ?>" placeholder="Name to display on blog">
                        </div>
                    </div>

                    <div class="row mb-5">
                         <div class="col-md-6 fv-row">
                            <label for="published_date" class="form-label">Published Date</label>
                            <input type="date" class="form-control form-control-solid <?php $__errorArgs = ['published_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="published_date" name="published_date" value="<?php echo e(old('published_date', isset($blog->published_date) ? \Carbon\Carbon::parse($blog->published_date)->format('Y-m-d') : date('Y-m-d'))); ?>">
                        </div>
                        <div class="col-md-6 fv-row">
                            <label for="tag" class="form-label">Tag</label>
                            <input type="text" class="form-control form-control-solid <?php $__errorArgs = ['tag'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="tag" name="tag" value="<?php echo e(old('tag', $blog->tag ?? '')); ?>" placeholder="e.g. Travel, Tech">
                        </div>
                    </div>

                    <div class="mb-5 fv-row">
                        <label for="description" class="form-label">Short Description</label>
                        <textarea class="form-control form-control-solid <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="description" name="description" rows="3" placeholder="Brief summary"><?php echo e(old('description', $blog->description ?? '')); ?></textarea>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    
                     <div class="mb-5 fv-row">
                        <label for="content" class="form-label">Content</label>
                        <textarea class="form-control form-control-solid <?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="content" name="content" rows="30" placeholder="Full blog content"><?php echo e(old('content', $blog->content ?? '')); ?></textarea>
                    </div>

                    <div class="mb-3 d-none">
                        <label for="slug" class="form-label">Slug</label>
                        <input type="text" class="form-control" id="slug" name="slug" value="<?php echo e(old('slug', $blog->slug ?? '')); ?>">
                    </div>
                </div>
            </div>
        </div>


        </div>








    <!-- Right Column: Status & Media (Sticky) -->
    <div class="col-lg-4 mt-4 mt-lg-0">
        <!-- Featured Image Card -->
        <div class="card shadow-sm mb-5">
            <div class="card-header">
                    <h3 class="card-title"><i class="bx bx-image me-2 fs-3"></i> Featured Image</h3>
            </div>
            <div class="card-body text-center">
                <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('<?php echo e(asset('metronic/media/svg/avatars/blank.svg')); ?>')">
                    <div class="image-input-wrapper w-200px h-200px" style="background-image: url('<?php echo e(isset($blog) && $blog->image ? asset($blog->image) : asset('metronic/media/svg/avatars/blank.svg')); ?>'); background-size: cover; background-position: center;"></div>
                    
                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                    data-kt-image-input-action="change"
                    data-bs-toggle="tooltip"
                    title="Change image">
                        <i class="ki-duotone ki-pencil fs-6"><span class="path1"></span><span class="path2"></span></i>
                        <input type="file" name="image" accept=".png, .jpg, .jpeg" />
                        <input type="hidden" name="avatar_remove" />
                        <?php if(isset($blog) && $blog->image): ?>
                             <input type="hidden" name="existing_blog_image" value="<?php echo e($blog->image); ?>">
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </label>
                    
                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                    data-kt-image-input-action="cancel"
                    title="Cancel image">
                        <i class="ki-outline ki-cross fs-3"></i>
                    </span>
                    
                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                    data-kt-image-input-action="remove"
                    title="Remove image">
                        <i class="ki-outline ki-cross fs-3"></i>
                    </span>
                </div>
                <div class="text-muted fs-7 mt-2">Allowed file types: png, jpg, jpeg.</div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback d-block"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <?php if (isset($component)) { $__componentOriginalb514f3476f0dba32bc9497f2320fd6d3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb514f3476f0dba32bc9497f2320fd6d3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.forms.seo-card','data' => ['metaTitle' => $blog->meta_title ?? '','metaDescription' => $blog->meta_description ?? '','metaKeywords' => $blog->meta_keywords ?? '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('forms.seo-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['metaTitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($blog->meta_title ?? ''),'metaDescription' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($blog->meta_description ?? ''),'metaKeywords' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($blog->meta_keywords ?? '')]); ?>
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

        <!-- Status Card -->
        <div class="card shadow-sm mb-5">
            <div class="card-header">
                    <h3 class="card-title"><i class="bx bx-toggle-left me-2 fs-3"></i> Status</h3>
            </div>
            <div class="card-body">
                <div class="fv-row">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select form-select-solid <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="status" name="status">
                        <option value="1" <?php echo e(old('status', $blog->status ?? 1) == 1 ? 'selected' : ''); ?>>Active</option>
                        <option value="0" <?php echo e(old('status', $blog->status ?? 1) == 0 ? 'selected' : ''); ?>>Inactive</option>
                    </select>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>

        <?php if (isset($component)) { $__componentOriginald4d946f45bf2d42637b1cdc2fb2d463d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald4d946f45bf2d42637b1cdc2fb2d463d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.forms.publish-card','data' => ['update' => isset($blog)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('forms.publish-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['update' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(isset($blog))]); ?>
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
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
<script>
$(document).ready(function() {
    $('#blog_name').on('input', function() {
        const slug = $(this).val().toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
        $('#slug').val(slug);
    });

    // Form Validation logic
    const form = document.getElementById('kt_blogs_form');
    var validator = FormValidation.formValidation(
        form,
        {
            fields: {
                'blog_name': {
                    validators: {
                        notEmpty: {
                            message: 'Blog name is required'
                        }
                    }
                },
                'writer_name': {
                    validators: {
                         notEmpty: {
                            message: 'Writer name is required'
                        }
                    }
                },
                'status': {
                    validators: {
                        notEmpty: {
                            message: 'Status is required'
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

    const submitButton = document.getElementById('kt_blogs_submit');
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

});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.backend_components.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\reliance_backend\Modules/Blogs\resources/views/form.blade.php ENDPATH**/ ?>