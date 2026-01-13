@extends('layouts.backend_components.layout.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col-12">
            <h4 class="mb-0">{{ isset($subject) ? 'Edit Subject' : 'Add New Subject' }}</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('subjects.index') }}">Message Subjects</a></li>
                    <li class="breadcrumb-item active">{{ isset($subject) ? 'Edit' : 'Create' }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <form action="{{ isset($subject) ? route('subjects.update', $subject->id) : route('subjects.store') }}" method="POST">
        @csrf
        @if(isset($subject)) @method('PUT') @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="mb-5">
                    <label for="name" class="form-label required">Subject Name</label>
                    <input type="text" class="form-control form-control-solid @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $subject->name ?? '') }}" placeholder="Enter subject name" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end">
                <a href="{{ route('subjects.index') }}" class="btn btn-secondary me-2">Cancel</a>
                <button type="submit" class="btn btn-primary">{{ isset($subject) ? 'Update' : 'Create' }}</button>
            </div>
        </div>
    </form>
</div>
@endsection
