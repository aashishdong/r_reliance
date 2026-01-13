@extends('layouts.backend_components.layout.app')

@section('title', 'Add New Author')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <h3>Add New Author</h3>
                    </div>
                </div>
                <div class="card-body py-4">
                    <form id="kt_authors_form" action="{{ route('authors.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        @include('authors::form')
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('authors::validation')
@endsection
