<x-layouts::app :title="__('Mis Cursos')">
    <div class="flex flex-col gap-6 p-6">
        <!-- Encabezado -->
        <div class="flex items-center justify-between border-b border-zinc-200 pb-5 dark:border-zinc-700">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">Mis Clases Presenciales</h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Consulta tu seguimiento académico y avisos importantes de tus materias.</p>
            </div>
            <div>
                <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500">
                    Explorar Oferta Educativa
                </a>
            </div>
        </div>

        <!-- Cursos Inscritos -->
        @if($courses->count() > 0)
            <div class="grid gap-6 sm:grid-cols-2">
                @foreach($courses as $course)
                    <div class="academic-card p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="text-lg font-bold text-zinc-950 dark:text-white leading-snug">{{ $course->title }}</h3>
                                
                                @if($course->pivot->completed)
                                    <span class="inline-flex items-center rounded-md bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-600/10 dark:bg-green-950/40 dark:text-green-400">
                                        Acreditado
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-md bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-600/10 dark:bg-blue-950/40 dark:text-blue-400">
                                        En Curso
                                    </span>
                                @endif
                            </div>

                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                                Impartido por: <span class="font-medium text-zinc-800 dark:text-zinc-300">{{ $course->teacher->name }}</span>
                            </p>

                            <p class="text-sm text-zinc-600 dark:text-zinc-300 mt-4 line-clamp-2 leading-relaxed">
                                {{ $course->description ?: 'Sin descripción detallada.' }}
                            </p>

                            <div class="mt-4 flex flex-wrap gap-4 text-xs text-zinc-500 dark:text-zinc-400">
                                <span>Horario: {{ $course->schedule }}</span>
                                <span>Ubicación: {{ $course->location }}</span>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="mt-6 border-t border-zinc-200 pt-4 dark:border-zinc-800 flex gap-3">
                            <a href="{{ route('my-courses.show', $course) }}" class="flex-1 inline-flex items-center justify-center rounded-lg bg-zinc-100 border border-zinc-200/50 px-3 py-2.5 text-xs font-bold text-zinc-700 hover:bg-zinc-200 dark:bg-zinc-800 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800 transition-colors">
                                Ver Avisos del Docente
                            </a>
                            @if($course->pivot->completed)
                                <a href="{{ route('courses.certificate', [$course, auth()->user()]) }}" target="_blank" class="flex-1 inline-flex items-center justify-center rounded-lg bg-green-600 px-3 py-2.5 text-xs font-bold text-white hover:bg-green-500 transition-colors">
                                    Certificado PDF
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center rounded-xl border border-dashed border-zinc-300 p-12 dark:border-zinc-700">
                <svg class="mx-auto h-12 w-12 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                </svg>
                <h3 class="mt-2 text-sm font-semibold text-zinc-900 dark:text-white">No estás inscrito en ningún curso</h3>
                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Inscríbete a alguna de las materias presenciales para comenzar tu seguimiento escolar.</p>
                <div class="mt-6">
                    <a href="{{ route('courses.index') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500">
                        Inscribirme a mi primer curso
                    </a>
                </div>
            </div>
        @endif
    </div>
</x-layouts::app>
