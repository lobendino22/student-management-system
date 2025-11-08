<x-layout >

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Classes</h2>
    <a href="{{ route('classes.create') }}" class="btn btn-primary">Add Class</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <tr>
        <th>Name</th>
        <th>Action</th>
    </tr>
    @foreach($classes as $class)
    <tr>
        <td>{{ $class->name }}</td>
        <td>
            <a href="{{ route('classes.edit', $class) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('classes.destroy', $class) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this class?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
</x-layout >
