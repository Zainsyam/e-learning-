<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentAssignment extends Model
{
    protected $fillable = [
        'assignment_id',
        'student_id',
        'answer',
        'file_path',
        'score',
        'submitted_at'
    ];

    protected $casts = [
        'submitted_at' => 'datetime'
    ];

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function quizAnswers()
    {
        return $this->hasMany(QuizAnswer::class);
    }

    public function calculateScore()
    {
        if ($this->assignment->type !== 'quiz') return null;
        
        $correctAnswers = $this->quizAnswers()->where('is_correct', true)->count();
        $totalQuestions = $this->assignment->quizQuestions()->count();
        
        return $totalQuestions > 0 
            ? round(($correctAnswers / $totalQuestions) * $this->assignment->total_points, 2)
            : 0;
    }

    public function members()
    {
        return $this->belongsToMany(Student::class, 'submission_student', 'student_assignment_id', 'student_id');
    }
}