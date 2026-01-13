@extends('layouts.backend_components.layout.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <h3>Edit Blog: {{ $blog->blog_name }}</h3>
                    </div>
                </div>
                <div class="card-body py-4">
                    <form id="kt_blogs_form" action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        @include('blogs::form', ['blog' => $blog])

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('blogs.index') }}" class="btn btn-light me-3">Cancel</a>
                            <button type="submit" id="kt_blogs_submit" class="btn btn-primary">
                                <span class="indicator-label">Update Blog</span>
                                <span class="indicator-progress">
                                    Please wait... <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
