<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'nisn',
        'id_kelas', // Disesuaikan dengan nama kolom di database Anda
        'jurusan',
        'tahun_masuk'
    ];

    /**
     * Mendapatkan data user yang terkait dengan siswa ini.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mendapatkan data kelas utama (homeroom) dari siswa ini.
     * Relasi ini menggunakan foreign key 'id_kelas' di tabel students.
     */
    public function class()
    {
        // Menggunakan 'ClassModel' sesuai kode Anda, pastikan nama modelnya benar.
        // Jika nama model Anda adalah 'Class', ganti 'ClassModel' menjadi 'Class'.
        // Foreign key diubah menjadi 'id_kelas' agar konsisten.
        return $this->belongsTo(ClassModel::class, 'id_kelas');
    }

    /**
     * Mendapatkan semua kelas yang diikuti oleh siswa ini (relasi many-to-many).
     * Ini mungkin digunakan untuk pendaftaran mata pelajaran atau kelas tambahan.
     */
    public function classes()
    {
        // Relasi ini diasumsikan masih relevan untuk fungsionalitas lain.
        return $this->belongsToMany(ClassModel::class, 'class_student', 'student_id', 'class_id');
    }

    public function points()
    {
        return $this->hasMany(StudentPoint::class, 'student_id');
    }

    public function activities()
    {
        return $this->hasMany(Activity::class, 'student_id');
    }

    public function groups()
    {
        return $this->belongsToMany(Group::class, 'group_student');
    }

    public function groupSubmissions()
    {
        return $this->belongsToMany(StudentAssignment::class, 'submission_student', 'student_id', 'student_assignment_id');
    }

// Di dalam file app/Models/Student.php

public function badges()
{
    // Hapus baris ->withTimestamps()
    return $this->belongsToMany(Badge::class, 'student_badges', 'student_id', 'badge_id')
                ->withPivot('class_id', 'awarded_at');
}

}
