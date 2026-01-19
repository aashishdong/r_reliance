@props(['update' => false])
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
                    window.location.href="{{route('distributors.index')}}";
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
            <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> {{ $update ? 'Update' : 'Save' }}</button>
            <a href="{{ url()->previous() }}" class="btn btn-light"><i class="bx bx-x"></i> Cancel</a>
        </div>
    </div>
</div>
