@extends('layouts.backend_components.layout.app')

@push('css')
@endpush

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Social Media Links</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Settings</li>
                            <li class="breadcrumb-item active">Social Media</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('settings.social-media.create') }}" class="btn btn-primary"><i class="bx bx-plus"></i> Add Social Link</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="socialMediaTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Platform</th>
                            <th>URL</th>
                            <th>Icon</th>
                            <th>Display Order</th>
                            <th>Status</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($socialMedia as $social)
                        <tr>
                            <td>{{ $social->platform }}</td>
                            <td><a href="{{ $social->url }}" target="_blank"><i class="bx bx-link-external"></i> {{ str($social->url)->limit(40) }}</a></td>
                            <td><i class="bx {{ $social->icon ?? 'bx-link' }} fs-4"></i></td>
                            <td>{{ $social->display_order ?? 0 }}</td>
                            <td><span class="badge bg-{{ $social->is_active ? 'success' : 'secondary' }}">{{ $social->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('settings.social-media.edit', $social->id) }}" class="btn btn-sm btn-warning"><i class="bx bx-edit"></i></a>
                                    <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="{{ $social->id }}"><i class="ki-duotone ki-trash fs-6">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                                <span class="path4"></span>
                                                <span class="path5"></span>
                                            </i></button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="bx bx-share-alt fs-1 text-muted"></i>
                                <p class="text-muted mb-0">No social media links found</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
               <!-- Pagination -->
      
        </div>
    </div>
</div>
@endsection

@push('js')

<script>

        $('#socialMediaTable').DataTable({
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
            $.post(`/settings/social-media/${id}`, {_token: '{{ csrf_token() }}', _method: 'DELETE'}, function() {
                location.reload();
            });
        }
    });
});
</script>
@endpush
