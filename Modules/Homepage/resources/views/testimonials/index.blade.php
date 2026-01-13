@extends('layouts.backend_components.layout.app')

@push('css')

@endpush

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Testimonials Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Homepage</li>
                            <li class="breadcrumb-item active">Testimonials</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('homepage.testimonials.create') }}" class="btn btn-primary"><i class="bx bx-plus"></i> Add Testimonial</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="testimonialsTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Organization</th>
                            <th>Rating</th>
                            <th>Status</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($testimonials as $testimonial)
                        <tr>
                            <td>
                                @if($testimonial->photo)
                                    <img src="{{ asset($testimonial->photo) }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="bx bx-user"></i>
                                    </div>
                                @endif
                            </td>
                            <td>{{ $testimonial->name }}</td>
                            <td>{{ $testimonial->role ?? 'N/A' }}</td>
                            <td>{{ $testimonial->organization ?? 'N/A' }}</td>
                            <td>
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bx bxs-star {{ $i <= ($testimonial->rating ?? 0) ? 'text-warning' : 'text-muted' }}"></i>
                                @endfor
                            </td>
                            <td><span class="badge bg-{{ $testimonial->is_active ? 'success' : 'secondary' }}">{{ $testimonial->is_active ? 'Active' : 'Inactive' }}</span></td>

                                     <td class="text-end">
                                <x-action-dropdown
                                    :edit="route('homepage.testimonials.edit', $testimonial->id)"
                                    :delete="route('homepage.testimonials.destroy', $testimonial->id)" />
                            </td>



                            <!-- <td>
                                <div class="btn-group">
                                    <a href="{{ route('homepage.testimonials.edit', $testimonial->id) }}" class="btn btn-sm btn-warning">
                                        <i class="ki-duotone ki-pencil fs-6">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="{{ $testimonial->id }}">
                                        <i class="ki-duotone ki-trash fs-6">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                            <span class="path4"></span>
                                            <span class="path5"></span>
                                        </i>
                                    </button>
                                </div>
                            </td> -->
                        </tr>
                   
                        @endforeach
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


        $('#testimonialsTable').DataTable({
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
            $.post(`/homepage/testimonials/${id}`, {_token: '{{ csrf_token() }}', _method: 'DELETE'}, function() {
                location.reload();
            });
        }
    });
});
});

</script>
@endpush
