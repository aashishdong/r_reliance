@extends('layouts.backend_components.layout.app')

@section('title', 'Edit Book')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <h3>Edit Book: {{ $book->title }}</h3>
                    </div>
                </div>
                <div class="card-body py-4">
                    <form id="kt_books_form" action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        @include('books::form', ['book' => $book])


                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('books::validation')
@endsection
