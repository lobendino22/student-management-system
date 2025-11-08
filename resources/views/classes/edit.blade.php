<x-layout >

@section('content')
<h2>Edit Class</h2>

<form action="{{ route('classes.update', $class) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Class Name</label>
        <input type="text" name="name" class="form-control" value="{{ $class->name }}" required>
    </div>
    <button class="btn btn-success">Update</button>
</form>
</x-layout >
