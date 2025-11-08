<x-layout >


@section('content')
<h2>Add Section</h2>

<form action="{{ route('sections.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Section Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Class</label>
        <select name="class_room_id" class="form-control" required>
            <option value="">-- Select Class --</option>
            @foreach($classes as $class)
                <option value="{{ $class->id }}">{{ $class->name }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-success">Save</button>
</form>
</x-layout >

