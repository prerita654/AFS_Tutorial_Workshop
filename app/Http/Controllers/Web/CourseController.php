<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // Display courses and search courses
    public function index(Request $request)
    {
        $query = Course::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('code', 'like', '%' . $search . '%');
            });
        }

        $courses = $query->latest()->get();

        if ($request->ajax()) {
            return response()->json(
                $courses->map(function ($course) {
                    return [
                        'id' => $course->id,
                        'name' => $course->name,
                        'code' => $course->code,
                        'duration' => $course->duration,
                        'fee' => $course->fee,
                        'difficulty' => $course->difficulty,
                    ];
                })
            );
        }

        return view('courses.index', compact('courses'));
    }


public function search(Request $request)
{
    $search = $request->input('search', '');

    $courses = Course::query()
        ->where(function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%");
        })
        ->latest()
        ->get();

    return response()->json(
        $courses->map(function ($course) {
            return [
                'id' => $course->id,
                'name' => $course->name,
                'code' => $course->code,
                'duration' => $course->duration,
                'fee' => $course->fee,
                'difficulty' => $course->difficulty,
            ];
        })
    );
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

    // Return delete confirmation partial - Admin only
    public function delete(Course $course)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        return view(
            'courses.partials.delete-confirmation',
            compact('course')
        );
    }

    // Delete course - Admin only
    public function destroy(Request $request, Course $course)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $course->delete();

        if ($request->ajax()) {
            return response()->noContent();
        }

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}