
<!DOCTYPE html>
<html>
<head>
    <title>Students Management</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

@include('components.navbar')

<div class="container">

    <h1>Students Management</h1>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('students.create') }}" class="add-button">
        + Add New Student
    </a>

    <h2>Search Students</h2>

    <input
        type="text"
        id="student-search"
        placeholder="Search by name, email or phone..."
    >

    <p id="student-status">Loading students...</p>

    <div class="table-wrapper">
        <table
            id="students-table"
            data-url="{{ route('students.data') }}"
        >
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Date of Birth</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td colspan="6">Loading students...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <button type="button" id="student-prev" disabled>
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button type="button" id="student-next" disabled>
            Next
        </button>
    </div>

</div>

</body>
</html>

