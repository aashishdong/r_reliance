<?php $__env->startSection('content'); ?>
<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Book Details</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo e(route('books.index')); ?>">Books</a></li>
                            <li class="breadcrumb-item active"><?php echo e($book->title); ?></li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="<?php echo e(route('books.edit', $book->id)); ?>" class="btn btn-warning">
                        <i class="bx bx-edit"></i> Edit
                    </a>
                    <button type="button" class="btn btn-danger" id="deleteBtn">
                        <i class="bx bx-trash"></i> Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Book Cover and Basic Info -->
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-body text-center">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($book->cover_image): ?>
                        <img src="<?php echo e(asset(json_decode($book->cover_image)[0] ?? '')); ?>" 
                             alt="<?php echo e($book->title); ?>" 
                             class="img-fluid rounded shadow-sm mb-3"
                             style="max-height: 400px;">
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center rounded mb-3" 
                             style="height: 400px;">
                            <i class="bx bx-book" style="font-size: 100px; color: #ddd;"></i>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <h3 class="mb-2"><?php echo e($book->title); ?></h3>
                    <p class="text-muted mb-3">Grade <?php echo e($book->class); ?> - <?php echo e($book->subject); ?></p>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($book->price): ?>
                        <h4 class="text-primary mb-3">Rs. <?php echo e(number_format($book->price, 2)); ?></h4>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($book->isbn): ?>
                        <p class="mb-0"><small class="text-muted">ISBN: <?php echo e($book->isbn); ?></small></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Book Details -->
        <div class="col-lg-8">
            <!-- Description -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($book->description): ?>
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Description</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0"><?php echo e($book->description); ?></p>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <!-- Book Information -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Book Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Class/Grade</label>
                            <p class="mb-0 fw-semibold">Grade <?php echo e($book->class); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Subject</label>
                            <p class="mb-0 fw-semibold"><?php echo e($book->subject ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Author</label>
                            <p class="mb-0 fw-semibold"><?php echo e($book->author->name ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Language</label>
                            <p class="mb-0 fw-semibold"><?php echo e($book->language ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Publication Year</label>
                            <p class="mb-0 fw-semibold"><?php echo e($book->publication_year ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Total Pages</label>
                            <p class="mb-0 fw-semibold"><?php echo e($book->total_pages ?? 'N/A'); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Curriculum & Features -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($book->curriculum_alignment || $book->key_features): ?>
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Curriculum & Features</h5>
                </div>
                <div class="card-body">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($book->curriculum_alignment): ?>
                    <div class="mb-3">
                        <label class="text-muted small">Curriculum Alignment</label>
                        <p class="mb-0"><?php echo e($book->curriculum_alignment); ?></p>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($book->key_features): ?>
                    <div>
                        <label class="text-muted small">Key Features</label>
                        <p class="mb-0"><?php echo e($book->key_features); ?></p>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <!-- Rating & PDF -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Additional Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Rating</label>
                            <div class="d-flex align-items-center">
                                <span class="fw-bold me-2"><?php echo e($book->rating ?? 'N/A'); ?></span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($book->rating): ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 1; $i <= 5; $i++): ?>
                                        <i class="bx <?php echo e($i <= $book->rating ? 'bxs-star' : 'bx-star'); ?> text-warning"></i>
                                    <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">PDF File</label>
                            <div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($book->pdf_file): ?>
                                    <a href="<?php echo e($book->pdf_file); ?>" target="_blank" class="btn btn-sm btn-light-primary">
                                        <i class="bx bxs-file-pdf"></i> Download PDF
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">Not available</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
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
                        <p class="mb-0"><?php echo e($book->meta_title ?? 'N/A'); ?></p>
                    </div>
                     <div class="mb-3">
                        <label class="text-muted small">Meta Description</label>
                         <p class="mb-0"><?php echo e($book->meta_description ?? 'N/A'); ?></p>
                    </div>
                     <div>
                        <label class="text-muted small">Meta Keywords</label>
                        <p class="mb-0">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($book->meta_keywords): ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = explode(',', $book->meta_keywords); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyword): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="badge badge-light-primary"><?php echo e(trim($keyword)); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php else: ?>
                                N/A
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Metadata -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Metadata</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="text-muted small">Created At</label>
                            <p class="mb-0"><?php echo e($book->created_at->format('M d, Y h:i A')); ?></p>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="text-muted small">Last Updated</label>
                            <p class="mb-0"><?php echo e($book->updated_at->format('M d, Y h:i A')); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Form -->
<form id="deleteForm" action="<?php echo e(route('books.destroy', $book->id)); ?>" method="POST" class="d-none">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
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
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.backend_components.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\reliance_backend\Modules/Books\resources/views/show.blade.php ENDPATH**/ ?>