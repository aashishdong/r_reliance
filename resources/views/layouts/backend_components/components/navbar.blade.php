@push('css')
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
@endpush
<header class="topbar">
    <div class="container-fluid header-1">
        <div class="navbar-header header-left">

            <div class="col-xl-3 logo d-flex align-items-center">
                <a href="{{ route('index') }}" class="header-logo">
                    <img src="{{ asset('assets/img/logo/logo.png') }}" alt="logo-img">
                </a>
                <a href="{{ route('index') }}">
                    <h2>Reliance
                        <br>
                        <span>Publication House Pvt. Ltd</span>
                    </h2>
                </a>
            </div>

            <div class="col-xl-8 d-flex align-items-center gap-2">
                <!-- Menu Toggle Button -->
                <div class="topbar-item">
                    <button type="button" class="button-toggle-menu topbar-button">
                        <iconify-icon icon="solar:hamburger-menu-broken" class="fs-24 align-middle"></iconify-icon>
                    </button>
                </div>

                <!-- App Search-->
                <form class="app-search d-none d-md-block me-auto">
                    <div class="position-relative">
                        <input type="search" class="form-control" placeholder="Search..." autocomplete="off"
                            value="">
                        <iconify-icon icon="solar:magnifer-broken" class="search-widget-icon"></iconify-icon>
                    </div>
                </form>
            </div>

            <div class="col-xl-1 d-flex align-items-center gap-1">
                {{-- <!-- Theme Color (Light/Dark) -->
                <div class="topbar-item">
                    <button type="button" class="topbar-button" id="light-dark-mode">
                        <iconify-icon icon="solar:moon-broken" class="fs-24 align-middle light-mode"></iconify-icon>
                        <iconify-icon icon="solar:sun-broken" class="fs-24 align-middle dark-mode"></iconify-icon>
                    </button>
                </div> --}}

                <!-- Theme Setting -->
                <div class="topbar-item d-none d-md-flex">
                    <button type="button" class="topbar-button" id="theme-settings-btn" data-bs-toggle="offcanvas"
                        data-bs-target="#theme-settings-offcanvas" aria-controls="theme-settings-offcanvas">
                        <iconify-icon icon="solar:settings-broken" class="fs-24 align-middle"></iconify-icon>
                    </button>
                </div>

            </div>
        </div>
    </div>


</header>

<div class="offcanvas offcanvas-end" tabindex="-1" id="theme-settings-offcanvas"
    aria-labelledby="theme-settings-offcanvas-label">
    <div class="offcanvas-header">
        <h5 id="theme-settings-offcanvas-label">User Settings</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="user-profile">
            <!-- User Details -->
            <div class="">
                <div>


                </div>
            </div>


            <div class="d-flex align-items-center flex-column">
                <h4 class="mb-0">{{ auth()->user()->name }}</h4>
                <small class="text-muted">{{ auth()->user()->email }}</small>
            </div>

            <!-- Divider -->
            <hr class="my-3">

            <!-- Logout -->
            <div class="d-flex align-items-center d-none">
                <i class="bx bx-user me-3 text-primary"></i>
                <a href="{{ route('profile.edit') }}"
                    class="text-decoration-none text-dark">{{ __('Edit Profile') }}</a>
            </div>


            <hr class="my-3">
            <div class="d-flex align-items-center d-none">
                <i class="bx bx-user me-3 text-success"></i>
                <a href="#" class="text-decoration-none text-dark profile_settings"
                    data-user-id="{{ auth()->check() ? auth()->user()->id : '' }}">{{ __('Edit Profile') }}</a>

            </div>



            <hr class="my-3">

            {{-- <hr class="my-3">

            <div class="d-flex align-items-center">
                <i class="bx bx-shield-quarter me-3 text-success"></i>
                <a href="#" class="text-decoration-none text-dark">{{ __('Privacy Settings') }}</a>
            </div>

            <hr class="my-3">


            <div class="d-flex align-items-center">
                <i class="bx bx-bell me-3 text-warning"></i>
                <a href="#" class="text-decoration-none text-dark">{{ __('Notification Settings') }}</a>
            </div> --}}

            <hr class="my-3">

            <div class="d-flex align-items-center">
                <i class="bx bx-log-out me-3 text-danger"></i>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-link text-decoration-none text-danger p-0 m-0">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>


@include('layouts.backend_components.generalSettingsModal')

@include('layouts.backend_components.profileSetting')



@push('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $(".general_settings").click(function(event) {
                event.preventDefault(); // Prevent default link action
                $("#generalSettingsModal").modal("show"); // Show Bootstrap modal

                // AJAX call to fetch general settings data
                $.ajax({
                    url: "{{ route('general.setting.data') }}", // Replace with the actual route
                    type: "GET",
                    dataType: "json",
                    success: function(response) {
                        if (response.success) {
                            $("#g_title").val(response.data.title);
                            $("#g_email").val(response.data.email);
                            $("#g_opening_hrs").val(response.data.opening_hrs);
                            $("#g_opening_days").val(response.data.opening_days);
                            $("#g_phone_number").val(response.data.phone_number);
                            $("#g_facebook_url").val(response.data.facebook_url);
                            $("#g_youtube_url").val(response.data.youtube_url);
                            $("#g_linkedin_url").val(response.data.linkedin_url);
                            $("#g_address").val(response.data.address);
                        } else {
                            toastr.error("Failed to fetch settings data.");
                        }
                    },
                    error: function() {
                        toastr.error("An error occurred while fetching settings.");
                    }
                });


            });


            $(".profile_settings").click(function(event) {
                event.preventDefault(); // Prevent default link action
                $("#profileSettingsModal").modal("show"); // Show the modal
                var userId = $(this).data("user-id"); // Get user ID from the data attribute
                $.ajax({
                    url: "/user/profile/" + userId, // Replace with the actual route
                    type: "GET",
                    dataType: "json",
                    success: function(response) {
                        if (response.success) {
                            $("#u_id").val(response.data.id);
                            $("#u_email").val(response.data.email);
                            $("#u_name").val(response.data.name);
                            $("#u_phone_number").val(response.data.phone_number);
                        } else {
                            toastr.error("Failed to fetch settings data.");
                        }
                    },
                    error: function() {
                        toastr.error("An error occurred while fetching settings.");
                    }
                });


                // AJAX call to fetch general settings data

            });



            $(".update-profile-form").submit(function(event) {
                event.preventDefault(); // Prevent the form from submitting normally
                // Make the AJAX request to update the user's profile
                var formData = new FormData(this); // Gather form data

                $.ajax({
                    url: "{{ route('user.profile.update') }}", // The route to update user profile
                    type: "POST", // HTTP request method
                    data: formData, // Send the form data
                    processData: false, // Don't process data (important for FormData)
                    contentType: false, // Don't set content type (important for FormData)
                    dataType: "json", // Expect a JSON response
                    success: function(response) {
                    if (response.success) {
                      $("#profileSettingsModal").modal("hide");
                            toastr.success(response.message);
                            $(".update-profile-form")[0].reset(); // Show success message using toastr
                        } 
                    },
                error: function(response, status) {
                let errorMessage = response.responseJSON?.message || "An error occurred";
            if (errorMessage.includes("The password field confirmation does not match")) {
            toastr.error("The password field confirmation does not match.");
            } else if (errorMessage.includes("The provided old password is incorrect")) {
            toastr.error("The provided old password is incorrect.");
            } else {
             toastr.error("Something went wrong. Please try again.");
                }
            }

                });
            });

        });
    </script>

    <script>
        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif

        // Example Toastr error message
        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif
    </script>
@endpush
