
<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

@include('components.navbar')

<h1>Courses Management</h1>

@if(session('success'))
    <div class="success">
        {{ session('success') }}
    </div>
@endif

@if(auth()->user()->role === 'admin')
    <a href="{{ route('courses.create') }}" class="add-button">
        + Add New Course
    </a>
@endif


<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Course Name</th>
            <th>Code</th>
            <th>Duration</th>
            <th>Fee</th>
            <th>Difficulty</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->code }}</td>
                <td>{{ $course->duration }}</td>
                <td>{{ $course->fee }}</td>
                <td>{{ $course->difficulty }}</td>

                <td>
    <a href="{{ route('courses.show', $course) }}">View</a>

    @if(auth()->user()->role === 'admin')
        |
        <a href="{{ route('courses.edit', $course) }}">Edit</a>

        <form class="action-form"
              action="{{ route('courses.destroy', $course) }}"
              method="POST"
              onsubmit="return confirm('Are you sure?')">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    @endif
</td>
            </tr>

        @empty
            <tr>
                <td colspan="7">No courses available.</td>
            </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>
