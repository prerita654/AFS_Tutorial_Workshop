<form id="delete-confirmation">

    @csrf

    <p>Are you sure you want to delete this course?</p>

    <div>
        <strong>Course:</strong>
        {{ $course->name }}
    </div>

    <p>This action cannot be undone.</p>

    <button
        type="button"
        id="delete-button"
        data-id="{{ $course->id }}"
        data-confirm-delete>
        Yes, Delete
    </button>

    <button type="button" data-modal-close>
        Cancel
    </button>

</form>