@extends('layouts.backend_components.layout.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <h4 class="mb-0">{{ isset($impactStat) ? 'Edit Impact Stat' : 'Add New Impact Stat' }}</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('homepage.impact-stats.index') }}">Impact Stats</a></li>
                    <li class="breadcrumb-item active">{{ isset($impactStat) ? 'Edit' : 'Create' }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <form action="{{ isset($impactStat) ? route('homepage.impact-stats.update', $impactStat->id) : route('homepage.impact-stats.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($impactStat)) @method('PUT') @endif

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <!-- Name -->
                        <div class="mb-5">
                            <label for="title" class="form-label required">Name</label>
                            <input type="text" class="form-control form-control-solid @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $impactStat->title ?? '') }}" required placeholder="e.g., Published Books">
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Data -->
                        <div class="mb-5">
                            <label for="value" class="form-label required">Data</label>
                            <input type="text" class="form-control form-control-solid @error('value') is-invalid @enderror" id="value" name="value" value="{{ old('value', $impactStat->value ?? '') }}" required placeholder="e.g., 500+">
                            @error('value')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Logo -->
                        <div class="mb-5">
                            <label for="icon" class="form-label">Logo (Boxicon Class)</label>
                            <input type="text" class="form-control form-control-solid @error('icon') is-invalid @enderror" id="icon" name="icon" value="{{ old('icon', $impactStat->icon ?? '') }}" placeholder="bx-book">
                            @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Visit <a href="https://boxicons.com" target="_blank">boxicons.com</a> for icon names</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Status -->
                <div class="card mb-5">
                    <div class="card-header">
                        <h3 class="card-title">Status</h3>
                    </div>
                    <div class="card-body">
                        <select class="form-select form-select-solid" name="is_active" id="is_active">
                            <option value="1" {{ old('is_active', $impactStat->is_active ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active', $impactStat->is_active ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <!-- Save -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> {{ isset($impactStat) ? 'Update' : 'Create' }}</button>
                            <a href="{{ route('homepage.impact-stats.index') }}" class="btn btn-secondary"><i class="bx bx-x"></i> Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
