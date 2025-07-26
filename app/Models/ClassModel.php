<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model
{
    use HasFactory;

    protected $table = 'classes';
    protected $fillable = ['name', 'description', 'teacher_id', 'code'];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($class) {
            $class->code = strtoupper(substr(md5(uniqid()), 0, 8));
        });
    }


    /**
     * Get the teacher that owns the class.
     */
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Get all of the students for the class.
     * INI BAGIAN YANG DIPERBAIKI: Mengubah relasi menjadi hasMany ke model Student.
     */
   public function students()
{
    return $this->hasMany(Student::class, 'id_kelas');
}
    /**
     * Get all of the materials for the class.
     */
    public function materials()
    {
        return $this->hasMany(Material::class, 'class_id');
    }

    /**
     * Get all of the assignments for the class.
     */
    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'class_id');
    }

    /**
     * Get all of the discussions for the class.
     */
    public function discussions()
    {
        return $this->hasMany(Discussion::class, 'class_id');
    }

    public function groups()
    {
        return $this->hasMany(Group::class, 'class_id');
    }
}
