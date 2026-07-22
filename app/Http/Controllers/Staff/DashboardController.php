<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\ClassRoom;
use App\Models\Attendance;
use App\Models\Activity;

class DashboardController extends Controller
{
    public function index()
    {
        $attendanceAvg = Attendance::count() > 0
            ? round(
                (Attendance::where('status', 'present')->count() / Attendance::count()) * 100,
                1
            )
            : 0;

        return view('staff.dashboard', [
            'totalStudents'    => Student::count(),
            'totalTeachers'    => Teacher::count(),
            'activeClasses'    => ClassRoom::where('status', 'active')->count(),
            'attendanceAvg'    => $attendanceAvg,
            'enrollmentData'   => Student::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
                                          ->groupBy('month')
                                          ->pluck('total'),
            'recentActivities' => Activity::latest()->take(10)->get(),
        ]);
    }
}
