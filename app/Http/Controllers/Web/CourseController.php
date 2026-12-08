<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    // Display courses
    public function index(Request $request)
    {
        $courses = Course::latest()->get();

        return view('courses.index', compact('courses'));
    }

    // Show create form - Admin only
    public function create()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('courses.create');
    }

    // Store course - Admin only
    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:courses,code',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'nullable|string|max:100',
            'is_active' => 'sometimes|boolean',
        ]);

        $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    // View course - All logged-in users
    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    // Edit course - Admin only
    public function edit(Course $course)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('courses.edit', compact('course'));
    }

    // Update course - Admin only
    public function update(Request $request, Course $course)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:courses,code,' . $course->id,
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'nullable|string|max:100',
            'is_active' => 'sometimes|boolean',
        ]);

        $course->update($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    // Delete course - Admin only
    public function destroy(Course $course)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}