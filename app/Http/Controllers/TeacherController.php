<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    // READ: Display a listing of teachers.
    public function index()
    {
        $teachers = Teacher::all();
        return view('teachers.index', compact('teachers'));
    }

    // CREATE: Show the form for creating a new teacher.
    public function create()
    {
        return view('teachers.create');
    }

    // STORE: Store a newly created teacher in storage.
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers',
            'phone_number' => 'nullable|string|max:20',
            'department' => 'required|string|max:100',
        ]);

        Teacher::create($request->all());

        return redirect()->route('teachers.index')->with('status', 'Teacher added successfully!');
    }

    // The rest of the methods (show, edit, update, destroy) can be left as is or omitted for this lab's basic requirement.
}