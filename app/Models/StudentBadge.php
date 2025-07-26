<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentBadge extends Model
{
    protected $table = 'student_badges';
    
    protected $fillable = ['student_id', 'badge_id', 'class_id'];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function badge()
    {
        return $this->belongsTo(Badge::class);
    }

    public function class()
    {
        return $this->belongsTo(ClassModel::class);
    }
}