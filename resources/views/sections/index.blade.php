<x-layout >


@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Sections</h2>
    <a href="{{ route('sections.create') }}" class="btn btn-primary">Add Section</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <tr>
        <th>Name</th>
        <th>Class</th>
        <th>Action</th>
    </tr>
    @foreach($sections as $section)
    <tr>
        <td>{{ $section->name }}</td>
        <td>{{ $section->classRoom->name }}</td>
        <td>
            <a href="{{ route('sections.edit', $section) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('sections.destroy', $section) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this section?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
</x-layout >

