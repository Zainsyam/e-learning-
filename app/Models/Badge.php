<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
    protected $fillable = ['name', 'description', 'image_path', 'criteria_type', 'criteria_value'];

// Di dalam app/Models/Badge.php
// Di dalam file app/Models/Badge.php

public function students()
{
    // Pastikan relasi ini mengarah ke model User atau Student yang benar
    return $this->belongsToMany(User::class, 'student_badges', 'badge_id', 'student_id')
                ->withPivot('class_id', 'awarded_at')
                ->withCasts([
                    'awarded_at' => 'datetime', // <-- BARIS INI PENTING
                ]);
}
}