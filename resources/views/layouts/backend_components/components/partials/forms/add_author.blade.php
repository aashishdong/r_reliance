@push('css')
    <style>

        .author-preview-container {
            width: 300px;    /* Set your desired width */
            height: 300px;   /* Set your desired height */
            overflow: hidden;
            position: relative;
            margin-bottom: 10px; /* Optional spacing between images */
        }

        .author-preview-container img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .remove-author-image {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 50px;       /* Adjust size as needed */
        color: rgba(255, 255, 255, 0.8);
        background-color: rgba(0, 0, 0, 0.4); /* Optional: a background for contrast */
        padding: 5px 10px;     /* Optional: extra space around the icon */
        border-radius: 5px;    /* Optional: rounded corners */
        cursor: pointer;
        opacity: 0;            /* Initially hidden */
        transition: opacity 0.3s ease;
        z-index: 10;
        }

        /* Show the X icon when hovering over the container */
        .author-preview-container:hover .remove-author-image {
        opacity: 1;
        }
    </style>
@endpush

<!-- Form for Create/Update Author -->
<form id="author-form" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" id="author-id" name="author_id">

    <div id="author-image-preview">

    </div>
    <div class="row mb-3">
        <div class="col-12 col-md-4">
            <label for="name" class="form-label">Name <span class="text-red">*</span>  </label>
            <input type="text" class="form-control" id="author_name" name="name" >
        </div>
        <div class="col-12 col-md-4">
            <label for="email" class="form-label">Email <span class="text-red">*</span> </label>
            <input type="email" class="form-control" id="author_email" name="email">
        </div>
        <div class="col-4 col-md-4">
            <label for="contact" class="form-label">  Mobile Number <span class="text-red">*</span> </label>
            <input type="text" class="form-control" id="author_contact" name="contact">
            <span class="text-red" id="author_num_ch"> </span>
        </div>
    </div>

    <div class="row mb-3">

        {{-- <div class="col-12 col-md-6">
            <label for="website" class="form-label">Website</label>
            <input type="url" class="form-control" id="author_website" name="website">
        </div> --}}
        <div class="col-6">
            <label for="photo" class="form-label">Photo</label>
            <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
            <input type="hidden" id="author-photo-preview" name="existing_author_photo">
        </div>

        <div class="col-6 col-md-6 ">
            <label for="linkedin_profile" class="form-label">Linkedin Profile Url</label>
            <input type="text" class="form-control" id="linkedin_profile" name="linkedin_profile">
        </div>
        <div class="col-12 col-md-12 my-3">
            <label for="bio" class="form-label">Bio</label>
            <textarea class="form-control" id="bio" name="bio"></textarea>
            {{-- <input type="text" class="form-control" id="bio" name="bio"> --}}
        </div>
    </div>



    <div class="row mb-3">
        <div class="col-12">
            <button type="submit" class="btn btn-primary" id="save-author-btn">Save</button>
        </div>
    </div>
</form>

@push('js')
<script>
    $(document).ready(function () {
        $(document).on('click', '.remove-author-image', function(){
            // Get the image URL from the data attribute
            var imageToRemove = $(this).data('image');
            // Remove the preview container from the DOM
            $(this).closest('.author-preview-container').remove();

            // Get the current image URL from the hidden input
            var currentImage = $('#author-photo-preview').val();

            // If the current image matches the one being removed, clear the input
            if (currentImage === imageToRemove) {
                $('#author-photo-preview').val('');
            }
        });

        $('#addAuthorModal #photo').on('change', function() {
            // Clear the hidden input value
            $('#author-photo-preview').val('');
            // Remove all preview images (assuming they're inside a container with ID "author-image-preview")
            $('#author-image-preview').empty();
        });

    });
</script>
@endpush
