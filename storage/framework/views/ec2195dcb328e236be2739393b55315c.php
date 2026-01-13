<?php $__env->startSection('content'); ?>
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Distributor Details</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo e(route('distributors.index')); ?>">Distributors</a></li>
                            <li class="breadcrumb-item active"><?php echo e($distributor->name); ?></li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="<?php echo e(route('distributors.edit', $distributor->id)); ?>" class="btn btn-warning"><i class="bx bx-edit"></i> Edit</a>
                    <button type="button" class="btn btn-danger" id="deleteBtn"><i class="bx bx-trash"></i> Delete</button>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h3 class="mb-4"><?php echo e($distributor->name); ?></h3>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Contact Number</label>
                    <p class="mb-0"><i class="bx bx-phone"></i> <?php echo e($distributor->contact_number); ?></p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Email Address</label>
                    <p class="mb-0"><i class="bx bx-envelope"></i> <?php echo e($distributor->email_address); ?></p>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($distributor->website): ?>
                <div class="col-md-12 mb-3">
                    <label class="text-muted small">Website</label>
                    <p class="mb-0"><a href="<?php echo e($distributor->website); ?>" target="_blank"><i class="bx bx-link-external"></i> <?php echo e($distributor->website); ?></a></p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div class="col-md-4 mb-3">
                    <label class="text-muted small">Province</label>
                    <p class="mb-0"><?php echo e($distributor->province->province_name ?? 'N/A'); ?></p>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="text-muted small">District</label>
                    <p class="mb-0"><?php echo e($distributor->district->district_name ?? 'N/A'); ?></p>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="text-muted small">City</label>
                    <p class="mb-0"><?php echo e($distributor->city ?? 'N/A'); ?></p>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($distributor->google_maps_address): ?>
                <div class="col-md-12 mb-3">
                    <label class="text-muted small">Google Maps Address</label>
                    <p class="mb-0"><?php echo e($distributor->google_maps_address); ?></p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($distributor->remarks): ?>
                <div class="col-md-12 mb-3">
                    <label class="text-muted small">Remarks</label>
                    <p class="mb-0"><?php echo e($distributor->remarks); ?></p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <hr>
            <small class="text-muted">Created: <?php echo e($distributor->created_at->format('M d, Y h:i A')); ?></small>
        </div>
    </div>
</div>

<form id="deleteForm" action="<?php echo e(route('distributors.destroy', $distributor->id)); ?>" method="POST" class="d-none">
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
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $('#deleteForm').submit();
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.backend_components.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\reliance_backend\Modules/Distributors\resources/views/show.blade.php ENDPATH**/ ?>