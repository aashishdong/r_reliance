@extends('layouts.backend_components.layout.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <h4 class="mb-0">Global Settings</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item">Settings</li>
                    <li class="breadcrumb-item active">Global</li>
                </ol>
            </nav>
        </div>
    </div>

    <form action="{{ route('global-settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-8">
                <!-- Agency Details -->
                <div class="card mb-3">
                    <div class="card-header"><h5 class="card-title mb-0">Company Details</h5></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="site_name" class="form-label">Company Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('site_name') is-invalid @enderror" id="site_name" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? 'Reliance Publication House') }}" required>
                            @error('site_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="contact_address" class="form-label">Address</label>
                            <textarea class="form-control @error('contact_address') is-invalid @enderror" id="contact_address" name="contact_address" rows="3">{{ old('contact_address', $settings['contact_address'] ?? '') }}</textarea>
                            @error('contact_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="footer_text" class="form-label">Footer Copyright Text</label>
                            <input type="text" class="form-control @error('footer_text') is-invalid @enderror" id="footer_text" name="footer_text" value="{{ old('footer_text', $settings['footer_text'] ?? '') }}" placeholder="© 2024 Reliance Publication House. All rights reserved.">
                            @error('footer_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <!-- Contact Info (Global) -->
                <div class="card mb-3">
                    <div class="card-header"><h5 class="card-title mb-0">Company Contact Info</h5></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="contact_phone" class="form-label">Phone</label>
                            <textarea class="form-control @error('contact_phone') is-invalid @enderror" id="contact_phone" name="contact_phone" rows="2" placeholder="+977 ...">{{ old('contact_phone', $settings['contact_phone'] ?? '') }}</textarea>
                            @error('contact_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="contact_email" class="form-label">Email</label>
                            <textarea class="form-control @error('contact_email') is-invalid @enderror" id="contact_email" name="contact_email" rows="2" placeholder="info@... , example@...">{{ old('contact_email', $settings['contact_email'] ?? '') }}</textarea>
                            @error('contact_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="office_hours" class="form-label">Business Hours</label>
                            <textarea class="form-control @error('office_hours') is-invalid @enderror" id="office_hours" name="office_hours" rows="2" placeholder="Sun-Fri: 9AM - 6PM">{{ old('office_hours', $settings['office_hours'] ?? '') }}</textarea>
                            @error('office_hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="support_email" class="form-label">Support Email (Optional)</label>
                            <input type="text" class="form-control @error('support_email') is-invalid @enderror" id="support_email" name="support_email" value="{{ old('support_email', $settings['support_email'] ?? '') }}">
                            @error('support_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="google_map_url" class="form-label">Google Map URL</label>
                            <textarea class="form-control @error('google_map_url') is-invalid @enderror" id="google_map_url" name="google_map_url" rows="3" placeholder="https://www.google.com/maps/embed...">{{ old('google_map_url', $settings['google_map_url'] ?? '') }}</textarea>
                            @error('google_map_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Paste the Google Maps embed URL or iframe code here.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Branding -->
                <div class="card mb-3">
                    <div class="card-header"><h5 class="card-title mb-0">Branding</h5></div>
                    <div class="card-body">
                        <!-- Logo -->
                        <div class="mb-4">
                            <label for="site_logo" class="form-label">Site Logo</label>
                            <input type="file" class="form-control @error('site_logo') is-invalid @enderror" id="site_logo" name="site_logo" accept="image/*">
                            @error('site_logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if(!empty($settings['site_logo']))
                                <div class="mt-2 bg-light p-2 rounded text-center">
                                    <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="Site Logo" style="max-height: 80px; max-width: 100%;">
                                    <p class="small text-muted mb-0 mt-1">Current Logo</p>
                                </div>
                            @endif
                        </div>

                        <!-- Favicon -->
                        <div class="mb-3">
                            <label for="site_favicon" class="form-label">Favicon</label>
                            <input type="file" class="form-control @error('site_favicon') is-invalid @enderror" id="site_favicon" name="site_favicon" accept="image/*">
                            @error('site_favicon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <small class="text-muted d-block mb-2">Recommended: 32x32 or 16x16 PNG/ICO</small>
                            @if(!empty($settings['site_favicon']))
                                <div class="mt-2 bg-light p-2 rounded text-center" style="width: 60px; height: 60px; margin: 0 auto;">
                                    <img src="{{ asset('storage/' . $settings['site_favicon']) }}" alt="Favicon" style="max-height: 32px; max-width: 100%;">
                                </div>
                                <p class="small text-muted text-center mb-0 mt-1">Current Favicon</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Save Settings -->
                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary w-100"><i class="bx bx-save"></i> Save Settings</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
