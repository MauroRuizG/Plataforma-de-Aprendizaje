<x-layouts::app :title="__('Cursos')">
    <div class="flex flex-col gap-6 p-6">
        <!-- Encabezado -->
        <div class="flex items-center justify-between border-b border-zinc-200 pb-5 dark:border-zinc-700">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">
                    @if(auth()->user()->isAdmin())
                        Gestión de Cursos
                    @elseif(auth()->user()->isDocente())
                        Mis Cursos Impartidos
                    @else
                        Cursos Presenciales Disponibles
                    @endif
                </h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">
                    @if(auth()->user()->isAlumno())
                        Inscríbete a los cursos de tu interés para el ciclo actual.
                    @else
                        Administra y da de alta los cursos ofertados.
                    @endif
                </p>
            </div>
            @can('create', App\Models\Course::class)
                <div>
                    <a href="{{ route('courses.create') }}" class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus:outline-hidden focus:ring-2 focus:ring-indigo-500">
                        Crear Curso
                    </a>
                </div>
            @endcan
        </div>

        <!-- Alertas de Sesión -->
        @if(session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50/40 p-4 dark:border-green-800/30 dark:bg-green-950/15">
                <div class="flex items-center gap-3">
                    <div class="shrink-0 text-green-600 dark:text-green-400">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-green-800 dark:text-green-300">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50/40 p-4 dark:border-red-800/30 dark:bg-red-950/15">
                <div class="flex items-center gap-3">
                    <div class="shrink-0 text-red-600 dark:text-red-400">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-red-800 dark:text-red-300">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Grilla de Cursos -->
        @if($courses->count() > 0)
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($courses as $course)
                    <div class="academic-card p-6 flex flex-col justify-between">
                        <div>
                            <!-- Título y Salón -->
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="text-lg font-bold text-zinc-950 dark:text-white leading-snug">
                                    {{ $course->title }}
                                </h3>
                                <span class="shrink-0 inline-flex items-center rounded-full bg-zinc-100 px-2.5 py-0.5 text-[10px] font-semibold text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 border border-zinc-200 dark:border-zinc-700">
                                    Salón: {{ $course->location }}
                                </span>
                            </div>

                            <!-- Docente -->
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                                Impartido por: <span class="font-medium text-zinc-800 dark:text-zinc-300">{{ $course->teacher->name }}</span>
                            </p>

                            <!-- Descripción -->
                            <p class="text-sm text-zinc-600 dark:text-zinc-300 mt-4 line-clamp-3 leading-relaxed">
                                {{ $course->description ?: 'Sin descripción detallada.' }}
                            </p>
                        </div>

                        <!-- Info de Horario y Botones de Acción -->
                        <div class="mt-6 border-t border-zinc-200 pt-4 dark:border-zinc-800">
                            <div class="flex items-center text-xs text-zinc-500 dark:text-zinc-400 mb-4">
                                <svg class="mr-1.5 h-4 w-4 shrink-0 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                <span class="font-medium">{{ $course->schedule }}</span>
                            </div>

                            <!-- Acciones por Rol -->
                            <div class="flex items-center gap-2">
                                @if(auth()->user()->isAlumno())
                                    @php
                                        $enrollment = auth()->user()->coursesEnrolled()->where('course_id', $course->id)->first();
                                    @endphp

                                    @if($enrollment)
                                        <div class="flex flex-col gap-2 w-full">
                                            @if($enrollment->pivot->completed)
                                                <a href="{{ route('courses.certificate', [$course, auth()->user()]) }}" target="_blank" class="w-full inline-flex items-center justify-center rounded-lg bg-green-600 px-3.5 py-2.5 text-xs font-bold text-white shadow-xs hover:bg-green-500 transition-colors">
                                                    Descargar Certificado
                                                </a>
                                            @else
                                                <div class="w-full inline-flex items-center justify-center gap-1.5 rounded-lg bg-emerald-50 border border-emerald-200 px-3.5 py-2.5 text-xs font-bold text-emerald-700 dark:bg-emerald-950/20 dark:border-emerald-900/30 dark:text-emerald-400 select-none">
                                                    <svg class="h-4 w-4 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                                    </svg>
                                                    Inscrito
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        <form action="{{ route('courses.enroll', $course) }}" method="POST" class="w-full">
                                            @csrf
                                            <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg bg-indigo-600 px-3.5 py-2.5 text-xs font-bold text-white shadow-xs hover:bg-indigo-500 transition-colors cursor-pointer">
                                                Inscribirse al Curso
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <!-- Docentes y Admins -->
                                    <div class="flex w-full items-center justify-between gap-2">
                                        <!-- Alumnos Inscritos -->
                                        @can('manageStudents', $course)
                                            <a href="{{ route('courses.students', $course) }}" class="inline-flex items-center justify-center rounded-lg bg-zinc-100 border border-zinc-200/50 px-3 py-2 text-xs font-bold text-zinc-700 hover:bg-zinc-200 dark:bg-zinc-800 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800 transition-colors">
                                                Alumnos ({{ $course->students()->count() }})
                                            </a>
                                        @endcan

                                        <div class="flex items-center gap-2">
                                            @can('update', $course)
                                                <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center rounded-lg bg-white border border-zinc-300 px-3 py-2 text-xs font-bold text-zinc-700 hover:bg-zinc-50 dark:bg-zinc-900 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800 transition-colors">
                                                    Editar
                                                </a>
                                            @endcan

                                            @can('delete', $course)
                                                <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este curso?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-rose-600 px-3 py-2 text-xs font-bold text-white shadow-xs hover:bg-rose-500 transition-colors cursor-pointer">
                                                        Eliminar
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center rounded-xl border border-dashed border-zinc-300 p-12 dark:border-zinc-700">
                <svg class="mx-auto h-12 w-12 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                </svg>
                <h3 class="mt-2 text-sm font-semibold text-zinc-900 dark:text-white">No hay cursos</h3>
                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Aún no se han registrado cursos en la plataforma.</p>
                @can('create', App\Models\Course::class)
                    <div class="mt-6">
                        <a href="{{ route('courses.create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500">
                            Dar de alta el primer curso
                        </a>
                    </div>
                @endcan
            </div>
        @endif
    </div>
</x-layouts::app>
