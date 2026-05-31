<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    protected $model = Course::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subjects = [
            'Programación Web Avanzada',
            'Bases de Datos II',
            'Estructuras de Datos',
            'Cálculo Multivariable',
            'Inteligencia Artificial',
            'Redes de Computadoras',
            'Diseño de Interfaces (UI/UX)',
            'Ingeniería de Software',
            'Álgebra Lineal',
            'Física para Ingeniería'
        ];

        $schedules = [
            'Lunes y Miércoles 08:00 - 10:00',
            'Lunes y Miércoles 10:00 - 12:00',
            'Martes y Jueves 08:00 - 10:00',
            'Martes y Jueves 12:00 - 14:00',
            'Viernes 09:00 - 13:00',
            'Lunes a Jueves 07:00 - 08:00',
            'Martes y Jueves 16:00 - 18:00',
            'Lunes y Miércoles 18:00 - 20:00'
        ];

        $classrooms = [
            'Aula 101, Edificio A',
            'Aula 102, Edificio A',
            'Aula 204, Edificio B',
            'Laboratorio de Cómputo 3, Edificio C',
            'Laboratorio de Cómputo 1, Edificio C',
            'Aula Magnífica, Edificio D',
            'Aula 302, Edificio B',
            'Sala de Conferencias, Biblioteca'
        ];

        return [
            'title' => $this->faker->unique()->randomElement($subjects),
            'description' => $this->faker->paragraph(2),
            'schedule' => $this->faker->randomElement($schedules),
            'location' => $this->faker->randomElement($classrooms),
            'teacher_id' => User::factory(), // Defaults to creating a user, but we can override this
        ];
    }
}
