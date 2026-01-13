@extends('layouts.backend_components.layout.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <h4 class="mb-0">{{ isset($socialMedia) ? 'Edit Social Media Link' : 'Add New Social Media Link' }}</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('settings.social-media.index') }}">Social Media</a></li>
                    <li class="breadcrumb-item active">{{ isset($socialMedia) ? 'Edit' : 'Create' }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <form action="{{ isset($socialMedia) ? route('settings.social-media.update', $socialMedia->id) : route('settings.social-media.store') }}" method="POST">
        @csrf
        @if(isset($socialMedia)) @method('PUT') @endif

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="platform" class="form-label">Platform <span class="text-danger">*</span></label>
                            <select class="form-select @error('platform') is-invalid @enderror" id="platform" name="platform" required>
                                <option value="">Select Platform</option>
                                <option value="Facebook" {{ old('platform', $socialMedia->platform ?? '') == 'Facebook' ? 'selected' : '' }}>Facebook</option>
                                <option value="Twitter" {{ old('platform', $socialMedia->platform ?? '') == 'Twitter' ? 'selected' : '' }}>Twitter</option>
                                <option value="Instagram" {{ old('platform', $socialMedia->platform ?? '') == 'Instagram' ? 'selected' : '' }}>Instagram</option>
                                <option value="LinkedIn" {{ old('platform', $socialMedia->platform ?? '') == 'LinkedIn' ? 'selected' : '' }}>LinkedIn</option>
                                <option value="YouTube" {{ old('platform', $socialMedia->platform ?? '') == 'YouTube' ? 'selected' : '' }}>YouTube</option>
                                <option value="TikTok" {{ old('platform', $socialMedia->platform ?? '') == 'TikTok' ? 'selected' : '' }}>TikTok</option>
                                <option value="Other" {{ old('platform', $socialMedia->platform ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('platform')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="url" class="form-label">URL <span class="text-danger">*</span></label>
                            <input type="url" class="form-control @error('url') is-invalid @enderror" id="url" name="url" value="{{ old('url', $socialMedia->url ?? '') }}" required placeholder="https://facebook.com/yourpage">
                            @error('url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="icon" class="form-label">Boxicon Class</label>
                            <input type="text" class="form-control @error('icon') is-invalid @enderror" id="icon" name="icon" value="{{ old('icon', $socialMedia->icon ?? '') }}" placeholder="bxl-facebook">
                            @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <small class="text-muted">Visit <a href="https://boxicons.com" target="_blank">boxicons.com</a> for icon names</small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> {{ isset($socialMedia) ? 'Update' : 'Create' }} Social Link</button>
                            <a href="{{ route('settings.social-media.index') }}" class="btn btn-secondary"><i class="bx bx-x"></i> Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('js')
<script>
    $(document).ready(function() {
        $('#platform').change(function() {
            var platform = $(this).val();
            var iconClass = '';
            switch (platform) {
                case 'Facebook':
                    iconClass = 'bxl-facebook';
                    break;
                case 'Twitter':
                    iconClass = 'bxl-twitter';
                    break;
                case 'Instagram':
                    iconClass = 'bxl-instagram';
                    break;
                case 'LinkedIn':
                    iconClass = 'bxl-linkedin';
                    break;
                    // Additional JavaScript if needed

                case 'YouTube':
                    iconClass = 'bxl-youtube';
                    break;
                case 'TikTok':
                    iconClass = 'bxl-tiktok';
                    break;
                case 'Other':
                    iconClass = '';
                    break;
                default:
                    iconClass = '';
            }
            $('#icon').val(iconClass);
            // No special action needed for "Other" platform in this context
        })
    });
</script>

@endpush