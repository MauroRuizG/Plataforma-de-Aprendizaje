<x-layouts::app :title="$course->title">
    <div class="flex flex-col gap-6 p-6 max-w-4xl mx-auto">
        <!-- Encabezado con botón de volver -->
        <div class="border-b border-zinc-200 pb-5 dark:border-zinc-700">
            <a href="{{ route('my-courses.index') }}" class="inline-flex items-center text-xs font-semibold text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-300 mb-2">
                &larr; Volver a Mis Cursos
            </a>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">{{ $course->title }}</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400">
                Impartido por: <span class="font-semibold text-zinc-800 dark:text-zinc-300">{{ $course->teacher->name }}</span>
            </p>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            
            <!-- Detalles de la Materia (Columna lateral) -->
            <div class="space-y-6 md:col-span-1">
                <div class="academic-card p-6 space-y-4">
                    <h3 class="font-bold text-zinc-950 dark:text-white text-md border-b border-zinc-200 pb-2 dark:border-zinc-800">Detalles de la Clase</h3>
                                        <div class="space-y-3">
                        <div>
                            <p class="text-[10px] text-zinc-400 uppercase font-bold tracking-wider">Horario Presencial</p>
                            <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-200 mt-1">Horario: {{ $course->schedule }}</p>
                        </div>

                        <div>
                            <p class="text-[10px] text-zinc-400 uppercase font-bold tracking-wider">Aula / Salón</p>
                            <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-200 mt-1">Ubicación: {{ $course->location }}</p>
                        </div>

                        <div>
                            <p class="text-[10px] text-zinc-400 uppercase font-bold tracking-wider">Correo del Profesor</p>
                            <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-200 mt-1 break-all">{{ $course->teacher->email }}</p>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta del Certificado (Si aplica) -->
                <div class="academic-card p-6 text-center">
                    <h4 class="font-bold text-zinc-950 dark:text-white text-sm">Estado Académico</h4>
                    
                    @if($enrollment && $enrollment->pivot->completed)
                        <div class="mt-4 bg-green-50/40 border border-green-200/50 p-4 rounded-xl dark:bg-green-950/15 dark:border-green-900/30 text-center">
                            <span class="block text-xs font-bold text-green-700 dark:text-green-400 uppercase tracking-wider">Acreditado</span>
                            <p class="text-[11px] text-zinc-500 mt-1 dark:text-zinc-400">El docente ha emitido tu constancia oficial.</p>
                            <a href="{{ route('courses.certificate', [$course, auth()->user()]) }}" target="_blank" class="mt-4 inline-flex w-full items-center justify-center rounded-lg bg-green-600 px-3 py-2 text-xs font-bold text-white hover:bg-green-500 transition-colors">
                                Descargar Certificado
                            </a>
                        </div>
                    @else
                        <div class="mt-4 bg-zinc-50/50 border border-zinc-200 p-4 rounded-xl dark:bg-zinc-900/35 dark:border-zinc-800 text-center">
                            <span class="block text-xs font-bold text-indigo-700 dark:text-indigo-400 uppercase tracking-wider">En Curso</span>
                            <p class="text-[11px] text-zinc-500 mt-1 dark:text-zinc-400">Asiste a tus clases presenciales con normalidad.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tablón de Avisos (Columna principal) -->
            <div class="md:col-span-2 space-y-6">
                <div class="academic-card p-8">
                    <h3 class="text-lg font-bold text-zinc-950 dark:text-white mb-8 border-b border-zinc-200 pb-4 dark:border-zinc-800 flex items-center gap-2">
                        Tablón de Avisos de la Materia
                    </h3>

                    @if($announcements->count() > 0)
                        <div class="relative border-l-2 border-zinc-200 dark:border-zinc-800 ml-3 pl-6 space-y-8">
                            @foreach($announcements as $announcement)
                                <div class="relative">
                                    <!-- Círculo indicador en la línea de tiempo -->
                                    <span class="absolute -left-[31px] top-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-white dark:bg-zinc-900 border-2 border-indigo-600 dark:border-indigo-400">
                                        <span class="h-1.5 w-1.5 rounded-full bg-indigo-600 dark:bg-indigo-400"></span>
                                    </span>

                                    <div class="space-y-1">
                                        <div class="flex items-center justify-between gap-4 flex-wrap">
                                            <h4 class="font-bold text-zinc-950 dark:text-white text-base leading-snug">
                                                {{ $announcement->title }}
                                            </h4>
                                            <span class="text-xs font-semibold text-zinc-400 dark:text-zinc-500 bg-zinc-100 dark:bg-zinc-900/50 px-2 py-0.5 rounded border border-zinc-200/30 dark:border-zinc-800/40">
                                                Publicado: {{ $announcement->created_at->format('d/m/Y H:i') }}
                                            </span>
                                        </div>
                                        <p class="text-sm text-zinc-600 dark:text-zinc-300 mt-3 whitespace-pre-line leading-relaxed">
                                            {{ $announcement->content }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-16">
                            <svg class="mx-auto h-12 w-12 text-zinc-300 dark:text-zinc-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                            </svg>
                            <h4 class="mt-4 text-sm font-semibold text-zinc-900 dark:text-white">Sin avisos</h4>
                            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">El docente no ha publicado avisos en esta materia todavía.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-layouts::app>
