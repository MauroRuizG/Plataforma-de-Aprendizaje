<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class MyCoursesController extends Controller
{
    /**
     * Listar los cursos en los que el alumno está inscrito.
     */
    public function index()
    {
        $user = auth()->user();

        // Si es docente, no tiene inscripciones, lo redirigimos a sus cursos impartidos
        if ($user->isDocente()) {
            return redirect()->route('courses.index');
        }

        // Obtener cursos inscritos
        $courses = $user->coursesEnrolled()->with('teacher')->get();

        return view('my_courses.index', compact('courses'));
    }

    /**
     * Detalle del curso para el alumno (tablón de avisos, horario, salón, etc.)
     */
    public function show(Course $course)
    {
        $user = auth()->user();

        // Validar que esté inscrito (excepto si es administrador)
        $isEnrolled = $user->coursesEnrolled()->where('course_id', $course->id)->exists();
        $isAdmin = $user->isAdmin();

        if (!$isEnrolled && !$isAdmin) {
            abort(403, 'No estás inscrito en este curso presencial.');
        }

        // Obtener datos del pivote para ver si está completado/acreditado
        $enrollment = $user->coursesEnrolled()->where('course_id', $course->id)->first();

        // Cargar avisos del curso
        $announcements = $course->announcements()->orderBy('created_at', 'desc')->get();

        return view('my_courses.show', compact('course', 'announcements', 'enrollment'));
    }
}
