<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAnswer extends Model
{
    protected $fillable = [
        'student_assignment_id',
        'question_id',
        'answer',
        'is_correct'
    ];

    public function studentAssignment()
    {
        return $this->belongsTo(StudentAssignment::class);
    }

    public function question()
    {
        return $this->belongsTo(QuizQuestion::class);
    }
}