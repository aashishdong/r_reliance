
<div class="modal fade" id="profileSettingsModal" tabindex="-1" aria-labelledby="ProfileSettingsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ProfileSettingsModalLabel">Profile Settings</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="update-profile-form" method="POST">
                @csrf
            <div class="modal-body">

                <input type="hidden" class="form-control" id="u_id" name="u_id" value="">

                <div class="row mb-3">
                    <div class="col-12 col-md-12 mt-3">
                        <label for="title" class="form-label">User Name <span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="u_name" name="name" value="">
                    </div>
                    <div class="col-12 col-md-12 mt-3">
                        <label for="email" class="form-label">Email <span class="text-danger"></span></label>
                        <input type="email" class="form-control" id="u_email" name="email" value="">
                    </div>
                    <div class="col-12 col-md-12 mt-3">
                        <label for="password" class="form-label">Old Password<span class="text-danger"></span></label>
                        <input type="password" class="form-control" id="o_password" name="o_password" value="">
                    </div>

                    <div class="col-12 col-md-12 mt-3">
                        <label for="password" class="form-label">Password<span class="text-danger"></span></label>
                        <input type="password" class="form-control" id="n_password" name="password" value="">
                    </div>
                    <div class="col-12 col-md-12 mt-3">
                        <label for="password" class="form-label">password_confirmation<span class="text-danger"></span></label>
                        <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" value="">
                    </div>
               
                </div>
            </div>
            <div class="modal-footer ">
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
        </div>
    </div>
</div>