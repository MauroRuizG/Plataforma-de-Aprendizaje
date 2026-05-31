<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Cualquier usuario autenticado puede ver el listado de cursos
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Course $course): bool
    {
        return true; // Cualquier usuario autenticado puede ver un curso específico
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isDocente() || $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Course $course): bool
    {
        return $user->isAdmin() || ($user->isDocente() && $course->teacher_id === $user->id);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Course $course): bool
    {
        return $user->isAdmin() || ($user->isDocente() && $course->teacher_id === $user->id);
    }

    /**
     * Determine whether the user can enroll in the course.
     */
    public function enroll(User $user, Course $course): bool
    {
        return $user->isAlumno();
    }

    /**
     * Determine whether the user can disenroll from the course.
     */
    public function disenroll(User $user, Course $course): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view or manage students in the course.
     */
    public function manageStudents(User $user, Course $course): bool
    {
        return $user->isAdmin() || ($user->isDocente() && $course->teacher_id === $user->id);
    }
}
