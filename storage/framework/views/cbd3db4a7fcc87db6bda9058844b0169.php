<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <h3>Add New Blog</h3>
                    </div>
                </div>
                <div class="card-body py-4">
                    <form id="kt_blogs_form" action="<?php echo e(route('blogs.store')); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        
                        <?php echo $__env->make('blogs::form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <div class="d-flex justify-content-end">
                            <a href="<?php echo e(route('blogs.index')); ?>" class="btn btn-light me-3">Cancel</a>
                            <button type="submit" id="kt_blogs_submit" class="btn btn-primary">
                                <span class="indicator-label">Save Blog</span>
                                <span class="indicator-progress">
                                    Please wait... <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.backend_components.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\reliance_backend\Modules/Blogs\resources/views/create.blade.php ENDPATH**/ ?>