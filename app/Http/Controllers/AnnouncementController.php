<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Course;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AnnouncementController extends Controller
{
    /**
     * Crear un aviso en el curso y notificar a los alumnos inscritos.
     */
    public function store(Request $request, Course $course)
    {
        Gate::authorize('manageStudents', $course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $announcement = $course->announcements()->create([
            'title' => $validated['title'],
            'content' => $validated['content'],
        ]);

        // Notificar a todos los alumnos inscritos en el curso
        $students = $course->students()->get();
        foreach ($students as $student) {
            Notification::create([
                'user_id' => $student->id,
                'title' => 'Nuevo aviso en ' . $course->title,
                'message' => 'El profesor ' . auth()->user()->name . ' publicó: "' . $validated['title'] . '"',
                'link' => route('my-courses.show', $course->id),
                'read' => false,
            ]);
        }

        return redirect()->back()->with('success', 'Aviso publicado e inscrito en el panel de notificaciones de los alumnos.');
    }

    /**
     * Eliminar un aviso.
     */
    public function destroy(Announcement $announcement)
    {
        $course = $announcement->course;
        Gate::authorize('manageStudents', $course);

        $announcement->delete();

        return redirect()->back()->with('success', 'Aviso eliminado exitosamente.');
    }
}
