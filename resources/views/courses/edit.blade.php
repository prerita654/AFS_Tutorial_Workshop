
<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

@include('components.navbar')

<h1>Edit Course</h1>

@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif

<form action="{{ route('courses.update', $course) }}" method="POST">
    <input type="hidden" name="is_active" value="0">

    @csrf
    @method('PUT')

    <label>Course Name:</label>
    <input type="text" name="name"
           value="{{ old('name', $course->name) }}" required>
    <br><br>

    <label>Course Code:</label>
    <input type="text" name="code"
           value="{{ old('code', $course->code) }}" required>
    <br><br>

    <label>Description:</label>
    <textarea name="description">{{ old('description', $course->description) }}</textarea>
    <br><br>

    <label>Duration:</label>
    <input type="number" name="duration"
           value="{{ old('duration', $course->duration) }}" required>
    <br><br>

    <label>Fee:</label>
    <input type="number" name="fee"
           value="{{ old('fee', $course->fee) }}" required>
    <br><br>

    <label>Difficulty:</label>
    <input type="text" name="difficulty"
           value="{{ old('difficulty', $course->difficulty) }}">
    <br><br>

    <label>
        <input type="checkbox" name="is_active" value="1"
            {{ $course->is_active ? 'checked' : '' }}>
        Active
    </label>

    <br><br>

    <button type="submit">Update Course</button>

</form>

</body>
</html>
