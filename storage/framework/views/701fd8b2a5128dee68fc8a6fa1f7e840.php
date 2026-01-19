<?php $__env->startPush('css'); ?>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Authors Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                            <li class="breadcrumb-item active">Authors</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="<?php echo e(route('authors.create')); ?>" class="btn btn-primary">
                        <i class="bx bx-plus"></i> Add New Author
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Authors Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="authorsTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th width="80">Photo</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>LinkedIn</th>
                            <th width="150" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $authors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $author): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($author->photo): ?>
                                    <img src="<?php echo e(asset($author->photo)); ?>" 
                                         alt="<?php echo e($author->name); ?>" 
                                         class="rounded-circle" 
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 50px;">
                                        <span class="fw-bold"><?php echo e(substr($author->name, 0, 2)); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo e(route('authors.show', $author->id)); ?>" class="text-decoration-none">
                                    <?php echo e($author->name); ?>

                                </a>
                            </td>
                            <td><?php echo e($author->email); ?></td>
                            <td><?php echo e($author->contact ?? 'N/A'); ?></td>
                            <td>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($author->linkedin_profile): ?>
                                    <a href="<?php echo e($author->linkedin_profile); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="bx bxl-linkedin"></i>
                                    </a>
                                <?php else: ?>
                                    N/A
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php if (isset($component)) { $__componentOriginaled157b2c94653f9b3cb2f627ea259d0f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaled157b2c94653f9b3cb2f627ea259d0f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.action-dropdown','data' => ['show' => route('authors.show', $author->id),'edit' => route('authors.edit', $author->id),'delete' => route('authors.destroy', $author->id)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('action-dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['show' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('authors.show', $author->id)),'edit' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('authors.edit', $author->id)),'delete' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('authors.destroy', $author->id))]); ?>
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
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="bx bx-user fs-1 text-muted"></i>
                                <p class="text-muted mb-0">No authors found</p>
                            </td>
                        </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($authors->hasPages()): ?>
            <div class="mt-3">
                <?php echo e($authors->links()); ?>

            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>


<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#authorsTable').DataTable({
        order: [[1, 'asc']],
        pageLength: 25
    });

    // Delete author
    $('.delete-btn').click(function() {
        const authorId = $(this).data('id');
        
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
                $.ajax({
                    url: `/authors/${authorId}`,
                    type: 'DELETE',
                    data: {
                        _token: '<?php echo e(csrf_token()); ?>'
                    },
                    success: function(response) {
                        toastr.success('Author deleted successfully');
                        location.reload();
                    },
                    error: function(xhr) {
                        toastr.error('Error deleting author');
                    }
                });
            }
        });
    });

    // Show messages

});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.backend_components.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Documents\GitHub\reliance_backend\Modules/Authors\resources/views/index.blade.php ENDPATH**/ ?>