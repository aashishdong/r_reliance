
<div class="modal fade" id="generalSettingsModal" tabindex="-1" aria-labelledby="generalSettingsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="generalSettingsModalLabel">General Settings</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="{{ route('general.setting') }}" enctype="multipart/form-data">
                @csrf
            <div class="modal-body">
                <!-- Add your general settings content here -->
                <div class="row mb-3">
                    <div class="col-12 col-md-6 mt-3 d-none">
                        <label for="title" class="form-label">Title <span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="g_title" name="title" value="{{ $arrangeddata['title'] ?? '' }}">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="email" class="form-label">Email <span class="text-danger"></span></label>
                        <input type="email" class="form-control" id="g_email" name="email" placeholder="info@test.com" value="{{ $arrangeddata['email'] ?? 'info@reliancepublicationhouse.com' }}">
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="text" class="form-label">Address <span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="g_address" name="address" placeholder="Kathmandu, Nepal" value="{{ $arrangeddata['address'] ?? 'address' }}">
                    </div>

                    
                    <div class="col-12 col-md-6 mt-3">
                        <label for="opening" class="form-label">Opening Hour<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="g_opening_hrs" name="opening_hrs" placeholder="9 aM - 6 pM" value="{{ $arrangeddata['opening_hrs'] ?? '9 aM - 6 pM' }}">
                    </div>
                    <div class="col-12 col-md-6 mt-3">
                        <label for="days" class="form-label">Days<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="g_opening_days" name="opening_days"  placeholder="Sunday - Fri" value="{{ $arrangeddata['opening_days'] ?? ' Sunday - Fri' }}">
                    </div>
                    <div class="col-12 col-md-6 mt-3">
                        <label for="number" class="form-label">Phone Number <span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="g_phone_number" name="phone_number" 
                               minlength="8" maxlength="10" pattern="\d{8,10}"  placeholder="Enter phone number (8-10 digits)"  value="{{ $arrangeddata['phone_number'] ?? '+977 9851037627' }}">
                        <small class="text-danger d-none" id="phoneError">Phone number must be between 8 to 10 digits.</small>
                    </div>

                    <div class="col-12 col-md-6 mt-3">
                        <label for="facebook_url" class="form-label">Facebook URL</label>
                        <input type="text" class="form-control" id="g_facebook_url" name="facebook_url" 
                               value="{{ $arrangeddata['facebook_url'] ?? 'https://www.facebook.com/' }}">
                    </div>
                    <div class="col-12 col-md-6 mt-3">
                        <label for="youtube_url" class="form-label">YouTube URL</label>
                        <input type="text" class="form-control" id="g_youtube_url" name="youtube_url" 
                               value="{{ $arrangeddata['youtube_url'] ?? 'https://www.youtube.com/' }}">
                    </div>
                    <div class="col-12 col-md-6 mt-3">
                        <label for="linkedin_url" class="form-label">LinkedIn URL</label>
                        <input type="text" class="form-control" id="g_linkedin_url" name="linkedin_url" 
                               value="{{ $arrangeddata['linkedin_url'] ?? 'https://www.linkedin.com/' }}">
                    </div>
                                        
                    
                    
                </div>
            </div>
            <div class="modal-footer">
                {{-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button> --}}
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
        </div>
    </div>
</div>