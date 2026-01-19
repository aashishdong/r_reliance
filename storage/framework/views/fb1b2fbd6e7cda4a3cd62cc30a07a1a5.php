<?php $__env->startPush('css'); ?>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Testimonials Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                            <li class="breadcrumb-item">Homepage</li>
                            <li class="breadcrumb-item active">Testimonials</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="<?php echo e(route('homepage.testimonials.create')); ?>" class="btn btn-primary"><i class="bx bx-plus"></i> Add Testimonial</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="testimonialsTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Organization</th>
                            <th>Rating</th>
                            <th>Status</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $testimonial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($testimonial->photo): ?>
                                    <img src="<?php echo e(asset($testimonial->photo)); ?>" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="bx bx-user"></i>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td><?php echo e($testimonial->name); ?></td>
                            <td><?php echo e($testimonial->role ?? 'N/A'); ?></td>
                            <td><?php echo e($testimonial->organization ?? 'N/A'); ?></td>
                            <td>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 1; $i <= 5; $i++): ?>
                                    <i class="bx bxs-star <?php echo e($i <= ($testimonial->rating ?? 0) ? 'text-warning' : 'text-muted'); ?>"></i>
                                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td><span class="badge bg-<?php echo e($testimonial->is_active ? 'success' : 'secondary'); ?>"><?php echo e($testimonial->is_active ? 'Active' : 'Inactive'); ?></span></td>

                                     <td class="text-end">
                                <?php if (isset($component)) { $__componentOriginaled157b2c94653f9b3cb2f627ea259d0f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaled157b2c94653f9b3cb2f627ea259d0f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.action-dropdown','data' => ['edit' => route('homepage.testimonials.edit', $testimonial->id),'delete' => route('homepage.testimonials.destroy', $testimonial->id)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('action-dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['edit' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('homepage.testimonials.edit', $testimonial->id)),'delete' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('homepage.testimonials.destroy', $testimonial->id))]); ?>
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



                            <!-- <td>
                                <div class="btn-group">
                                    <a href="<?php echo e(route('homepage.testimonials.edit', $testimonial->id)); ?>" class="btn btn-sm btn-warning">
                                        <i class="ki-duotone ki-pencil fs-6">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="<?php echo e($testimonial->id); ?>">
                                        <i class="ki-duotone ki-trash fs-6">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                            <span class="path4"></span>
                                            <span class="path5"></span>
                                        </i>
                                    </button>
                                </div>
                            </td> -->
                        </tr>
                   
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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


        $('#testimonialsTable').DataTable({
            order: [
                [1, 'asc']
            ],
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
            $.post(`/homepage/testimonials/${id}`, {_token: '<?php echo e(csrf_token()); ?>', _method: 'DELETE'}, function() {
                location.reload();
            });
        }
    });
});
});

</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.backend_components.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Documents\GitHub\reliance_backend\Modules/Homepage\resources/views/testimonials/index.blade.php ENDPATH**/ ?>