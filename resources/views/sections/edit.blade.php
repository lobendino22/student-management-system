<x-layout >


@section('content')
<h2>Edit Section</h2>

<form action="{{ route('sections.update', $section) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Section Name</label>
        <input type="text" name="name" class="form-control" value="{{ $section->name }}" required>
    </div>
    <div class="mb-3">
        <label>Class</label>
        <select name="class_room_id" class="form-control" required>
            @foreach($classes as $class)
                <option value="{{ $class->id }}" @selected($class->id == $section->class_room_id)>
                    {{ $class->name }}
                </option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-success">Update</button>
</form>
</x-layout >

