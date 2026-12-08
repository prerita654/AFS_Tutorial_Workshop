
<!DOCTYPE html>
<html>
<head>
    <title>Create Course</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

@include('components.navbar')

<h1>Create New Course</h1>

@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif

<form action="{{ route('courses.store') }}" method="POST">
    <input type="hidden" name="is_active" value="0">

    @csrf

    <label>Course Name:</label>
    <input type="text" name="name" value="{{ old('name') }}" required>
    <br><br>

    <label>Course Code:</label>
    <input type="text" name="code" value="{{ old('code') }}" required>
    <br><br>

    <label>Description:</label>
    <textarea name="description">{{ old('description') }}</textarea>
    <br><br>

    <label>Duration:</label>
    <input type="number" name="duration" value="{{ old('duration') }}" required>
    <br><br>

    <label>Fee:</label>
    <input type="number" name="fee" value="{{ old('fee') }}" required>
    <br><br>

    <label>Difficulty:</label>
    <input type="text" name="difficulty" value="{{ old('difficulty') }}">
    <br><br>

    <label>
        <input type="checkbox" name="is_active" value="1" checked>
        Active
    </label>
    <br><br>

    <button type="submit">Save Course</button>

</form>

</body>
</html>
