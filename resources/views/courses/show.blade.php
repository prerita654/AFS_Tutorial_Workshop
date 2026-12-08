
<!DOCTYPE html>
<html>
<head>
    <title>Course Details</title>
</head>
<body>

@include('components.navbar')

<h1>Course Details</h1>

<p>Name: {{ $course->name }}</p>
<p>Code: {{ $course->code }}</p>
<p>Description: {{ $course->description }}</p>
<p>Duration: {{ $course->duration }}</p>
<p>Fee: {{ $course->fee }}</p>
<p>Difficulty: {{ $course->difficulty }}</p>
<p>Active: {{ $course->is_active ? 'Yes' : 'No' }}</p>

<a href="{{ route('courses.index') }}">Back to Courses</a>

</body>
</html>
