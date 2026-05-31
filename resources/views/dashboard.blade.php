<x-layouts::app :title="__('Panel de Control')">
    <div class="flex flex-col gap-6 p-6">
        <!-- Encabezado de Bienvenida -->
        <div class="flex items-center justify-between border-b border-zinc-200 pb-5 dark:border-zinc-700">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
                    ¡Bienvenido, {{ auth()->user()->name }}!
                </h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">
                    Has iniciado sesión como <span class="font-semibold text-indigo-600 dark:text-indigo-400">{{ ucfirst(auth()->user()->role) }}</span>.
                </p>
            </div>
            <div>
                <span class="inline-flex items-center rounded-md bg-indigo-50 px-2 py-1 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-700/10 dark:bg-indigo-900/50 dark:text-indigo-300">
                    Ciclo Escolar Activo
                </span>
            </div>
        </div>

        @if(auth()->user()->isAdmin())
            <!-- VISTA DE ADMINISTRADOR -->
            <div class="grid gap-6 md:grid-cols-3">
                <!-- Tarjeta 1: Total Usuarios -->
                <div class="academic-card p-6">
                    <div class="flex items-center gap-4">
                        <div class="rounded-xl bg-indigo-50 p-3 text-indigo-600 dark:bg-indigo-950/40 dark:text-indigo-400">
                            <svg class="size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                            </svg>

                        </div>  
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-zinc-400 dark:text-zinc-500">Total Usuarios</p>
                            <p class="text-3xl font-extrabold text-zinc-950 dark:text-white mt-1">{{ \App\Models\User::count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta 2: Total Cursos -->
                <div class="academic-card p-6">
                    <div class="flex items-center gap-4">
                        <div class="rounded-xl bg-indigo-50 p-3 text-indigo-600 dark:bg-indigo-950/40 dark:text-indigo-400">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-zinc-400 dark:text-zinc-500">Total Cursos</p>
                            <p class="text-3xl font-extrabold text-zinc-950 dark:text-white mt-1">{{ \App\Models\Course::count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta 3: Docentes Activos -->
                <div class="academic-card p-6">
                    <div class="flex items-center gap-4">
                        <div class="rounded-xl bg-indigo-50 p-3 text-indigo-600 dark:bg-indigo-950/40 dark:text-indigo-400">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                            </svg>

                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-zinc-400 dark:text-zinc-500">Docentes Activos</p>
                            <p class="text-3xl font-extrabold text-zinc-950 dark:text-white mt-1">{{ \App\Models\User::where('role', 'docente')->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Acciones Rápidas Administrativas -->
            <div class="academic-card p-6">
                <h3 class="text-lg font-medium text-zinc-900 dark:text-white mb-4">Acciones Administrativas</h3>
                <div class="grid gap-4 sm:grid-cols-2">
                    <a href="{{ route('users.index') }}" class="flex items-center gap-3 rounded-lg border border-zinc-200 p-4 hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-800">
                        <div class="rounded-full bg-indigo-50 p-2 text-indigo-600 dark:bg-indigo-950/45 dark:text-indigo-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.97 5.97 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                            </svg>
                        </div>
                        <div>
                            <span class="block text-sm font-semibold text-zinc-900 dark:text-white">Gestionar Usuarios</span>
                            <span class="block text-xs text-zinc-500 dark:text-zinc-400">Ver, crear, editar o eliminar alumnos, docentes y administradores.</span>
                        </div>
                    </a>

                    <a href="{{ route('courses.index') }}" class="flex items-center gap-3 rounded-lg border border-zinc-200 p-4 hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-800">
                        <div class="rounded-full bg-indigo-50 p-2 text-indigo-600 dark:bg-indigo-950/45 dark:text-indigo-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                            </svg>
                        </div>
                        <div>
                            <span class="block text-sm font-semibold text-zinc-900 dark:text-white">Gestionar Cursos</span>
                            <span class="block text-xs text-zinc-500 dark:text-zinc-400">Ver todos los cursos impartidos, editarlos, darlos de baja o reasignar profesores.</span>
                        </div>
                    </a>
                </div>
            </div>

        @elseif(auth()->user()->isDocente())
            <!-- VISTA DE DOCENTE -->
            <div class="grid gap-6 md:grid-cols-2">
                <!-- Tarjeta 1: Cursos Impartidos -->
                <div class="academic-card p-6">
                    <div class="flex items-center gap-4">
                        <div class="rounded-lg bg-indigo-50 p-3 text-indigo-600 dark:bg-indigo-950/40 dark:text-indigo-400">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Mis Cursos Creados</p>
                            <p class="text-2xl font-semibold text-zinc-900 dark:text-white">
                                {{ auth()->user()->coursesCreated()->count() }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta 2: Alumnos en mis Cursos -->
                <div class="academic-card p-6">
                    <div class="flex items-center gap-4">
                        <div class="rounded-lg bg-indigo-50 p-3 text-indigo-600 dark:bg-indigo-950/40 dark:text-indigo-400">
                           <svg class="size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                           </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Total Estudiantes Inscritos</p>
                            <p class="text-2xl font-semibold text-zinc-900 dark:text-white">
                                {{ auth()->user()->coursesCreated()->withCount('students')->get()->sum('students_count') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Listado rápido de cursos del Docente -->
            <div class="academic-card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-zinc-900 dark:text-white">Mis Cursos Impartidos</h3>
                    <a href="{{ route('courses.create') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-indigo-500">
                        Crear Curso
                    </a>
                </div>

                @if(auth()->user()->coursesCreated()->count() > 0)
                    <div class="overflow-x-auto mt-4">
                        <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700">
                            <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                                <tr>
                                    <th class="px-4 py-3.5 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider dark:text-zinc-400">Curso</th>
                                    <th class="px-4 py-3.5 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider dark:text-zinc-400">Horario</th>
                                    <th class="px-4 py-3.5 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider dark:text-zinc-400">Salón</th>
                                    <th class="px-4 py-3.5 text-left text-xs font-semibold text-zinc-500 uppercase tracking-wider dark:text-zinc-400">Alumnos</th>
                                    <th class="px-4 py-3.5 class text-zinc-500 uppercase dark:text-zinc-400"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                                @foreach(auth()->user()->coursesCreated as $course)
                                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                                        <td class="px-4 py-3.5 text-sm font-semibold text-zinc-900 dark:text-white">{{ $course->title }}</td>
                                        <td class="px-4 py-3.5 text-sm text-zinc-500 dark:text-zinc-400">{{ $course->schedule }}</td>
                                        <td class="px-4 py-3.5 text-sm text-zinc-500 dark:text-zinc-400">{{ $course->location }}</td>
                                        <td class="px-4 py-3.5 text-sm text-zinc-500 dark:text-zinc-400">
                                            <span class="inline-flex items-center rounded-md bg-indigo-50 px-1.5 py-0.5 text-xs font-medium text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">
                                                {{ $course->students()->count() }} alumnos
                                            </span>
                                        </td>
                                        <td class="px-4 py-3.5 text-right text-sm">
                                            <a href="{{ route('courses.students', $course) }}" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 font-semibold mr-3">
                                                Alumnos
                                            </a>
                                            <a href="{{ route('courses.edit', $course) }}" class="text-zinc-600 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-white font-semibold">
                                                Editar
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Aún no has registrado ningún curso.</p>
                @endif
            </div>

        @else
            <!-- VISTA DE ALUMNO -->
            <div class="grid gap-6 md:grid-cols-2">
                <!-- Tarjeta 1: Cursos Inscritos -->
                <div class="academic-card p-6">
                    <div class="flex items-center gap-4">
                        <div class="rounded-lg bg-indigo-50 p-3 text-indigo-600 dark:bg-indigo-950/40 dark:text-indigo-400">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Mis Cursos Inscritos</p>
                            <p class="text-2xl font-semibold text-zinc-900 dark:text-white">
                                {{ auth()->user()->coursesEnrolled()->count() }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta 2: Oferta Educativa -->
                <div class="academic-card p-6">
                    <div class="flex items-center gap-4">
                        <div class="rounded-lg bg-indigo-50 p-3 text-indigo-600 dark:bg-indigo-950/40 dark:text-indigo-400">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Cursos en Oferta</p>
                            <p class="text-2xl font-semibold text-zinc-900 dark:text-white">{{ \App\Models\Course::count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Listado rápido de mis cursos inscritos -->
            <div class="academic-card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-zinc-900 dark:text-white">Mis Clases Presenciales</h3>
                    <a href="{{ route('courses.index') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-indigo-500">
                        Ver Todos los Cursos
                    </a>
                </div>

                @if(auth()->user()->coursesEnrolled()->count() > 0)
                    <div class="grid gap-6 sm:grid-cols-2">
                        @foreach(auth()->user()->coursesEnrolled as $course)
                            <div class="rounded-xl border border-zinc-200 bg-zinc-50/50 p-5 dark:border-zinc-800 dark:bg-zinc-900/30 hover:border-zinc-300 dark:hover:border-zinc-800 transition-colors duration-200 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <h4 class="font-bold text-zinc-900 dark:text-white text-base leading-snug">{{ $course->title }}</h4>
                                        @if($course->pivot->completed)
                                            <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-0.5 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-600/10 dark:bg-green-950/40 dark:text-green-400">
                                                Acreditado
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-0.5 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-600/10 dark:bg-blue-950/40 dark:text-blue-400">
                                                En Curso
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Impartido por: <span class="font-medium text-zinc-700 dark:text-zinc-300">{{ $course->teacher->name }}</span></p>
                                    <div class="mt-4 flex items-center justify-between text-xs text-zinc-500 dark:text-zinc-400">
                                        <span>🕒 {{ $course->schedule }}</span>
                                        <span class="rounded bg-indigo-50/50 px-2 py-0.5 text-indigo-700 font-semibold dark:bg-indigo-950/50 dark:text-indigo-300">📍 {{ $course->location }}</span>
                                    </div>
                                </div>
                                @if($course->pivot->completed)
                                    <div class="mt-4 pt-3 border-t border-zinc-200 dark:border-zinc-800 flex justify-end">
                                        <a href="{{ route('courses.certificate', [$course, auth()->user()]) }}" target="_blank" class="inline-flex items-center text-xs font-semibold text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300">
                                            🎓 Descargar Certificado &rarr;
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Aún no estás inscrito en ningún curso.</p>
                @endif
            </div>
        @endif
    </div>
</x-layouts::app>
