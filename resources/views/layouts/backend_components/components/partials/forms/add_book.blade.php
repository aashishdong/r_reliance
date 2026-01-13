@push('css')
<style>
.preview-container {
    width: 300px;    /* Set your desired width */
    height: 300px;   /* Set your desired height */
    overflow: hidden;
    position: relative;
    margin-bottom: 10px; /* Optional spacing between images */
  }

  .preview-container img {
    width: 100%;
    height: 100%;
    object-fit: contain;
  }

  /* Style for the centered huge close icon */
    .close-btn {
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
    .preview-container:hover .close-btn {
    opacity: 1;
    }
</style>
@endpush
<!-- Form for Create/Update Book -->
<form id="book-form" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" id="book-id" name="book_id">

    <div id="image-preview" class="row">
    </div>

    <div class="row mb-3">
        <div class="col-12 col-md-4">
            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="title" name="title" >
        </div>
        <div class="col-12 col-md-4">
            <label for="author" class="form-label">Author <span class="text-red">*</span></label>
            <select class="form-control" id="author" name="author_id" >
                <option value="">Select Author</option>
            </select>
        </div>
        <div class="col-12 col-md-4">
            <label for="cover_image" class="form-label">Cover Images</label>
            <input type="file" class="form-control" id="cover_image" name="cover_image[]" accept="image/*" multiple>
            <input type="hidden" id="existing-images" name="existing_images">
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-6 col-md-3">
            <label for="publication_year" class="form-label">Publication Year <span class="text-red">*</span></label>
            <input type="number" class="form-control" id="publication_year" name="publication_year" >
        </div>
        <div class="col-6 col-md-3">
            <label for="class" class="form-label">Class</label>
            <input type="number" class="form-control" id="class" name="class">
        </div>
        <div class="col-6 col-md-3">
            <label for="subject" class="form-label">Subject</label>
            <input type="text" class="form-control" id="subject" name="subject">
        </div>
        <div class="col-6 col-md-3">
            <label for="price" class="form-label">Price <span class="text-danger">*</span></label>
            <input type="number" step="0.01" class="form-control" id="price" name="price" >
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-6 col-md-3">
            <label for="isbn" class="form-label">ISBN <span class="text-danger">*</span>  </label>
            <input type="text" class="form-control" id="isbn" name="isbn" >
        </div>
        <div class="col-6 col-md-3">
            <label for="total_pages" class="form-label">Total Pages</label>
            <input type="number" class="form-control" id="total_pages" name="total_pages">
        </div>
        <div class="col-6 col-md-3">
            <label for="language" class="form-label">Language</label>
            <input type="text" class="form-control" id="language" name="language">
        </div>
        <div class="col-6 col-md-3">
            <label for="curriculum_alignment" class="form-label">Curriculum Alignment</label>
            <input type="text" class="form-control" id="curriculum_alignment" name="curriculum_alignment">
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-6">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description"></textarea>
        </div>
        <div class="col-6">
            <label for="key_features" class="form-label">Key Features</label>
            <textarea class="form-control" id="key_features" name="key_features"></textarea>
        </div>
    </div>



    <div class="row mb-3">
        <div class="col-12">
            <button type="submit" class="btn btn-primary" id="book-save-btn">Save</button>
        </div>
    </div>
</form>

@push('js')
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: '{{ route('authors.get') }}',
                method: 'GET',
                success: function(response) {
                    var authorSelect = $('#author');
                    authorSelect.empty(); // Clear existing options
                    authorSelect.append(
                    '<option value="">Select Author</option>'); // Add default option
                    response.forEach(function(author) {
                        authorSelect.append(
                            '<option value="' + author.id + '">' + author.name + '</option>'
                        );
                    });
                },
                error: function(xhr) {
                    toastr.error('Failed to load authors.');
                }
            });

            $(document).on('click', '.remove-image', function(){
                // Get the image URL from the data attribute
                var imageToRemove = $(this).data('image');
                $(this).closest('.preview-container').remove();

                var currentImages = $('#existing-images').val();
                var imagesArray = [];
                try {
                    imagesArray = JSON.parse(currentImages);
                } catch(e) {
                    console.error("Error parsing existing images:", e);
                }

                // Filter out the removed image
                var updatedImages = imagesArray.filter(function(url) {
                    return url !== imageToRemove;
                });

                // Update the hidden input with the new JSON string
                $('#existing-images').val(JSON.stringify(updatedImages));
                });

        });

        $('#cover_image').on('change', function() {
            // Clear the hidden input value
            $('#existing-images').val('');

            // Remove all preview images (assuming they're inside a container with ID "image-preview")
            $('#image-preview').empty();
        });
    </script>
@endpush
