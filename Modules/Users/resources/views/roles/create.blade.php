<x-default-layout>

    @section('title', 'Create Role')

    @section('breadcrumbs')
        {{ Breadcrumbs::render('settings.roles.create') }}
    @endsection

    @if($errors->any())
    <div class="alert alert-danger d-flex align-items-center p-5 mb-10">
        <i class="ki-duotone ki-information fs-2hx text-danger me-4">
             <span class="path1"></span><span class="path2"></span><span class="path3"></span>
        </i>
        <div class="d-flex flex-column">
            <h4 class="mb-1 text-danger">Error</h4>
            <span>@foreach($errors->all() as $error) {{ $error }}<br>@endforeach</span>
        </div>
    </div>
    @endif

    <form action="{{ route('users.roles.store') }}" method="POST">
        @csrf

        <div class="card mb-5">
            <div class="card-header">
                <div class="card-title">
                    <h3 class="fw-bold m-0">Role Details</h3>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-10">
                    <label class="form-label required">Role Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter role name" value="{{ old('name') }}" required>
                    <div class="form-text">Enter a unique role name</div>
                </div>
            </div>
        </div>

        @include('users::roles.partials.permissions-table', ['permissions' => $permissions, 'rolePermissions' => []])
        
        <div class="card mt-5">
             <div class="card-footer d-flex justify-content-end py-6 px-9">
                <a href="{{ route('users.roles.index') }}" class="btn btn-light btn-active-light-primary me-2">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    {!! getIcon('check', 'fs-2') !!}
                    Create Role
                </button>
            </div>
        </div>
    </form>

</x-default-layout>
