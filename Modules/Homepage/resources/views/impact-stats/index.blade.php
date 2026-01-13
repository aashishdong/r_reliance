@extends('layouts.backend_components.layout.app')

@push('css')

@endpush

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Impact Statistics</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Homepage</li>
                            <li class="breadcrumb-item active">Impact Stats</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('homepage.impact-stats.create') }}" class="btn btn-primary"><i class="bx bx-plus"></i> Add Impact Stat</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="impactStatsTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Icon</th>
                            <th>Title</th>
                            <th>Value</th>
                            <th>Unit</th>
                            <th>Display Order</th>
                            <th>Status</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($impactStats as $stat)
                        <tr>
                            <td><i class="bx {{ $stat->icon ?? 'bx-stats' }} fs-3 text-primary"></i></td>
                            <td>{{ $stat->title }}</td>
                            <td><strong>{{ $stat->value }}</strong></td>
                            <td>{{ $stat->unit ?? 'N/A' }}</td>
                            <td>{{ $stat->display_order ?? 0 }}</td>
                            <td><span class="badge bg-{{ $stat->is_active ? 'success' : 'secondary' }}">{{ $stat->is_active ? 'Active' : 'Inactive' }}</span></td>
                                 <td class="text-end">
                                <x-action-dropdown
                                    :edit="route('homepage.impact-stats.edit', $stat->id)"
                                    :delete="route('homepage.impact-stats.destroy', $stat->id)" />
                            </td>

                        </tr>
                        @endforeach
                        <!-- <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bx bx-bar-chart fs-1 text-muted"></i>
                                <p class="text-muted mb-0">No impact statistics found</p>
                            </td>
                        </tr> -->
                       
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


    
        $('#impactStatsTable').DataTable({
            order: [
                [1, 'asc']
            ],
            pageLength: 25
        });



    // $('#impactStatsTable').DataTable();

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
                $.post(`/homepage/impact-stats/${id}`, {_token: '{{ csrf_token() }}', _method: 'DELETE'}, function() {
                    location.reload();
                });
            }
        });
    });
});
</script>
@endpush
