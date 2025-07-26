<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'address', 'role', 'foto'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    // Relasi ke teacher
    public function teacher()
    {
        return $this->hasOne(Teacher::class);
    }

    // Relasi ke student
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    // Cek role
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isTeacher()
    {
        return $this->role === 'teacher';
    }

    public function isStudent()
    {
        return $this->role === 'student';
    }

public function activities()
{
    return $this->hasMany(Activity::class, 'student_id');
}

public function getPoints(int $classId): int
{
    // Pastikan user ini adalah seorang siswa
    if ($this->student) {
        // Cari record poin dari tabel student_points melalui relasi di model Student
        $pointRecord = $this->student->points()->where('class_id', $classId)->first();
        return $pointRecord ? $pointRecord->points : 0;
    }

    return 0; // Jika bukan siswa, tidak punya poin
}
public function badges()
{
    return $this->belongsToMany(Badge::class, 'student_badges', 'student_id', 'badge_id')
                ->withPivot('class_id', 'awarded_at');
}

public function getBadges($classId)
{
    return $this->badges()->wherePivot('class_id', $classId)->get();
}


    public function getRank($classId)
{
    return LeaderboardViewModel::getStudentRank($this, $classId);
}
}