
<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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

<h2>Fetch API Practice</h2>

<button type="button" id="fetch-get">
    Test GET Request
</button>

<button type="button" id="fetch-post">
    Test POST Request
</button>

<pre id="fetch-output"></pre>

<h2>Search Courses</h2>

<input
    type="text"
    id="search"
    placeholder="Search by course name or code..."
>

<p id="course-search-status"></p>

<table id="courses-table"
       data-admin="{{ auth()->user()->role === 'admin' ? '1' : '0' }}"
       data-index-url="{{ route('courses.index') }}"
       data-search-url="{{ route('courses.search') }}"
       data-courses-url="{{ url('/courses') }}">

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
            <tr data-course-id="{{ $course->id }}">
                <td>{{ $course->id }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->code }}</td>
                <td>{{ $course->duration }}</td>
                <td>{{ $course->fee }}</td>
                <td>{{ $course->difficulty }}</td>

                <td>
                    <a href="{{ route('courses.show', $course) }}">
                        View
                    </a>

                    @if(auth()->user()->role === 'admin')
                        |
                        <a href="{{ route('courses.edit', $course) }}">
                            Edit
                        </a>

                        <button
                            type="button"
                            data-open-delete
                            data-id="{{ $course->id }}">
                            Delete
                        </button>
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

<div id="course-modal" class="modal-overlay">

    <div class="modal-box">

        <div class="modal-header">
            <h2>Confirm Deletion?</h2>

            <button type="button" data-modal-close>
                X
            </button>
        </div>

        <div class="modal-body" id="modal-body">
            Loading...
        </div>

    </div>

</div>

</body>
</html>
