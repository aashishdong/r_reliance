<?php $__env->startSection('title', 'Edit Author'); ?>

<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <h3>Edit Author: <?php echo e($author->name); ?></h3>
                    </div>
                </div>
                <div class="card-body py-4">
                    <form id="kt_authors_form" action="<?php echo e(route('authors.update', $author->id)); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        
                        <?php echo $__env->make('authors::form', ['author' => $author], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php echo $__env->make('authors::validation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.backend_components.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Documents\GitHub\reliance_backend\Modules/Authors\resources/views/edit.blade.php ENDPATH**/ ?>