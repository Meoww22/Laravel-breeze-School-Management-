<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Http\Request;

class StaffAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date  = $request->date ?? now()->toDateString();
        $class = $request->class ?? 'A';
        $grade = $request->grade ?? 10;

        $students = Student::where('grade', $grade)
            ->where('class', $class)
            ->orderBy('name')
            ->get();

        $attendance = Attendance::where('date', $date)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');

        $presentCount = $attendance->where('status', 'present')->count();
        $total = $students->count();
        $percentage = $total ? round(($presentCount / $total) * 100, 1) : 0;

        return view('staff.attendance', compact(
            'students',
            'attendance',
            'date',
            'grade',
            'class',
            'presentCount',
            'total',
            'percentage'
        ));
    }
}
