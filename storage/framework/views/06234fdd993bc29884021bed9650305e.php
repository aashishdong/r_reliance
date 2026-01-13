<?php $__env->startPush('css'); ?>
<style>
    .image-input-placeholder { background-image: url('<?php echo e(asset('metronic/media/svg/avatars/blank.svg')); ?>'); }
    [data-bs-theme="dark"] .image-input-placeholder { background-image: url('<?php echo e(asset('metronic/media/svg/avatars/blank-dark.svg')); ?>'); }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <h4 class="mb-0"><?php echo e(isset($hero) ? 'Edit Slide' : 'Add New Slide'); ?></h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('homepage.hero.index')); ?>">Hero Sections</a></li>
                    <li class="breadcrumb-item active"><?php echo e(isset($hero) ? 'Edit' : 'Create'); ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <form action="<?php echo e(isset($hero) ? route('homepage.hero.update', $hero->id) : route('homepage.hero.store')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($hero)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="row">
            <!-- Left Column: Hero Image -->
            <div class="col-lg-6">
                <!-- Hero Image -->
                <div class="card shadow-sm mb-5">
                    <div class="card-header">
                        <h3 class="card-title required">Hero Image</h3>
                    </div>
                    <div class="card-body text-center">
                        <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('<?php echo e(asset('metronic/media/svg/avatars/blank.svg')); ?>')">
                            <div class="image-input-wrapper w-300px h-300px" style="background-image: url('<?php echo e(isset($hero) && $hero->image ? asset($hero->image) : asset('metronic/media/svg/avatars/blank.svg')); ?>')"></div>
                            
                            <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                            data-kt-image-input-action="change"
                            data-bs-toggle="tooltip"
                            title="Change image">
                                <i class="ki-duotone ki-pencil fs-6"><span class="path1"></span><span class="path2"></span></i>
                                <input type="file" name="image" accept=".png, .jpg, .jpeg" />
                                <input type="hidden" name="avatar_remove" />
                                <?php if(isset($hero) && $hero->image): ?>
                                     <input type="hidden" name="existing_hero_image" value="<?php echo e($hero->image); ?>">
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
                    </div>
                </div>
            </div>

            <!-- Right Column: Headers, Status & Actions -->
            <div class="col-lg-6">
                <!-- Slide Content -->
                <div class="card shadow-sm mb-5">
                    <div class="card-header">
                        <h3 class="card-title">Slide Content</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-5 fv-row">
                            <label for="main_header" class="form-label required">Main Header</label>
                            <input type="text" class="form-control form-control-solid <?php $__errorArgs = ['main_header'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="main_header" name="main_header" value="<?php echo e(old('main_header', $hero->main_header ?? '')); ?>" placeholder="Enter main heading" required>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['main_header'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="fv-row">
                            <label for="sub_header" class="form-label">Sub Header</label>
                            <input type="text" class="form-control form-control-solid <?php $__errorArgs = ['sub_header'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="sub_header" name="sub_header" value="<?php echo e(old('sub_header', $hero->sub_header ?? '')); ?>" placeholder="Enter sub heading">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['sub_header'];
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

                <!-- Status Card -->
                <div class="card shadow-sm mb-5">
                    <div class="card-header">
                        <h3 class="card-title">Status</h3>
                    </div>
                    <div class="card-body">
                        <select class="form-select form-select-solid" name="status" id="status">
                            <option value="1" <?php echo e(old('status', $hero->status ?? 1) == 1 ? 'selected' : ''); ?>>Active</option>
                            <option value="0" <?php echo e(old('status', $hero->status ?? 1) == 0 ? 'selected' : ''); ?>>Inactive</option>
                        </select>
                    </div>
                </div>

                <?php if (isset($component)) { $__componentOriginald4d946f45bf2d42637b1cdc2fb2d463d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald4d946f45bf2d42637b1cdc2fb2d463d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.forms.publish-card','data' => ['update' => isset($hero)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('forms.publish-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['update' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(isset($hero))]); ?>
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






<?php echo $__env->make('layouts.backend_components.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\reliance_backend\Modules/Homepage\resources/views/hero/form.blade.php ENDPATH**/ ?>