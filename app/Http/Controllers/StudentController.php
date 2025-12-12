<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // READ: Display a listing of students.
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    // CREATE: Show the form for creating a new student.
    public function create()
    {
        return view('students.create');
    }

    // STORE: Store a newly created student in storage.
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students',
            'phone_number' => 'nullable|string|max:20',
            'roll_number' => 'required|string|max:20|unique:students',
            'program' => 'required|string|max:100',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')->with('status', 'Student added successfully!');
    }

    // The rest of the methods (show, edit, update, destroy) can be left as is or omitted for this lab's basic requirement.
}