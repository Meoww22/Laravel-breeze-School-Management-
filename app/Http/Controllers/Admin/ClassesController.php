<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use Illuminate\Http\Request;

class ClassesController extends Controller
{
    public function index()
    {
        $classRooms = ClassRoom::orderBy('name', 'asc')->get();
        return view('admin.classes', compact('classRooms'));
    }

    public function store(Request $request)
    {
        ClassRoom::create($request->all());

        return back()->with('success', 'Class added successfully');
    }

    public function update(Request $request, $id)
{
    $class = ClassRoom::findOrFail($id);

    $class->update([
        'name'     => $request->name,
        'grade'    => $request->grade,
        'section'  => $request->section,
        'teacher'  => $request->teacher,
        'schedule' => $request->schedule,
    ]);

    return redirect()->back()->with('success', 'Class updated successfully');
}


    public function destroy($id)
    {
        ClassRoom::findOrFail($id)->delete();

        return back()->with('success', 'Class deleted successfully');
    }
}
