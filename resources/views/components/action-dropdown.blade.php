<div class="dropdown">
    <button class="btn btn-sm btn-light border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        &#8942;
    </button>

    <ul class="dropdown-menu dropdown-menu-end">
        <li><a class="dropdown-item" href="{{ $show ?? '#!' }}"> View</a></li>
        <li><a class="dropdown-item" href="{{ $edit }}">Edit</a></li>
        <li>
            <form action="{{ $delete }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this item?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="dropdown-item text-danger">Delete</button>
            </form>
        </li>
    </ul>
</div>


