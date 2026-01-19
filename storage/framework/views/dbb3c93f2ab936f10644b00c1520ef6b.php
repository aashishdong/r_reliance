<?php $__env->startSection('content'); ?>
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <h4 class="mb-0"><?php echo e(isset($socialMedia) ? 'Edit Social Media Link' : 'Add New Social Media Link'); ?></h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('settings.social-media.index')); ?>">Social Media</a></li>
                    <li class="breadcrumb-item active"><?php echo e(isset($socialMedia) ? 'Edit' : 'Create'); ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <form action="<?php echo e(isset($socialMedia) ? route('settings.social-media.update', $socialMedia->id) : route('settings.social-media.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($socialMedia)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="platform" class="form-label">Platform <span class="text-danger">*</span></label>
                            <select class="form-select <?php $__errorArgs = ['platform'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="platform" name="platform" required>
                                <option value="">Select Platform</option>
                                <option value="Facebook" <?php echo e(old('platform', $socialMedia->platform ?? '') == 'Facebook' ? 'selected' : ''); ?>>Facebook</option>
                                <option value="Twitter" <?php echo e(old('platform', $socialMedia->platform ?? '') == 'Twitter' ? 'selected' : ''); ?>>Twitter</option>
                                <option value="Instagram" <?php echo e(old('platform', $socialMedia->platform ?? '') == 'Instagram' ? 'selected' : ''); ?>>Instagram</option>
                                <option value="LinkedIn" <?php echo e(old('platform', $socialMedia->platform ?? '') == 'LinkedIn' ? 'selected' : ''); ?>>LinkedIn</option>
                                <option value="YouTube" <?php echo e(old('platform', $socialMedia->platform ?? '') == 'YouTube' ? 'selected' : ''); ?>>YouTube</option>
                                <option value="TikTok" <?php echo e(old('platform', $socialMedia->platform ?? '') == 'TikTok' ? 'selected' : ''); ?>>TikTok</option>
                                <option value="Other" <?php echo e(old('platform', $socialMedia->platform ?? '') == 'Other' ? 'selected' : ''); ?>>Other</option>
                            </select>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['platform'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="url" class="form-label">URL <span class="text-danger">*</span></label>
                            <input type="url" class="form-control <?php $__errorArgs = ['url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="url" name="url" value="<?php echo e(old('url', $socialMedia->url ?? '')); ?>" required placeholder="https://facebook.com/yourpage">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="icon" class="form-label">Boxicon Class</label>
                            <input type="text" class="form-control <?php $__errorArgs = ['icon'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="icon" name="icon" value="<?php echo e(old('icon', $socialMedia->icon ?? '')); ?>" placeholder="bxl-facebook">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['icon'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <small class="text-muted">Visit <a href="https://boxicons.com" target="_blank">boxicons.com</a> for icon names</small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> <?php echo e(isset($socialMedia) ? 'Update' : 'Create'); ?> Social Link</button>
                            <a href="<?php echo e(route('settings.social-media.index')); ?>" class="btn btn-secondary"><i class="bx bx-x"></i> Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
<script>
    $(document).ready(function() {
        $('#platform').change(function() {
            var platform = $(this).val();
            var iconClass = '';
            switch (platform) {
                case 'Facebook':
                    iconClass = 'bxl-facebook';
                    break;
                case 'Twitter':
                    iconClass = 'bxl-twitter';
                    break;
                case 'Instagram':
                    iconClass = 'bxl-instagram';
                    break;
                case 'LinkedIn':
                    iconClass = 'bxl-linkedin';
                    break;
                    // Additional JavaScript if needed

                case 'YouTube':
                    iconClass = 'bxl-youtube';
                    break;
                case 'TikTok':
                    iconClass = 'bxl-tiktok';
                    break;
                case 'Other':
                    iconClass = '';
                    break;
                default:
                    iconClass = '';
            }
            $('#icon').val(iconClass);
            // No special action needed for "Other" platform in this context
        })
    });
</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.backend_components.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Documents\GitHub\reliance_backend\Modules/Settings\resources/views/social-media/form.blade.php ENDPATH**/ ?>