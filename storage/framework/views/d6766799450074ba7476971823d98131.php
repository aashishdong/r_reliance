<div class="dropdown">
    <button class="btn btn-sm btn-light border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        &#8942;
    </button>

    <ul class="dropdown-menu dropdown-menu-end">
        <li><a class="dropdown-item" href="<?php echo e($show ?? '#!'); ?>"> View</a></li>
        <li><a class="dropdown-item" href="<?php echo e($edit); ?>">Edit</a></li>
        <li>
            <form action="<?php echo e($delete); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this item?');">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="dropdown-item text-danger">Delete</button>
            </form>
        </li>
    </ul>
</div>


<?php /**PATH C:\Users\user\Documents\GitHub\reliance_backend\resources\views/components/action-dropdown.blade.php ENDPATH**/ ?>