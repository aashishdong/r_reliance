<?php $__env->startPush('css'); ?>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Books Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                            <li class="breadcrumb-item active">Books</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="<?php echo e(route('books.create')); ?>" class="btn btn-primary">
                        <i class="bx bx-plus"></i> Add New Book
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('books.index')); ?>" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Title, ISBN..." value="<?php echo e(request('search')); ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Class</label>
                    <select name="class" class="form-select">
                        <option value="">All Classes</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 1; $i <= 12; $i++): ?>
                            <option value="<?php echo e($i); ?>" <?php echo e(request('class') == $i ? 'selected' : ''); ?>>Grade <?php echo e($i); ?></option>
                        <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" class="form-control" placeholder="Subject" value="<?php echo e(request('subject')); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Author</label>
                    <select name="author_id" class="form-select">
                        <option value="">All Authors</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $authors ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $author): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($author->id); ?>" <?php echo e(request('author_id') == $author->id ? 'selected' : ''); ?>>
                                <?php echo e($author->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="<?php echo e(route('books.index')); ?>" class="btn btn-secondary">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Books Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="booksTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th width="80">Cover</th>
                            <th>Title</th>
                            <th>Class</th>
                            <th>Subject</th>
                            <th>Author</th>
                            <th>Price</th>
                            <th>ISBN</th>
                            <th width="150" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <?php
                                    $images = json_decode($book->cover_image, true);
                                    $coverImage = is_array($images) && !empty($images) ? $images[0] : null;
                                ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($coverImage): ?>
                                    <img src="<?php echo e(asset($coverImage)); ?>" 
                                         alt="<?php echo e($book->title); ?>" 
                                         class="img-thumbnail" 
                                         style="width: 50px; height: 70px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light d-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 70px;">
                                        <i class="bx bx-book fs-4 text-muted"></i>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo e(route('books.show', $book->id)); ?>" class="text-decoration-none">
                                    <?php echo e($book->title); ?>

                                </a>
                            </td>
                            <td>Grade <?php echo e($book->class); ?></td>
                            <td><?php echo e($book->subject); ?></td>
                            <td><?php echo e($book->author ?? 'N/A'); ?></td>
                            <td><?php echo e($book->price ? 'Rs. ' . number_format((float)$book->price, 2) : 'N/A'); ?></td>
                            <td><?php echo e($book->isbn ?? 'N/A'); ?></td>
                            <td class="text-end">
                                <?php if (isset($component)) { $__componentOriginaled157b2c94653f9b3cb2f627ea259d0f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaled157b2c94653f9b3cb2f627ea259d0f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.action-dropdown','data' => ['show' => route('books.show', $book->id),'edit' => route('books.edit', $book->id),'delete' => route('books.destroy', $book->id)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('action-dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['show' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('books.show', $book->id)),'edit' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('books.edit', $book->id)),'delete' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('books.destroy', $book->id))]); ?>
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
                            <td colspan="8" class="text-center py-4">
                                <i class="bx bx-book fs-1 text-muted"></i>
                                <p class="text-muted mb-0">No books found</p>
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
                        $('#booksTable').DataTable({
        order: [[1, 'asc']],
        pageLength: 25
    });

$(document).ready(function() {
    // Delete book




    $('.delete-btn').click(function() {
        const bookId = $(this).data('id');
        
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
                    url: `/books/${bookId}`,
                    type: 'DELETE',
                    data: {
                        _token: '<?php echo e(csrf_token()); ?>'
                    },
                    success: function(response) {
                        toastr.success('Book deleted successfully');
                        location.reload();
                    },
                    error: function(xhr) {
                        toastr.error('Error deleting book');
                    }
                });
            }
        });
    });

    // Show success message if exists

});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.backend_components.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Documents\GitHub\reliance_backend\Modules/Books\resources/views/index.blade.php ENDPATH**/ ?>