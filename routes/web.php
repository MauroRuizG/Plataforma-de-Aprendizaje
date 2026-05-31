<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    // Rutas de Cursos
    Route::post('courses/{course}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
    Route::post('courses/{course}/disenroll', [CourseController::class, 'disenroll'])->name('courses.disenroll');
    Route::get('courses/{course}/students', [CourseController::class, 'students'])->name('courses.students');
    Route::delete('courses/{course}/students/{student}', [CourseController::class, 'removeStudent'])->name('courses.remove_student');
    Route::post('courses/{course}/students/{student}/certify', [CourseController::class, 'certify'])->name('courses.certify');
    Route::get('courses/{course}/students/{student}/certificate', [CourseController::class, 'certificate'])->name('courses.certificate');
    Route::resource('courses', CourseController::class);

    // Rutas de "Mis Cursos" (para Alumnos)
    Route::get('my-courses', [App\Http\Controllers\MyCoursesController::class, 'index'])->name('my-courses.index');
    Route::get('my-courses/{course}', [App\Http\Controllers\MyCoursesController::class, 'show'])->name('my-courses.show');

    // Rutas de Avisos (para Docentes / Admins)
    Route::post('courses/{course}/announcements', [App\Http\Controllers\AnnouncementController::class, 'store'])->name('announcements.store');
    Route::delete('announcements/{announcement}', [App\Http\Controllers\AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    // Rutas de Notificaciones (General)
    Route::get('notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{notification}/read', [App\Http\Controllers\NotificationController::class, 'read'])->name('notifications.read');
    Route::post('notifications/read-all', [App\Http\Controllers\NotificationController::class, 'readAll'])->name('notifications.read_all');

    // Rutas de Usuarios (Administrador solamente)
    Route::resource('users', UserController::class)->middleware('role:admin');
});

require __DIR__.'/settings.php';
