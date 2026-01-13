@extends('layouts.backend_components.layout.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Hero Sections</h4>
            <a href="{{ route('homepage.hero.create') }}" class="btn btn-primary btn-sm">Add New Slide</a>
        </div>
    </div>

    <!-- @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif -->

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 150px;">Image</th>
                            <th scope="col">Main Header</th>
                            <th scope="col">Sub Header</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($heroes as $hero)
                        <tr>
                            <td>
                                @if($hero->image)
                                    <img src="{{ asset($hero->image) }}" alt="Hero Image" class="rounded" style="width: 120px; height: 60px; object-fit: cover;">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </td>
                            <td class="fw-bold">{{ $hero->main_header }}</td>
                            <td>{{ $hero->sub_header ?? '-' }}</td>
                            <td>
                                @if($hero->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                     <td class="text-end">
                                <x-action-dropdown
                                    :edit="route('homepage.hero.edit', $hero->id)"
                                    :delete="route('homepage.hero.destroy', $hero->id)" />
                            </td>

                            
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No hero slides found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $heroes->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                text: "Are you sure you want to delete this slide?",
                icon: "warning",
                showCancelButton: true,
                buttonsStyling: false,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel",
                customClass: { confirmButton: "btn btn-danger", cancelButton: "btn btn-active-light" }
            }).then((result) => {
                if (result.isConfirmed) this.submit();
            });
        });
    });
</script>
@endpush
