@extends('layouts.backend_components.layout.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <h4 class="mb-0">View Message</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('messages.index') }}">Messages</a></li>
                    <li class="breadcrumb-item active">View</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="mb-4">
                <h5 class="fw-bold">From:</h5>
                <p>{{ $message->full_name }} &lt;<a href="mailto:{{ $message->email }}">{{ $message->email }}</a>&gt;</p>
                <p><strong>Phone:</strong> {{ $message->phone ?? 'N/A' }}</p>
                <p><strong>Date:</strong> {{ $message->created_at->format('d M Y, h:i A') }}</p>
            </div>

            <div class="mb-4">
                <h5 class="fw-bold">Subject:</h5>
                <p class="badge bg-light text-dark fs-6">{{ $message->subject->name ?? 'No Subject' }}</p>
            </div>

            <div class="mb-4">
                <h5 class="fw-bold">Message:</h5>
                <div class="p-3 bg-light rounded border">
                    {!! nl2br(e($message->message)) !!}
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('messages.index') }}" class="btn btn-secondary me-2">Back</a>
                <form action="{{ route('messages.destroy', $message->id) }}" method="POST" class="delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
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
                text: "Are you sure you want to delete this message?",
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
