@extends('layouts.backend_components.layout.app')
@php use Illuminate\Support\Str; @endphp

@push('css')

@endpush

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Videos Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Videos</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('videos.create') }}" class="btn btn-primary"><i class="bx bx-plus"></i> Add New Video</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="videosTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Video URL</th>
                            <th>Created</th>
                            <th width="150" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($videos as $video)
                        <tr>
                            <td>{{ $video->title }}</td>
                            <td>{{ Str::limit($video->description, 50) }}</td>
                            <td>
                                @if($video->video_url)
                                <a href="{{ $video->video_url }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bx bx-link-external"></i></a>
                                @else
                                N/A
                                @endif
                            </td>
                            <td>{{ $video->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <x-action-dropdown
                                    :show="route('videos.show', $video->id)"
                                    :edit="route('videos.edit', $video->id)"
                                    :delete="route('videos.destroy', $video->id)" />
                            </td>
                        </tr>
                       
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($videos->hasPages())
            <div class="mt-3">{{ $videos->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('js')

<script>
    $(document).ready(function() {
        $('#videosTable').DataTable({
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
                    $.post(`/videos/${id}`, {
                        _token: '{{ csrf_token() }}',
                        _method: 'DELETE'
                    }, function() {
                        location.reload();
                    });
                }
            });
        });
    });
</script>
@endpush