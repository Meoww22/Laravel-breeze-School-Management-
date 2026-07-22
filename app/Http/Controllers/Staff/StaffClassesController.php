<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;

class StaffClassesController extends Controller
{
    public function index()
    {
        $classRooms = ClassRoom::orderBy('name', 'asc')->get();

        return view('staff.classes', compact('classRooms'));
    }
}
