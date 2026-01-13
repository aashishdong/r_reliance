@props(['update' => false])

<div class="card mb-3">
    <div class="card-header">
        <h5 class="card-title mb-0">Actions</h5>
    </div>
    <div class="card-body">
        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> {{ $update ? 'Update' : 'Save' }}</button>
            <a href="{{ url()->previous() }}" class="btn btn-light"><i class="bx bx-x"></i> Cancel</a>
        </div>
    </div>
</div>
