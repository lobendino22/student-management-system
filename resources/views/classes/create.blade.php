<x-layout >

@section('content')
<h2>Add Class</h2>

<form action="{{ route('classes.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Class Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <button class="btn btn-success">Save</button>
</form>
</x-layout >
