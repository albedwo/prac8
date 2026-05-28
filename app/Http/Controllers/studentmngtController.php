<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class studentmngtController extends Controller
{
    public function index () {
        $students = Student::all();
        return view ('student.index',compact('students'));
    }

    public function create () {
        return view ('student.create');
    }

    public function store (Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email',
            'age' => 'required|integer',
        ]);

        Student::create($request->all());
        return redirect()->route('students.index')->with('success', 'Student created successfully.');
    }


    public function edit ($id) {
        $student = Student::findOrFail($id);
        return view ('student.edit',compact('student'));
    }

    public function update (Request $request, $id) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email,' . $id,
            'age' => 'required|integer',
        ]);

        $student = Student::findOrFail($id);
        $student->update($request->all());
        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy ($id) {
        $student = Student::findOrFail($id);
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}
