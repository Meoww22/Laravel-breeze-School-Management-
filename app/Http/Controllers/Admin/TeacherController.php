<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $teachers = Teacher::when($request->search, function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('subject', 'like', '%' . $request->search . '%');
        })->latest()->get();

        return view('admin.teachers', compact('teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:teachers,email',
            'subject'    => 'required|string|max:100',
            'experience' => 'required|integer|min:0|max:50',
            'status'     => 'required|in:active,inactive',
        ]);

        Teacher::create($request->all());

        return redirect()->back()->with('success', 'Teacher added successfully');
    }

    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:teachers,email,' . $teacher->id,
            'subject'    => 'required|string|max:100',
            'experience' => 'required|integer|min:0|max:50',
            'status'     => 'required|in:active,inactive',
        ]);

        $teacher->update($request->all());

        return redirect()->back()->with('success', 'Teacher updated successfully');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return redirect()->back()->with('success', 'Teacher deleted successfully');
    }
}
