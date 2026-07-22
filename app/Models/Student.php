<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Attendance;
use Carbon\Carbon;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'grade',
        'class',
        'status',
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function isPresentToday()
{
    return $this->attendances()
        ->whereDate('date', Carbon::today())
        ->where('status', 'present')
        ->exists();
}

    public function attendancePercentage(): float
    {
        $total = $this->attendances()->count();
        if ($total === 0) return 0;

        $present = $this->attendances()
            ->where('status', 'present')
            ->count();

        return round(($present / $total) * 100, 1);
    }
}
