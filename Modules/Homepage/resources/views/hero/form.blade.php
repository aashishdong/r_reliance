@extends('layouts.backend_components.layout.app')

@push('css')
<style>
    .image-input-placeholder { background-image: url('{{ asset('metronic/media/svg/avatars/blank.svg') }}'); }
    [data-bs-theme="dark"] .image-input-placeholder { background-image: url('{{ asset('metronic/media/svg/avatars/blank-dark.svg') }}'); }
</style>
@endpush

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <h4 class="mb-0">{{ isset($hero) ? 'Edit Slide' : 'Add New Slide' }}</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('homepage.hero.index') }}">Hero Sections</a></li>
                    <li class="breadcrumb-item active">{{ isset($hero) ? 'Edit' : 'Create' }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <form action="{{ isset($hero) ? route('homepage.hero.update', $hero->id) : route('homepage.hero.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($hero)) @method('PUT') @endif

        <div class="row">
            <!-- Left Column: Hero Image -->
            <div class="col-lg-6">
                <!-- Hero Image -->
                <div class="card shadow-sm mb-5">
                    <div class="card-header">
                        <h3 class="card-title required">Hero Image</h3>
                    </div>
                    <div class="card-body text-center">
                        <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('{{ asset('metronic/media/svg/avatars/blank.svg') }}')">
                            <div class="image-input-wrapper w-300px h-300px" style="background-image: url('{{ isset($hero) && $hero->image ? asset($hero->image) : asset('metronic/media/svg/avatars/blank.svg') }}')"></div>
                            
                            <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                            data-kt-image-input-action="change"
                            data-bs-toggle="tooltip"
                            title="Change image">
                                <i class="ki-duotone ki-pencil fs-6"><span class="path1"></span><span class="path2"></span></i>
                                <input type="file" name="image" accept=".png, .jpg, .jpeg" />
                                <input type="hidden" name="avatar_remove" />
                                @if(isset($hero) && $hero->image)
                                     <input type="hidden" name="existing_hero_image" value="{{ $hero->image }}">
                                @endif
                            </label>
                            
                            <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                            data-kt-image-input-action="cancel"
                            title="Cancel image">
                                <i class="ki-outline ki-cross fs-3"></i>
                            </span>
                            
                            <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                            data-kt-image-input-action="remove"
                            title="Remove image">
                                <i class="ki-outline ki-cross fs-3"></i>
                            </span>
                        </div>
                        <div class="text-muted fs-7 mt-2">Allowed file types: png, jpg, jpeg.</div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Headers, Status & Actions -->
            <div class="col-lg-6">
                <!-- Slide Content -->
                <div class="card shadow-sm mb-5">
                    <div class="card-header">
                        <h3 class="card-title">Slide Content</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-5 fv-row">
                            <label for="main_header" class="form-label required">Main Header</label>
                            <input type="text" class="form-control form-control-solid @error('main_header') is-invalid @enderror" id="main_header" name="main_header" value="{{ old('main_header', $hero->main_header ?? '') }}" placeholder="Enter main heading" required>
                            @error('main_header')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="fv-row">
                            <label for="sub_header" class="form-label">Sub Header</label>
                            <input type="text" class="form-control form-control-solid @error('sub_header') is-invalid @enderror" id="sub_header" name="sub_header" value="{{ old('sub_header', $hero->sub_header ?? '') }}" placeholder="Enter sub heading">
                            @error('sub_header')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <!-- Status Card -->
                <div class="card shadow-sm mb-5">
                    <div class="card-header">
                        <h3 class="card-title">Status</h3>
                    </div>
                    <div class="card-body">
                        <select class="form-select form-select-solid" name="status" id="status">
                            <option value="1" {{ old('status', $hero->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status', $hero->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <x-forms.publish-card :update="isset($hero)" />
            </div>
        </div>
    </form>
</div>
@endsection





