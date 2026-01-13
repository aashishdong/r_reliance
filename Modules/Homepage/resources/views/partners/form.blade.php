@extends('layouts.backend_components.layout.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <h4 class="mb-0">{{ isset($partner) ? 'Edit Partner' : 'Add New Partner' }}</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('homepage.partners.index') }}">Partners</a></li>
                    <li class="breadcrumb-item active">{{ isset($partner) ? 'Edit' : 'Create' }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <form action="{{ isset($partner) ? route('homepage.partners.update', $partner->id) : route('homepage.partners.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($partner)) @method('PUT') @endif

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Partner Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $partner->name ?? '') }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="website" class="form-label">Website URL</label>
                            <input type="url" class="form-control @error('website') is-invalid @enderror" id="website" name="website" value="{{ old('website', $partner->website ?? '') }}" placeholder="https://example.com">
                            @error('website')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>



                        <div class="row">


                            <div class="col-md-6 mb-3">
                                <label for="is_active" class="form-label">Status</label>
                                <select class="form-select @error('is_active') is-invalid @enderror" id="is_active" name="is_active">
                                    <option value="1" {{ old('is_active', $partner->is_active ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('is_active', $partner->is_active ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-header"><h5 class="card-title mb-0">Logo</h5></div>
                    <div class="card-body text-center">
                        <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('{{ asset('metronic/media/svg/avatars/blank.svg') }}')">
                            <div class="image-input-wrapper w-150px h-150px" style="background-image: url('{{ isset($partner) && $partner->logo ? asset($partner->logo) : asset('metronic/media/svg/avatars/blank.svg') }}'); background-size: contain; background-position: center; background-repeat: no-repeat;"></div>
                            
                            <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                            data-kt-image-input-action="change"
                            data-bs-toggle="tooltip"
                            title="Change logo">
                                <i class="ki-duotone ki-pencil fs-6"><span class="path1"></span><span class="path2"></span></i>
                                <input type="file" name="logo" accept=".png, .jpg, .jpeg" />
                                <input type="hidden" name="avatar_remove" />
                                @if(isset($partner) && $partner->logo)
                                     <input type="hidden" name="existing_partner_logo" value="{{ $partner->logo }}">
                                @endif
                            </label>
                            
                            <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                            data-kt-image-input-action="cancel"
                            title="Cancel logo">
                                <i class="ki-outline ki-cross fs-3"></i>
                            </span>
                            
                            <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                            data-kt-image-input-action="remove"
                            title="Remove logo">
                                <i class="ki-outline ki-cross fs-3"></i>
                            </span>
                        </div>
                        <div class="form-text mt-2">Recommended: Transparent PNG.</div>
                        @error('logo')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> {{ isset($partner) ? 'Update' : 'Create' }} Partner</button>
                            <a href="{{ route('homepage.partners.index') }}" class="btn btn-secondary"><i class="bx bx-x"></i> Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
