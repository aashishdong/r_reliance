@extends('layouts.backend_components.layout.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Distributor Details</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('distributors.index') }}">Distributors</a></li>
                            <li class="breadcrumb-item active">{{ $distributor->name }}</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('distributors.edit', $distributor->id) }}" class="btn btn-warning"><i class="bx bx-edit"></i> Edit</a>
                    <button type="button" class="btn btn-danger" id="deleteBtn"><i class="bx bx-trash"></i> Delete</button>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h3 class="mb-4">{{ $distributor->name }}</h3>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Contact Number</label>
                    <p class="mb-0"><i class="bx bx-phone"></i> {{ $distributor->contact_number }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Email Address</label>
                    <p class="mb-0"><i class="bx bx-envelope"></i> {{ $distributor->email_address }}</p>
                </div>
                @if($distributor->website)
                <div class="col-md-12 mb-3">
                    <label class="text-muted small">Website</label>
                    <p class="mb-0"><a href="{{ $distributor->website }}" target="_blank"><i class="bx bx-link-external"></i> {{ $distributor->website }}</a></p>
                </div>
                @endif
                <div class="col-md-4 mb-3">
                    <label class="text-muted small">Province</label>
                    <p class="mb-0">{{ $distributor->province->province_name ?? 'N/A' }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="text-muted small">District</label>
                    <p class="mb-0">{{ $distributor->district->district_name ?? 'N/A' }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="text-muted small">City</label>
                    <p class="mb-0">{{ $distributor->city ?? 'N/A' }}</p>
                </div>
                @if($distributor->google_maps_address)
                <div class="col-md-12 mb-3">
                    <label class="text-muted small">Google Maps Address</label>
                    <p class="mb-0">{{ $distributor->google_maps_address }}</p>
                </div>
                @endif
                @if($distributor->remarks)
                <div class="col-md-12 mb-3">
                    <label class="text-muted small">Remarks</label>
                    <p class="mb-0">{{ $distributor->remarks }}</p>
                </div>
                @endif
            </div>

            <hr>
            <small class="text-muted">Created: {{ $distributor->created_at->format('M d, Y h:i A') }}</small>
        </div>
    </div>
</div>

<form id="deleteForm" action="{{ route('distributors.destroy', $distributor->id) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$('#deleteBtn').click(function() {
    Swal.fire({
        title: 'Are you sure?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $('#deleteForm').submit();
        }
    });
});
</script>
@endpush
