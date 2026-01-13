@extends('layouts.backend_components.layout.app')

@section('title', 'Edit Author')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <h3>Edit Author: {{ $author->name }}</h3>
                    </div>
                </div>
                <div class="card-body py-4">
                    <form id="kt_authors_form" action="{{ route('authors.update', $author->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        @include('authors::form', ['author' => $author])
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('authors::validation')
@endsection
