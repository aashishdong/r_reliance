<?php $__env->startPush('css'); ?>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Blogs Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                            <li class="breadcrumb-item active">Blogs</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="<?php echo e(route('blogs.create')); ?>" class="btn btn-primary">
                        <i class="bx bx-plus"></i> Add New Blog
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('blogs.index')); ?>" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Blog name..." value="<?php echo e(request('search')); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="1" <?php echo e(request('status') == '1' ? 'selected' : ''); ?>>Active</option>
                        <option value="0" <?php echo e(request('status') == '0' ? 'selected' : ''); ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Writer</label>
                    <input type="text" name="writer" class="form-control" placeholder="Writer name" value="<?php echo e(request('writer')); ?>">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="<?php echo e(route('blogs.index')); ?>" class="btn btn-secondary">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Blogs Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="blogsTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th width="80">Image</th>
                            <th>Blog Name</th>
                            <th>Writer</th>
                            <th>Status</th>
                            <th>Tags</th>
                            <th>Created</th>
                            <th width="150" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($blog->image): ?>
                                <img src="<?php echo e(asset($blog->image)); ?>"
                                    alt="<?php echo e($blog->blog_name); ?>"
                                    class="img-thumbnail"
                                    style="width: 50px; height: 50px; object-fit: cover;">
                                <?php else: ?>
                                <div class="bg-light d-flex align-items-center justify-content-center"
                                    style="width: 50px; height: 50px;">
                                    <i class="bx bx-news fs-4 text-muted"></i>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo e(route('blogs.show', $blog->id)); ?>" class="text-decoration-none">
                                    <?php echo e($blog->blog_name); ?>

                                </a>
                            </td>
                            <td><?php echo e($blog->writer_name ?? 'N/A'); ?></td>
                            <td>
                                <span class="badge bg-<?php echo e($blog->status ? 'success' : 'secondary'); ?>">
                                    <?php echo e($blog->status ? 'Active' : 'Inactive'); ?>

                                </span>
                            </td>
                            <td><?php echo e($blog->tags ?? 'N/A'); ?></td>
                            <td><?php echo e($blog->created_at->format('M d, Y')); ?></td>
                            <td class="text-end">
                                <?php if (isset($component)) { $__componentOriginaled157b2c94653f9b3cb2f627ea259d0f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaled157b2c94653f9b3cb2f627ea259d0f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.action-dropdown','data' => ['show' => route('blogs.show', $blog->id),'edit' => route('blogs.edit', $blog->id),'delete' => route('blogs.destroy', $blog->id)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('action-dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['show' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('blogs.show', $blog->id)),'edit' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('blogs.edit', $blog->id)),'delete' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('blogs.destroy', $blog->id))]); ?>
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

                        
                    </tbody>
                </table>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($blogs->hasPages()): ?>
            <div class="mt-3">
                <?php echo e($blogs->links()); ?>

            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>

<script>
    $(document).ready(function() {


        $('#blogsTable').DataTable({
            order: [
                [1, 'asc']
            ],
            pageLength: 25
        });



        $('.delete-btn').click(function() {
            const blogId = $(this).data('id');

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
                        url: `/blogs/${blogId}`,
                        type: 'DELETE',
                        data: {
                            _token: '<?php echo e(csrf_token()); ?>'
                        },
                        success: function(response) {
                            toastr.success('Blog deleted successfully');
                            location.reload();
                        },
                        error: function(xhr) {
                            toastr.error('Error deleting blog');
                        }
                    });
                }
            });
        });


    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.backend_components.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Documents\GitHub\reliance_backend\Modules/Blogs\resources/views/index.blade.php ENDPATH**/ ?>