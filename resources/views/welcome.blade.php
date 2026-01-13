@extends('layouts.backend_components.layout.app')

@section('content')
<div class="d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    <div class="text-center">
        <h1 class="display-4 mb-4">Welcome to Reliance Publication House</h1>
        <p class="lead mb-4">Backend Admin Panel</p>
        <div class="d-grid gap-2 d-md-block">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">Go to Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Login</a>
                @if (\Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">Register</a>
                @endif
            @endauth
        </div>
    </div>
</div>
@endsection
