<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = [
        'title',
        'description',
        'class_id',
        'teacher_id',
        'file_path',
        'file_type'
    ];

    // Relasi ke kelas
    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    // Relasi ke guru
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    // Tambahkan relasi ini di ClassModel
  
}