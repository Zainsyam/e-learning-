<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'student_activities'; // Sesuaikan jika nama tabel Anda berbeda

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'student_id',
        'class_id',
        'activity_type',
        'description',
        'points',
    ];

    /**
     * Mendapatkan data siswa yang memiliki aktivitas ini.
     */
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    /**
     * Mendapatkan data kelas tempat aktivitas ini terjadi.
     */
    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }
}

