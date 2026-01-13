<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Reliance Publication House</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
        }
        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .login-body {
            padding: 40px;
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <h3 class="mb-0"><i class='bx bxs-book-open'></i> Reliance Publication House</h3>
            <p class="mb-0 mt-2">Admin Panel</p>
        </div>
        <div class="login-body">
            @if (session('status'))
                <div class="alert alert-success mb-4">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                           name="email" value="admin@admin.com" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                           name="password" value="password" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                    <label class="form-check-label" for="remember_me">Remember me</label>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-login">
                        <i class='bx bx-log-in'></i> Login
                    </button>
                </div>

                <div class="text-center">
                    <a href="{{ route('password.request') }}">Forgot password?</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>


@push('css')
    <style>
        @media (min-width: 200px) and (max-width: 900px) {
            .header-1 {
                display: none !important;
            }

            .footer-section {
                display: none !important;
            }
        }

        @media (min-width: 900px) and (max-width: 1900px) {
            .header-1 {
                display: block !important;
            }

            .footer-section {
                display: block !important;
            }
        }
    </style>
@endpush

@section('content')
    <section>
        <header class="login-header px-5 pt-4 pb-4 d-lg-hide">
            <div class="mega-menu-wrapper">
                <div class="header-main">
                    <div class="">
                        <div class="row">
                            <div class="col col-12 col-xs-12 col-sm-12 col-md-12 col-lg-8 col-xl-8 col-xxl-8">
                                <div class="header-left">
                                    <div class="logo d-flex align-items-center">
                                        <a href="{{ route('index') }}" class="header-logo">
                                            <img src="{{ asset('assets/img/re-logo.png') }}" alt="logo-img" width="100px" height="100xp">
                                        </a>
                                        <a href="{{ route('index') }}">
                                            <h4>Reliance


                                            </h4>
                                            <span>Publication House Pvt. Ltd</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
    </section>
    <section class="about-section fix section-padding login-section">
        <div class="">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body">
                        <!-- Session Status -->
                        <x-auth-session-status class="mb-4" :status="session('status')" />
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="identityBox">
                                <div class="form-wrapper">
                                    <h3 id="loginModalLabel pb-3">welcome back!</h3>
                                    {{-- <x-input-label for="email" :value="__('Email')" /> --}}
                                    <x-text-input id="email" class="form-control my-3" type="email" name="email"
                                        :value="old('email')" required autofocus autocomplete="username" placeholder="Email"/>
                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />

                                    {{-- <x-input-label for="password" :value="__('Password')" /> --}}

                                    <x-text-input id="password" class="form-control my-3" type="password" name="password" required
                                        autocomplete="current-password" placeholder="Password"/>

                                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                    <div class="input-check remember-me">
                                        <div class="checkbox-wrapper">
                                            <input id="remember_me" type="checkbox"
                                                class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800"
                                                name="remember">
                                            <span
                                                class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
                                        </div>
                                        <!-- <div class="text"> <a href="index-2.html">Forgot Your password?</a> </div> -->
                                        {{-- Forgot Password Link --}}
                                        <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
                                            href="{{ route('password.request') }}">
                                            {{ __('Forgot your password?') }}
                                        </a>
                                    </div>
                                    <!-- <div class="form-check-3 d-flex align-items-center from-customradio-2 mt-3 mb-5">
                                            <input class="form-check-input" type="radio" name="flexRadioDefault">
                                            <label class="form-check-label">
                                                I Accept Your Terms & Conditions
                                            </label>
                                        </div> -->
                                    <div class="loginBtn pb-5">
                                        <button type="submit" class="theme-btn rounded-0"> Log in </button>
                                    </div>
                                    <!-- <div class="orting-badge">
                                            Or
                                        </div>
                                        <div class="d-flex flex-row justify-content-between">
                                            <div>
                                                <a class="another-option" href="https://www.google.com/">
                                                    <img src="assets/img/google.png" alt="google">
                                                    Continue With Google
                                                </a>
                                            </div>
                                            <div>
                                                <a class="another-option another-option-two" href="https://www.facebook.com/">
                                                    <img src="assets/img/facebook.png" alt="google">
                                                    Continue With Facebook
                                                </a>
                                            </div>
                                        </div> -->


                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
