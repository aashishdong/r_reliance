@extends('layouts.backend_components.layout.app')

@push('css')

@endpush

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Distributors Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Distributors</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('distributors.create') }}" class="btn btn-primary"><i class="bx bx-plus"></i> Add New Distributor</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="distributorsTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Email</th>
                            <th>Province</th>
                            <th>District</th>
                            <th>City</th>
                            <th width="150" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($distributors as $distributor)
                        <tr>
                            <td>{{ $distributor->name }}</td>
                            <td>{{ $distributor->contact_number }}</td>
                            <td>{{ $distributor->email_address }}</td>
                            <td>{{ $distributor->province->name ?? 'N/A' }}</td>
                            <td>{{ $distributor->district->name ?? 'N/A' }}</td>
                            <td>{{ $distributor->city ?? 'N/A' }}</td>
                            <td class="text-end">
                                <x-action-dropdown 
                                    :show="route('distributors.show', $distributor->id)"
                                    :edit="route('distributors.edit', $distributor->id)"
                                    :delete="route('distributors.destroy', $distributor->id)"
                                />
                            </td>
                        </tr>
                      
                   
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($distributors->hasPages())
            <div class="mt-3">{{ $distributors->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('js')

<script>

            $('#distributorsTable').DataTable({
        order: [[1, 'asc']],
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
            $.post(`/distributors/${id}`, {_token: '{{ csrf_token() }}', _method: 'DELETE'}, function() {
                location.reload();
            });
        }
    });
});
</script>
@endpush
