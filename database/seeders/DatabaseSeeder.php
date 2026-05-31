<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Crear Administrador por defecto
        User::factory()->create([
            'name' => 'Administrador del Sitio',
            'email' => 'admin@plataforma.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Crear Docentes (Profesores)
        $teachers = collect();
        
        $teachers->push(User::factory()->create([
            'name' => 'Prof. Carlos Mendoza',
            'email' => 'docente1@plataforma.com',
            'password' => Hash::make('password'),
            'role' => 'docente',
        ]));

        $teachers->push(User::factory()->create([
            'name' => 'Dra. Elena Rostova',
            'email' => 'docente2@plataforma.com',
            'password' => Hash::make('password'),
            'role' => 'docente',
        ]));

        $teachers->push(User::factory()->create([
            'name' => 'Mtro. Luis Gómez',
            'email' => 'docente3@plataforma.com',
            'password' => Hash::make('password'),
            'role' => 'docente',
        ]));

        // 3. Crear Alumnos
        $students = collect();

        // Alumno conocido para pruebas rápidas
        $students->push(User::factory()->create([
            'name' => 'Sofía Rodríguez',
            'email' => 'alumno1@plataforma.com',
            'password' => Hash::make('password'),
            'role' => 'alumno',
        ]));

        // 9 Alumnos más
        $moreStudents = User::factory(9)->create([
            'role' => 'alumno',
            'password' => Hash::make('password'), // Todos con la misma contraseña para probar fácil
        ]);
        
        foreach ($moreStudents as $student) {
            $students->push($student);
        }

        // 4. Crear Cursos y asignarlos a docentes de manera aleatoria
        $courses = collect();
        $courseData = [
            ['title' => 'Programación Web Avanzada', 'description' => 'Aprende Laravel, MVC, control de acceso con Gates/Policies, Blade y Tailwind CSS.'],
            ['title' => 'Bases de Datos II', 'description' => 'Optimización de consultas SQL, disparadores, procedimientos almacenados y diseño relacional complejo.'],
            ['title' => 'Estructuras de Datos', 'description' => 'Pilas, colas, listas enlazadas, árboles binarios y algoritmos de búsqueda y ordenación.'],
            ['title' => 'Inteligencia Artificial', 'description' => 'Introducción a redes neuronales, machine learning básico y procesamiento de lenguaje natural.'],
            ['title' => 'Diseño de Interfaces (UI/UX)', 'description' => 'Principios de usabilidad, diseño responsivo, prototipado formal y psicología del color.'],
            ['title' => 'Cálculo Multivariable', 'description' => 'Derivadas parciales, integrales múltiples, teoremas de Green, Stokes y divergencia en 3D.'],
        ];

        $schedules = [
            'Lunes y Miércoles 08:00 - 10:00',
            'Lunes y Miércoles 10:00 - 12:00',
            'Martes y Jueves 08:00 - 10:00',
            'Martes y Jueves 12:00 - 14:00',
            'Viernes 09:00 - 13:00',
            'Martes y Jueves 16:00 - 18:00',
        ];

        $classrooms = [
            'Aula 101, Edificio A',
            'Aula 102, Edificio A',
            'Aula 204, Edificio B',
            'Laboratorio de Cómputo 3, Edificio C',
            'Laboratorio de Cómputo 1, Edificio C',
            'Aula 302, Edificio B',
        ];

        foreach ($courseData as $index => $data) {
             $courses->push(Course::create([
                'title' => $data['title'],
                'description' => $data['description'],
                'schedule' => $schedules[$index],
                'location' => $classrooms[$index],
                'teacher_id' => $teachers->random()->id,
            ]));
        }

        // Crear avisos para todos los cursos de manera inicial
        foreach ($courses as $course) {
            $course->announcements()->create([
                'title' => 'Inicio de clases presenciales',
                'content' => 'Bienvenidos al curso presencial de ' . $course->title . '. Nos vemos en el ' . $course->location . ' en el horario establecido: ' . $course->schedule . '. Favor de traer su libreta y pluma.',
            ]);
            $course->announcements()->create([
                'title' => 'Criterios de Evaluación y Temario',
                'content' => "Los criterios de evaluación de esta materia presencial son:\n- 40% Proyecto Escrito Final\n- 40% Prácticas de Laboratorio\n- 20% Asistencia y Participación Escolar",
            ]);
        }

        // 5. Inscribir alumnos aleatoriamente en los cursos
        foreach ($students as $student) {
            // Cada estudiante se inscribe en 2 o 3 cursos aleatorios
            $randomCourses = $courses->random(rand(2, 3));
            foreach ($randomCourses as $idx => $course) {
                // Para Sofia Rodríguez, marcamos el primer curso como completado
                $isCompleted = ($student->email === 'alumno1@plataforma.com' && $idx === 0);
                
                $student->coursesEnrolled()->attach($course->id, [
                    'completed' => $isCompleted,
                    'certified_at' => $isCompleted ? now() : null,
                ]);
            }
        }

        // 6. Crear un par de notificaciones iniciales para Sofía Rodríguez (alumno1)
        $sofia = User::where('email', 'alumno1@plataforma.com')->first();
        if ($sofia) {
            \App\Models\Notification::create([
                'user_id' => $sofia->id,
                'title' => 'Bienvenida al Portal',
                'message' => '¡Hola Sofía! Te damos la bienvenida a tu portal de aprendizaje presencial.',
                'link' => route('my-courses.index'),
                'read' => false,
            ]);

            // Obtener uno de sus cursos en los que NO está completado
            $activeCourse = $sofia->coursesEnrolled()->wherePivot('completed', false)->first();
            if ($activeCourse) {
                \App\Models\Notification::create([
                    'user_id' => $sofia->id,
                    'title' => 'Evaluación Ofertada en ' . $activeCourse->title,
                    'message' => 'El profesor del curso publicó los criterios de evaluación.',
                    'link' => route('my-courses.show', $activeCourse->id),
                    'read' => false,
                ]);
            }
        }
    }
}
