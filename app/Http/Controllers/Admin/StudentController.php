<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
{
    $students = Student::when($request->search, function ($query) use ($request) {
        $query->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('email', 'like', '%' . $request->search . '%');
    })->latest()->get();

    return view('admin.students', compact('students'));
}


    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'grade' => 'required|integer|min:1|max:12',
            'class' => 'required|string|max:10',
        ]);

        Student::create($request->all());

        return redirect()->back()->with('success', 'Student added successfully');
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'grade' => 'required|integer|min:1|max:12',
            'class' => 'required|string|max:10',
            'status'=> 'required|in:active,inactive',
        ]);

        $student->update($request->all());

        return redirect()->back()->with('success', 'Student updated successfully');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->back()->with('success', 'Student deleted successfully');
    }
}
