<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'schedule',
        'location',
        'teacher_id',
    ];

    /**
     * El docente que imparte el curso.
     */
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Los estudiantes inscritos en el curso.
     */
    public function students()
    {
        return $this->belongsToMany(User::class, 'course_student', 'course_id', 'student_id')
            ->withPivot('completed', 'certified_at')
            ->withTimestamps();
    }

    /**
     * Los avisos publicados en este curso.
     */
    public function announcements()
    {
        return $this->hasMany(Announcement::class);
    }
}
