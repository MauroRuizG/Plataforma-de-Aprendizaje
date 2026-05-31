<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    /**
     * Mostrar listado de cursos según el rol.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            // Admin ve todos los cursos
            $courses = Course::with('teacher')->get();
        } elseif ($user->isDocente()) {
            // Docente ve sus propios cursos
            $courses = Course::where('teacher_id', $user->id)->with('teacher')->get();
        } else {
            // Alumno ve todos los cursos para poder inscribirse
            $courses = Course::with('teacher', 'students')->get();
        }

        return view('courses.index', compact('courses'));
    }

    /**
     * Mostrar formulario de creación.
     */
    public function create()
    {
        Gate::authorize('create', Course::class);

        // Si es admin, necesitamos enviarle la lista de docentes para que asigne uno
        $teachers = auth()->user()->isAdmin()
            ? User::where('role', 'docente')->get()
            : collect([]);

        return view('courses.create', compact('teachers'));
    }

    /**
     * Almacenar un curso nuevo.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Course::class);

        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'schedule' => 'required|string|max:255',
            'location' => 'required|string|max:255',
        ];

        // Validar docente si es admin
        if (auth()->user()->isAdmin()) {
            $rules['teacher_id'] = 'required|exists:users,id,role,docente';
        }

        $validated = $request->validate($rules);

        // Si no es admin, el docente creador es el autenticado
        if (!auth()->user()->isAdmin()) {
            $validated['teacher_id'] = auth()->id();
        }

        Course::create($validated);

        return redirect()->route('courses.index')->with('success', 'Curso creado exitosamente.');
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit(Course $course)
    {
        Gate::authorize('update', $course);

        $teachers = auth()->user()->isAdmin()
            ? User::where('role', 'docente')->get()
            : collect([]);

        return view('courses.edit', compact('course', 'teachers'));
    }

    /**
     * Actualizar curso existente.
     */
    public function update(Request $request, Course $course)
    {
        Gate::authorize('update', $course);

        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'schedule' => 'required|string|max:255',
            'location' => 'required|string|max:255',
        ];

        if (auth()->user()->isAdmin()) {
            $rules['teacher_id'] = 'required|exists:users,id,role,docente';
        }

        $validated = $request->validate($rules);

        $course->update($validated);

        return redirect()->route('courses.index')->with('success', 'Curso actualizado exitosamente.');
    }

    /**
     * Eliminar un curso.
     */
    public function destroy(Course $course)
    {
        Gate::authorize('delete', $course);

        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Curso eliminado exitosamente.');
    }

    /**
     * Inscribirse a un curso (Alumnos).
     */
    public function enroll(Course $course)
    {
        Gate::authorize('enroll', $course);

        $user = auth()->user();

        // Verificar si ya está inscrito
        if ($user->coursesEnrolled()->where('course_id', $course->id)->exists()) {
            return redirect()->back()->with('error', 'Ya estás inscrito en este curso.');
        }

        $user->coursesEnrolled()->attach($course->id);

        return redirect()->route('courses.index')->with('success', 'Te has inscrito al curso exitosamente.');
    }

    /**
     * Darse de baja de un curso (Alumnos).
     */
    public function disenroll(Course $course)
    {
        Gate::authorize('disenroll', $course);

        $user = auth()->user();

        $user->coursesEnrolled()->detach($course->id);

        return redirect()->route('courses.index')->with('success', 'Te has dado de baja del curso exitosamente.');
    }

    /**
     * Listar estudiantes inscritos en un curso (Docentes / Admins).
     */
    public function students(Course $course)
    {
        Gate::authorize('manageStudents', $course);

        $students = $course->students()->get();

        return view('courses.students', compact('course', 'students'));
    }

    /**
     * Remover a un estudiante del curso (Docentes / Admins).
     */
    public function removeStudent(Course $course, User $student)
    {
        Gate::authorize('manageStudents', $course);

        $course->students()->detach($student->id);

        return redirect()->back()->with('success', 'El estudiante ha sido dado de baja del curso.');
    }

    /**
     * Emitir certificado a un alumno (Docentes / Admins).
     */
    public function certify(Course $course, User $student)
    {
        Gate::authorize('manageStudents', $course);

        $course->students()->updateExistingPivot($student->id, [
            'completed' => true,
            'certified_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Certificado emitido exitosamente para ' . $student->name);
    }

    /**
     * Visualizar el certificado para impresión (Alumnos / Docentes / Admins).
     */
    public function certificate(Course $course, User $student)
    {
        $user = auth()->user();

        // Validar acceso: el propio alumno (si completó el curso), el profesor del curso o el admin
        $isOwnStudent = $user->id === $student->id;
        $isTeacher = $user->id === $course->teacher_id;
        $isAdmin = $user->isAdmin();

        if (!$isOwnStudent && !$isTeacher && !$isAdmin) {
            abort(403, 'No tienes permiso para ver este certificado.');
        }

        // Obtener la inscripción para comprobar que esté completado
        $enrollment = $course->students()->where('student_id', $student->id)->first();

        if (!$enrollment || !$enrollment->pivot->completed) {
            abort(404, 'Este estudiante no cuenta con un certificado para este curso.');
        }

        return view('courses.certificate', compact('course', 'student', 'enrollment'));
    }
}
