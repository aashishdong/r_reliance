@php
    $auth = auth()->check() ? auth()->user()->id : 'Guest';
    // dd($auth);
@endphp
<!-- Form for Create/Update Author -->
<form id="post-form" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" id="post_id" name="post_id" >
    <input type="hidden"  name="author_id" value="{{$auth}}" >


   
    <div class="row ">
        <div class="col-12 col-md-12 mb-3">
            <label for="name" class="form-label">Blog Title <span class="text-red">*</span>  </label>
            <input type="text" class="form-control" id="blog_name" name="blog_name" value="" >
        </div>
        <div class="col-12 col-md-12 mb-3">
            <label for="name" class="form-label">Auther Name <span class="text-red">*</span>  </label>
            <input type="text" class="form-control" id="p_writer_name" name="writer_name" value="" >
        </div>
        <div class="col-12 col-md-12 mb-3">
            <label for="bio" class="form-label">Description <span class="text-red">*</span> </label>
            <textarea class="form-control" id="p_description" col="10"  rows="10" name="description"></textarea>
        </div>
       
 



    <div class="col-md-6 mb-3">
        <label for="image" class="form-label">Photo</label>
        <input type="file" class="form-control" id="image" name="image" accept="image/*">
        <input type="hidden" id="post-photo-preview" name="existing_post_photo">
    </div>

    <div class="col-md-6 mb-3">
        <div id="post-image-preview">

        </div>
    </div>
</div>
    <div class="row mb-3">
        <div class="col-12">
            <button type="submit" class="btn btn-primary" id="save-post-btn">Save</button>
        </div>
    </div>
</form>

@push('js')
@endpush
