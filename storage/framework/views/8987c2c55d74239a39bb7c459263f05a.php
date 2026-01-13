<?php $__env->startSection('content'); ?>
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Blog Details</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo e(route('blogs.index')); ?>">Blogs</a></li>
                            <li class="breadcrumb-item active"><?php echo e($blog->blog_name); ?></li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="<?php echo e(route('blogs.edit', $blog->id)); ?>" class="btn btn-warning"><i class="bx bx-edit"></i> Edit</a>
                    <button type="button" class="btn btn-danger" id="deleteBtn"><i class="bx bx-trash"></i> Delete</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($blog->image): ?>
            <div class="card mb-3">
                <img src="<?php echo e(asset($blog->image)); ?>" class="card-img-top" alt="<?php echo e($blog->blog_name); ?>">
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div class="card mb-3">
                <div class="card-body">
                    <h2 class="mb-3"><?php echo e($blog->blog_name); ?></h2>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($blog->writer_name): ?>
                        <p class="text-muted mb-3"><i class="bx bx-user"></i> By <?php echo e($blog->writer_name); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <p><?php echo e($blog->description); ?></p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header"><h5 class="card-title mb-0">Details</h5></div>
                <div class="card-body">
                    <div class="mb-2">
                        <label class="text-muted small">Status</label>
                        <p><span class="badge bg-<?php echo e($blog->status ? 'success' : 'secondary'); ?>"><?php echo e($blog->status ? 'Active' : 'Inactive'); ?></span></p>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($blog->tags): ?>
                    <div class="mb-2">
                        <label class="text-muted small">Tags</label>
                        <p><?php echo e($blog->tags); ?></p>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($blog->file): ?>
                    <div class="mb-2">
                        <label class="text-muted small">Attachment</label>
                        <p><a href="<?php echo e(asset($blog->file)); ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bx bx-download"></i> Download</a></p>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="mb-2">
                        <label class="text-muted small">Created</label>
                        <p><?php echo e($blog->created_at->format('M d, Y h:i A')); ?></p>
                    </div>
                    <div>
                        <label class="text-muted small">Updated</label>
                        <p><?php echo e($blog->updated_at->format('M d, Y h:i A')); ?></p>
                    </div>
                </div>
            </div>

            <!-- SEO Metadata -->
            <div class="card mb-3">
                <div class="card-header">
                     <h5 class="card-title mb-0">SEO & Metadata</h5>
                </div>
                 <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Meta Title</label>
                        <p class="mb-0"><?php echo e($blog->meta_title ?? 'N/A'); ?></p>
                    </div>
                     <div class="mb-3">
                        <label class="text-muted small">Meta Description</label>
                         <p class="mb-0"><?php echo e($blog->meta_description ?? 'N/A'); ?></p>
                    </div>
                     <div>
                        <label class="text-muted small">Meta Keywords</label>
                        <p class="mb-0">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($blog->meta_keywords): ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = explode(',', $blog->meta_keywords); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyword): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="badge badge-light-primary"><?php echo e(trim($keyword)); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php else: ?>
                                N/A
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="deleteForm" action="<?php echo e(route('blogs.destroy', $blog->id)); ?>" method="POST" class="d-none">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$('#deleteBtn').click(function() {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $('#deleteForm').submit();
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.backend_components.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\reliance_backend\Modules/Blogs\resources/views/show.blade.php ENDPATH**/ ?>