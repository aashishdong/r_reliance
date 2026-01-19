<?php $__env->startPush('css'); ?>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Social Media Links</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                            <li class="breadcrumb-item">Settings</li>
                            <li class="breadcrumb-item active">Social Media</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="<?php echo e(route('settings.social-media.create')); ?>" class="btn btn-primary"><i class="bx bx-plus"></i> Add Social Link</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="socialMediaTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Platform</th>
                            <th>URL</th>
                            <th>Icon</th>
                            <th>Display Order</th>
                            <th>Status</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $socialMedia; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $social): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($social->platform); ?></td>
                            <td><a href="<?php echo e($social->url); ?>" target="_blank"><i class="bx bx-link-external"></i> <?php echo e(str($social->url)->limit(40)); ?></a></td>
                            <td><i class="bx <?php echo e($social->icon ?? 'bx-link'); ?> fs-4"></i></td>
                            <td><?php echo e($social->display_order ?? 0); ?></td>
                            <td><span class="badge bg-<?php echo e($social->is_active ? 'success' : 'secondary'); ?>"><?php echo e($social->is_active ? 'Active' : 'Inactive'); ?></span></td>
                            <td>
                                <div class="btn-group">
                                    <a href="<?php echo e(route('settings.social-media.edit', $social->id)); ?>" class="btn btn-sm btn-warning"><i class="bx bx-edit"></i></a>
                                    <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="<?php echo e($social->id); ?>"><i class="ki-duotone ki-trash fs-6">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                                <span class="path4"></span>
                                                <span class="path5"></span>
                                            </i></button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="bx bx-share-alt fs-1 text-muted"></i>
                                <p class="text-muted mb-0">No social media links found</p>
                            </td>
                        </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
               <!-- Pagination -->
      
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>

<script>

        $('#socialMediaTable').DataTable({
        order: [[1, 'asc']],
        pageLength: 25
    });
$('.delete-btn').click(function() {
    const id = $(this).data('id');
    Swal.fire({
        title: 'Are you sure?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post(`/settings/social-media/${id}`, {_token: '<?php echo e(csrf_token()); ?>', _method: 'DELETE'}, function() {
                location.reload();
            });
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.backend_components.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Documents\GitHub\reliance_backend\Modules/Settings\resources/views/social-media/index.blade.php ENDPATH**/ ?>