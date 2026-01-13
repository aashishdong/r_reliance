<!-- Form for Create/Update Distributor -->
<form id="distributor-form" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" id="distributor-id" name="distributor_id">

    <div class="row mb-3">
        <div class="col-12 col-md-3">
            <label for="province_id" class="form-label">Province <span class="text-red">*</span> </label>
            <select class="form-control" id="province_id" name="province_id" >
                <option value="">Select Province</option>
                <!-- Options will be dynamically populated -->
            </select>
        </div>
        <div class="col-12 col-md-3">
            <label for="district_id" class="form-label">District <span class="text-red">*</span></label>
            <select class="form-control" id="district_id" name="district_id" >
                <option value="">Select District</option>
                <!-- Options will be dynamically populated -->
            </select>
        </div>
        <div class="col-12 col-md-3">
            <label for="muncipality_id" class="form-label">Municipality <span class="text-red">*</span></label>
            <select class="form-control" id="muncipality_id" name="muncipality_id" >
                <option value="">Select Municipality</option>
                <!-- Options will be dynamically populated -->
            </select>
        </div>
        <div class="col-12 col-md-3">
            <label for="city" class="form-label">Address <span class="text-red">*</span></label>
            <input type="text" class="form-control" id="city" name="city" >
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-4 col-md-4">
            <label for="name" class="form-label">Distributor Name <span class="text-red">*</span></label>
            <input type="text" class="form-control" id="name" name="name" >
        </div>
        <div class="col-4 col-md-4">
            <label for="contact_number" class="form-label">Contact Number <span class="text-red">*</span></label>
            <input type="text" class="form-control" id="contact_number" name="contact_number" >
            <span class="text-red" id="checknumber"> </span>
        </div>
        <div class="col-4 col-md-4">
            <label for="email_address" class="form-label">Email Address</label>
            <input type="email" class="form-control" id="email_address" name="email_address">
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12 col-md-6">
            <label for="google_maps_address" class="form-label">Google Maps Address</label>
            <input class="form-control" id="google_maps_address" name="google_maps_address"
                placeholder="https://maps.app.goo.gl/c5dTHNMgKWxrGabT8"></input>
        </div>
        <div class="col-12 col-md-6">
            <label for="website" class="form-label">Website</label>
            <input type="url" class="form-control" id="website" name="website">
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12">
            <label for="remarks" class="form-label">Remarks</label>
            <textarea class="form-control" id="remarks" name="remarks"></textarea>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12">
            <button type="submit" class="btn btn-primary" id="distributor-save-btn">Save</button>
        </div>
    </div>
</form>

@push('js')
    <script>
        function fetchProvinces() {
            $.ajax({
                url: '{{ route('locations.provinces.index') }}',
                method: 'GET',
                success: function(response) {
                    let provinceSelect = $('#province_id');
                    provinceSelect.empty();
                    provinceSelect.append('<option value="">Select Province</option>');
                    response.forEach(function(province) {
                        provinceSelect.append(
                            `<option value="${province.id}">${province.province_name}</option>`
                        );
                    });
                }
            });
        }

        function fetchDistricts(provinceId, callback) {
            $.ajax({
                url: '{{ route("locations.districts.byProvince", ":provinceId") }}'.replace(':provinceId', provinceId),
                method: 'GET',
                success: function(response) {
                    let districtSelect = $('#district_id');
                    districtSelect.empty();
                    districtSelect.append('<option value="">Select District</option>');
                    response.forEach(function(district) {
                        districtSelect.append(
                            `<option value="${district.id}">${district.district_name}</option>`
                        );
                    });
                    if (callback) callback();
                }
            });
        }

        function fetchMunicipalities(districtId, callback) {
            $.ajax({
                url: '{{ route("locations.municipalities.byDistrict", ":districtId") }}'.replace(':districtId', districtId),
                method: 'GET',
                success: function(response) {
                    let municipalitySelect = $('#muncipality_id'); // use consistent id
                    municipalitySelect.empty();
                    municipalitySelect.append('<option value="">Select Municipality</option>');
                    response.forEach(function(municipality) {
                        municipalitySelect.append(
                            `<option value="${municipality.id}">${municipality.name}</option>`
                        );
                    });
                    if (callback) callback();
                }
            });
        }



        // Initial fetch for provinces
        fetchProvinces();
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            // Event listeners for dynamic selects
            $('#province_id').on('change', function() {
                let provinceId = $(this).val();
                if (provinceId) {
                    fetchDistricts(provinceId);
                } else {
                    $('#district_id').empty().append('<option value="">Select District</option>');
                    $('#muncipality_id').empty().append('<option value="">Select Municipality</option>');
                }
            });

            $('#district_id').on('change', function() {
                let districtId = $(this).val();
                if (districtId) {
                    fetchMunicipalities(districtId);
                } else {
                    $('#muncipality_id').empty().append('<option value="">Select Municipality</option>');
                }
            });
        });
    </script>
@endpush
