@extends('layouts.backend_components.layout.app')

@section('title', 'Global Settings')

@section('content')
    <div class="container-fluid mt-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Global Settings</h3>
            </div>
            <div class="card-body">
                <p>Global settings configuration will go here.</p>
                {{-- Add your global settings form here based on requirements --}}
                 <form>
                    <div class="mb-3">
                        <label class="form-label">Site Name</label>
                        <input type="text" class="form-control" name="site_name" value="Reliance Publication House">
                    </div>
                     <div class="mb-3">
                        <label class="form-label">Site Description</label>
                        <textarea class="form-control" name="site_description" rows="3"></textarea>
                    </div>
                     <button type="submit" class="btn btn-primary">Save Settings</button>
                 </form>
            </div>
        </div>
    </div>
@endsection
