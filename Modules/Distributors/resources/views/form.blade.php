@extends('layouts.backend_components.layout.app')

@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <h4 class="mb-0">{{ isset($distributor) ? 'Edit Distributor' : 'Add New Distributor' }}</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('distributors.index') }}">Distributors</a></li>
                    <li class="breadcrumb-item active">{{ isset($distributor) ? 'Edit' : 'Create' }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <form id="kt_distributors_form" action="{{ isset($distributor) ? route('distributors.update', $distributor->id) : route('distributors.store') }}" method="POST">
        @csrf
        @if(isset($distributor)) @method('PUT') @endif

        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-3">
                    <div class="card-header"><h5 class="card-title mb-0">Distributor Information</h5></div>
                    <div class="card-body">
                        <div class="mb-3 fv-row">
                            <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $distributor->name ?? '') }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3 fv-row">
                                <label for="contact_number" class="form-label">Contact Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('contact_number') is-invalid @enderror" id="contact_number" name="contact_number" value="{{ old('contact_number', $distributor->contact_number ?? '') }}" required>
                                @error('contact_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6 mb-3 fv-row">
                                <label for="email_address" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email_address') is-invalid @enderror" id="email_address" name="email_address" value="{{ old('email_address', $distributor->email_address ?? '') }}" required>
                                @error('email_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3 fv-row">
                            <label for="website" class="form-label">Website</label>
                            <input type="url" class="form-control @error('website') is-invalid @enderror" id="website" name="website" value="{{ old('website', $distributor->website ?? '') }}" placeholder="https://example.com">
                            @error('website')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>



                        <div class="mb-3 fv-row">
                            <label for="remarks" class="form-label">Remarks</label>
                            <textarea class="form-control @error('remarks') is-invalid @enderror" id="remarks" name="remarks" rows="3">{{ old('remarks', $distributor->remarks ?? '') }}</textarea>
                            @error('remarks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="card mb-3">
                    <div class="card-header"><h5 class="card-title mb-0">Location Details</h5></div>
                    <div class="card-body">
                        <div class="mb-3 fv-row">
                            <label for="google_maps_address" class="form-label">Google Maps Address</label>
                            <textarea class="form-control @error('google_maps_address') is-invalid @enderror" id="google_maps_address" name="google_maps_address" rows="2">{{ old('google_maps_address', $distributor->google_maps_address ?? '') }}</textarea>
                            @error('google_maps_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3 fv-row">
                            <label for="province_id" class="form-label">Province<span class="text-danger">*</span></label>
                            <select class="form-select  @error('province_id') is-invalid @enderror distributor_s2" id="province_id" name="province_id"  data-placeholder="Select Province">
                                <option value="">Select Province</option>
                                @foreach($provinces ?? [] as $province)
                                    <option value="{{ $province->id }}" {{ old('province_id', $distributor->province_id ?? '') == $province->id ? 'selected' : '' }}>{{ $province->province_name }}</option>
                                @endforeach
                            </select>
                            @error('province_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3 fv-row">
                            <label for="district_id" class="form-label">District<span class="text-danger">*</span></label>
                            <select class="form-select  @error('district_id') is-invalid @enderror distributor_s2" id="district_id" name="district_id"  data-placeholder="Select District">
                                <option value="">Select District</option>
                            </select>
                            @error('district_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3 fv-row">
                            <label for="muncipality_id" class="form-label">Municipality<span class="text-danger">*</span></label>
                            <select class="form-select  @error('muncipality_id') is-invalid @enderror distributor_s2" id="muncipality_id" name="muncipality_id"   data-placeholder="Select Municipality">
                                <option value="">Select Municipality</option>
                            </select>
                             @error('muncipality_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3 fv-row">
                            <label for="city" class="form-label">City/Tole<span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city', $distributor->city ?? '') }}">
                            @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <x-forms.publish-card :update="isset($distributor)" />
            </div>
        </div>
    </form>
</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {


          $('.distributor_s2').select2({
            placeholder: 'Select',
            theme: 'bootstrap-5',
        })

    // AJAX for Locations
    const provinceSelect = $('#province_id');
    const districtSelect = $('#district_id');
    const municipalitySelect = $('#muncipality_id');

    // Load Districts when Province changes
    provinceSelect.change(function() {
        const provinceId = $(this).val();
        districtSelect.empty().append('<option value="">Select District</option>');
        municipalitySelect.empty().append('<option value="">Select Municipality</option>');

        if (provinceId) {
            $.ajax({
                url: "{{ route('distributors.get-districts') }}",
                type: "GET",
                data: { province_id: provinceId },
                success: function(data) {
                    $.each(data, function(key, value) {
                        districtSelect.append('<option value="' + value.id + '">' + value.district_name + '</option>');
                    });
                     // Pre-select if editing
                    @if(isset($distributor->district_id))
                        if(districtSelect.find('option[value="{{ $distributor->district_id }}"]').length > 0){
                            districtSelect.val('{{ $distributor->district_id }}').trigger('change');
                        }
                    @endif
                }
            });
        }
    });

    // Load Municipalities when District changes
    districtSelect.change(function() {
        const districtId = $(this).val();
        municipalitySelect.empty().append('<option value="">Select Municipality</option>');

        if (districtId) {

            $.ajax({
                url: "{{ route('distributors.get-municipalities') }}",
                type: "GET",
                data: { district_id: districtId },
                success: function(data) {
                    $.each(data, function(key, value) {
                        municipalitySelect.append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                     // Pre-select if editing
                    @if(isset($distributor->muncipality_id))
                         if(municipalitySelect.find('option[value="{{ $distributor->muncipality_id }}"]').length > 0){
                            municipalitySelect.val('{{ $distributor->muncipality_id }}').trigger('change');
                         }
                    @endif
                }
            });
        }
    });

    // Trigger change on page load if editing to populate dependent dropdowns
    @if(isset($distributor->province_id))
        provinceSelect.trigger('change');
    @endif


    // Form Validation logic
    const form = document.getElementById('kt_distributors_form');
    // Validation config...
    var validator = FormValidation.formValidation(
        form,
        {
            fields: {
                'name': { validators: { notEmpty: { message: 'Name is required' } } },
                'contact_number': { validators: { notEmpty: { message: 'Contact number is required' } } },
                'email_address': { validators: { notEmpty: { message: 'Email address is required' }, emailAddress: { message: 'Invalid email address' } } },
                'province_id': { validators: { notEmpty: { message: 'Province is required' } } },
                'district_id': { validators: { notEmpty: { message: 'District is required' } } },
                'muncipality_id': { validators: { notEmpty: { message: 'Municipality is required' } } }
            },
            plugins: {
                trigger: new FormValidation.plugins.Trigger(),
                bootstrap: new FormValidation.plugins.Bootstrap5({
                    rowSelector: '.fv-row',
                    eleInvalidClass: '',
                    eleValidClass: ''
                })
            }
        }
    );
});
</script>
@endpush
