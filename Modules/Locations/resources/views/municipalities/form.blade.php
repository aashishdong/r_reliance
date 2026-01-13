@extends('layouts.backend_components.layout.app')

@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <h4 class="mb-0">{{ isset($municipality) ? 'Edit Municipality' : 'Add New Municipality' }}</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('locations.municipalities.index') }}">Municipalities</a></li>
                    <li class="breadcrumb-item active">{{ isset($municipality) ? 'Edit' : 'Create' }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <form action="{{ isset($municipality) ? route('locations.municipalities.update', $municipality->id) : route('locations.municipalities.store') }}" method="POST">
        @csrf
        @if(isset($municipality)) @method('PUT') @endif

        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="district_id" class="form-label">District <span class="text-danger">*</span></label>
                            <select class="form-select select2 @error('district_id') is-invalid @enderror" id="district_id" name="district_id" required>
                                <option value="">Select District</option>
                                @foreach($districts ?? [] as $district)
                                    <option value="{{ $district->id }}" {{ old('district_id', $municipality->district_id ?? '') == $district->id ? 'selected' : '' }}>{{ $district->name }} ({{ $district->province->name ?? '' }})</option>
                                @endforeach
                            </select>
                            @error('district_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">Municipality Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $municipality->name ?? '') }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> {{ isset($municipality) ? 'Update' : 'Create' }} Municipality</button>
                            <a href="{{ route('locations.municipalities.index') }}" class="btn btn-secondary"><i class="bx bx-x"></i> Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('.select2').select2({ theme: 'bootstrap-5' });
});
</script>
@endpush
