<?php $__env->startPush('css'); ?>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Impact Statistics</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                            <li class="breadcrumb-item">Homepage</li>
                            <li class="breadcrumb-item active">Impact Stats</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="<?php echo e(route('homepage.impact-stats.create')); ?>" class="btn btn-primary"><i class="bx bx-plus"></i> Add Impact Stat</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="impactStatsTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Icon</th>
                            <th>Title</th>
                            <th>Value</th>
                            <th>Unit</th>
                            <th>Display Order</th>
                            <th>Status</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $impactStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><i class="bx <?php echo e($stat->icon ?? 'bx-stats'); ?> fs-3 text-primary"></i></td>
                            <td><?php echo e($stat->title); ?></td>
                            <td><strong><?php echo e($stat->value); ?></strong></td>
                            <td><?php echo e($stat->unit ?? 'N/A'); ?></td>
                            <td><?php echo e($stat->display_order ?? 0); ?></td>
                            <td><span class="badge bg-<?php echo e($stat->is_active ? 'success' : 'secondary'); ?>"><?php echo e($stat->is_active ? 'Active' : 'Inactive'); ?></span></td>
                                 <td class="text-end">
                                <?php if (isset($component)) { $__componentOriginaled157b2c94653f9b3cb2f627ea259d0f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaled157b2c94653f9b3cb2f627ea259d0f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.action-dropdown','data' => ['edit' => route('homepage.impact-stats.edit', $stat->id),'delete' => route('homepage.impact-stats.destroy', $stat->id)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('action-dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['edit' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('homepage.impact-stats.edit', $stat->id)),'delete' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('homepage.impact-stats.destroy', $stat->id))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaled157b2c94653f9b3cb2f627ea259d0f)): ?>
<?php $attributes = $__attributesOriginaled157b2c94653f9b3cb2f627ea259d0f; ?>
<?php unset($__attributesOriginaled157b2c94653f9b3cb2f627ea259d0f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaled157b2c94653f9b3cb2f627ea259d0f)): ?>
<?php $component = $__componentOriginaled157b2c94653f9b3cb2f627ea259d0f; ?>
<?php unset($__componentOriginaled157b2c94653f9b3cb2f627ea259d0f); ?>
<?php endif; ?>
                            </td>

                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <!-- <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bx bx-bar-chart fs-1 text-muted"></i>
                                <p class="text-muted mb-0">No impact statistics found</p>
                            </td>
                        </tr> -->
                       
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>

<script>
$(document).ready(function() {


    
        $('#impactStatsTable').DataTable({
            order: [
                [1, 'asc']
            ],
            pageLength: 25
        });



    // $('#impactStatsTable').DataTable();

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
                $.post(`/homepage/impact-stats/${id}`, {_token: '<?php echo e(csrf_token()); ?>', _method: 'DELETE'}, function() {
                    location.reload();
                });
            }
        });
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.backend_components.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Documents\GitHub\reliance_backend\Modules/Homepage\resources/views/impact-stats/index.blade.php ENDPATH**/ ?>