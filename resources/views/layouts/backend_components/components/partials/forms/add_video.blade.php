<!-- Form for Create/Update Video -->
<form id="video-form" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" id="video-id" name="video_id">

    <div class="row mb-3">
        <div class="col-12">
            <label for="title" class="form-label">Title <span class="text-danger">*</span> </label>
            <input type="text" class="form-control" id="vtitle" name="title">
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="vdescription" name="description" rows="4"></textarea>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12">
            <label for="video_url" class="form-label">Video URL</label>
            <input type="url" class="form-control" id="video_url" name="video_url">
        </div>
    </div>


    <div class="row mb-3">
        <div class="col-12">
            <button type="submit" class="btn btn-primary" id="save-video-btn">Save</button>
        </div>
    </div>
</form>

@push('js')
@endpush
