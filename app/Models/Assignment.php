<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = [
        'class_id',
        'teacher_id',
        'title',
        'description',
        'type',
        'due_date',
        'total_points',
        'is_group_assignment'
    ];

    protected $casts = [
        'due_date' => 'datetime'
    ];

    public function class()
    {
        return $this->belongsTo(ClassModel::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function submissions()
    {
        return $this->hasMany(StudentAssignment::class);
    }

    public function isSubmittedByStudent($studentId)
    {
        return $this->submissions()->where('student_id', $studentId)->exists();
    }

    public function quizQuestions()
    {
        return $this->hasMany(QuizQuestion::class);
    }

}