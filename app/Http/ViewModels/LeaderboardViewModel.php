<?php

namespace App\Http\ViewModels;

use App\Models\ClassModel;
use App\Models\StudentPoint;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class LeaderboardViewModel
{
    public static function getLeaderboard(ClassModel $class)
    {
        return StudentPoint::with('student')
            ->where('class_id', $class->id)
            ->select([
                'student_id',
                'points',
                'level',
                DB::raw('RANK() OVER (ORDER BY points DESC) as rank')
            ])
            ->orderBy('points', 'DESC')
            ->paginate(10);
    }

    public static function getStudentRank(User $student, ClassModel $class)
    {
        return StudentPoint::where('class_id', $class->id)
            ->where('student_id', $student->id)
            ->select('student_id')
            ->selectRaw('RANK() OVER (ORDER BY points DESC) as rank')
            ->first();
    }
}
