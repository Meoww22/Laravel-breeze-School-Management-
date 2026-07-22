<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\ClassRoom;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date ?? now()->toDateString();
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

        return view('admin.attendance', compact(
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

    public function store(Request $request)
    {
       foreach ($request->attendance ?? [] as $studentId => $value) {
    Attendance::updateOrCreate(
        [
            'student_id' => $studentId,
            'date' => $request->date,
        ],
        [
            'status' => $value == 1 ? 'present' : 'absent',
        ]
    );
}

// absent students
Attendance::where('date', $request->date)
    ->whereNotIn('student_id', array_keys($request->attendance ?? []))
    ->update(['status' => 'absent']);

return redirect()->back()->with('success', 'Attendance saved successfully');

    }
}
