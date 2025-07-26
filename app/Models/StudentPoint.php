<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPoint extends Model
{
    protected $fillable = ['student_id', 'class_id', 'points', 'level'];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public static function calculateLevel($points)
    {
        return (int) min(10, max(1, floor($points / 100) + 1));
    }

  
}