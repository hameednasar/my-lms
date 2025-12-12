<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // 1. READ: Display a listing of the resource.
    public function index()
    {
        $courses = Course::all();
        return view('courses.index', compact('courses'));
    }

    // 2. CREATE: Show the form for creating a new resource.
    public function create()
    {
        return view('courses.create');
    }

    // 3. STORE: Store a newly created resource in storage.
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'title' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:courses', // Must be unique
            'instructor' => 'required|string|max:255',
            'credits' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        // Create the course record
        Course::create($request->all());

        return redirect()->route('courses.index')->with('status', 'Course created successfully!');
    }

    // ... (show() method is usually left blank for resource controller basic CRUD)

    // 4. EDIT: Show the form for editing the specified resource.
    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    // 5. UPDATE: Update the specified resource in storage.
    public function update(Request $request, Course $course)
    {
        // Validation (code unique check must ignore the current course ID)
        $request->validate([
            'title' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:courses,code,' . $course->id,
            'instructor' => 'required|string|max:255',
            'credits' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $course->update($request->all());

        return redirect()->route('courses.index')->with('status', 'Course updated successfully!');
    }

    // 6. DELETE: Remove the specified resource from storage.
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('courses.index')->with('status', 'Course deleted successfully!');
    }
}