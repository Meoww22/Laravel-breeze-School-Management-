<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;

class StaffTeacherController extends Controller
{
    public function index(Request $request)
    {
        // Only search and view
        $teachers = Teacher::when($request->search, function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('subject', 'like', '%' . $request->search . '%');
        })->latest()->get();

        return view('staff.teachers', compact('teachers'));
    }
}
