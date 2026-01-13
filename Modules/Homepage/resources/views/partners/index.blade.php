@extends('layouts.backend_components.layout.app')

@push('css')

@endpush

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Partners Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Homepage</li>
                            <li class="breadcrumb-item active">Partners</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('homepage.partners.create') }}" class="btn btn-primary"><i class="bx bx-plus"></i> Add Partner</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="partnersTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Logo</th>
                            <th>Name</th>
                            <th>Website</th>
                            <th>Display Order</th>
                            <th>Status</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($partners as $partner)
                        <tr>
                            <td>
                                @if($partner->logo)
                                    <img src="{{ asset($partner->logo) }}" style="max-width: 80px; max-height: 40px; object-fit: contain;">
                                @else
                                    <div class="bg-light p-2" style="width: 80px; height: 40px;"></div>
                                @endif
                            </td>
                            <td>{{ $partner->name }}</td>
                            <td>
                                @if($partner->website)
                                    <a href="{{ $partner->website }}" target="_blank"><i class="bx bx-link-external"></i></a>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>{{ $partner->display_order ?? 0 }}</td>
                            <td><span class="badge bg-{{ $partner->is_active ? 'success' : 'secondary' }}">{{ $partner->is_active ? 'Active' : 'Inactive' }}</span></td>

                               <td class="text-end">
                                <x-action-dropdown
                                    :edit="route('homepage.partners.edit', $partner->id)"
                                    :delete="route('homepage.partners.destroy', $partner->id)" />
                            </td>


                            <!-- <td>
                                <div class="btn-group">
                                    <a href="{{ route('homepage.partners.edit', $partner->id) }}" class="btn btn-sm btn-warning">
                                        <i class="ki-duotone ki-pencil fs-6">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                    <form action="{{ route('homepage.partners.destroy', $partner->id) }}" method="POST" class="d-inline delete-form" data-id="{{ $partner->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="{{ $partner->id }}">
                                            <i class="ki-duotone ki-trash fs-6">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                                <span class="path4"></span>
                                                <span class="path5"></span>
                                            </i>
                                        </button>
                                    </form>
                                </div>
                            </td> -->
                        </tr>
                 
                        @endforeach

                              
                     {{--   <tr class="d-none">
                            <td colspan="6" class="text-center py-4">
                                <i class="bx bx-buildings fs-1 text-muted"></i>
                                <p class="text-muted mb-0">No partners found</p>
                            </td>
                        </tr>  --}}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')

<script>
        $(document).ready(function() {


        $('#partnersTable').DataTable({
            order: [
                [1, 'asc']
            ],
            pageLength: 25
        });

$('.delete-btn').click(function() {
    const id = $(this).data('id');
    Swal.fire({
        title: 'Are you sure?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $(`form.delete-form[data-id="${id}"]`).submit();
        }
    });
});
}); 
</script>
@endpush
