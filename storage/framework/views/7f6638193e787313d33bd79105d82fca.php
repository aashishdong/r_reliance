<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['update' => false]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['update' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    $(document).ready(function(){
        $("#kt_distributors_form").on("submit",function(distributor){
            distributor.preventDefault();
            var name=$("#name").val();
            var contact_number=$("#contact_number").val();
            var district_id=$("district_id").val();
            var muncipality_id=$("#muncipality_id").val();
            var city=$("#city").val();
            // var email_address=$("#email_address").val();
            // var name=$("#name").val();
            if(!name||!contact_number||!muncipality_id||!city){
                alert("Fill the compulsory('*') field");
                return;
            }
            let form=$(this);
            let url=form.attr("action");
            $.ajax({
                type:"POST",
                url:url,
                data:form.serialize(),
                success:function(data){
                    alert("Successfully saved");
                    window.location.href="<?php echo e(route('distributors.index')); ?>";
                },
                error:function(xhr){
                    console.log(xhr.responseText);
                    alert("something is wrong in the form please check and try again!!");
                }
            });
        });
    });
</script>
<div class="card mb-3">
    <div class="card-header">
        <h5 class="card-title mb-0">Actions</h5>
    </div>
    <div class="card-body">
        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> <?php echo e($update ? 'Update' : 'Save'); ?></button>
            <a href="<?php echo e(url()->previous()); ?>" class="btn btn-light"><i class="bx bx-x"></i> Cancel</a>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\user\Documents\GitHub\reliance_backend\resources\views/components/forms/publish-card.blade.php ENDPATH**/ ?>