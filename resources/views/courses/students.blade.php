<x-layouts::app :title="__('Alumnos del Curso')">
    <div class="flex flex-col gap-6 p-6 max-w-4xl mx-auto">
        <!-- Encabezado -->
        <div class="flex items-center justify-between border-b border-zinc-200 pb-5 dark:border-zinc-700">
            <div>
                <a href="{{ route('courses.index') }}" class="inline-flex items-center text-xs font-semibold text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-300 mb-2">
                    &larr; Volver a Cursos
                </a>
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">Alumnos Inscritos</h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">
                    Curso: <span class="font-semibold text-indigo-600 dark:text-indigo-400">{{ $course->title }}</span> | Docente: {{ $course->teacher->name }}
                </p>
            </div>
            <div>
                <span class="inline-flex items-center rounded-md bg-zinc-100 px-3 py-1 text-xs font-semibold text-zinc-800 dark:bg-zinc-700 dark:text-zinc-200">
                    Total: {{ $students->count() }} alumnos
                </span>
            </div>
        </div>

        <!-- Alertas de Sesión -->
        @if(session('success'))
            <div class="rounded-md bg-green-50 p-4 dark:bg-green-950/50">
                <div class="flex">
                    <div class="shrink-0 text-green-400">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800 dark:text-green-200">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif
        <!-- Tabla de Estudiantes -->
        <div class="academic-card overflow-hidden">
            @if($students->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700">
                        <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-zinc-500 uppercase tracking-wider dark:text-zinc-400">Nombre</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-zinc-500 uppercase tracking-wider dark:text-zinc-400">Correo Electrónico</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-zinc-500 uppercase tracking-wider dark:text-zinc-400">Fecha de Inscripción</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-zinc-500 uppercase tracking-wider dark:text-zinc-400">Certificado</th>
                                <th scope="col" class="relative px-6 py-4">
                                    <span class="sr-only">Acciones</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 bg-white dark:divide-zinc-700 dark:bg-zinc-800">
                            @foreach($students as $student)
                                <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                                    <!-- Nombre -->
                                    <td class="whitespace-nowrap px-6 py-4.5 text-sm font-semibold text-zinc-900 dark:text-white">
                                        {{ $student->name }}
                                    </td>
                                    <!-- Email -->
                                    <td class="whitespace-nowrap px-6 py-4.5 text-sm text-zinc-550 dark:text-zinc-400">
                                        {{ $student->email }}
                                    </td>
                                    <!-- Fecha -->
                                    <td class="whitespace-nowrap px-6 py-4.5 text-sm text-zinc-500 dark:text-zinc-400">
                                        {{ $student->pivot->created_at ? $student->pivot->created_at->format('d/m/Y H:i') : 'N/A' }}
                                    </td>
                                    <!-- Certificado -->
                                    <td class="whitespace-nowrap px-6 py-4.5 text-sm">
                                        @if($student->pivot->completed)
                                            <div class="flex items-center gap-2">
                                                <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-0.5 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-600/10 dark:bg-green-950/30 dark:text-green-400">
                                                    Emitido
                                                </span>
                                                <a href="{{ route('courses.certificate', [$course, $student]) }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 font-bold text-xs">
                                                    Ver Certificado &rarr;
                                                </a>
                                            </div>
                                        @else
                                            <form action="{{ route('courses.certify', [$course, $student]) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center justify-center rounded bg-indigo-600 px-2.5 py-1.5 text-xs font-bold text-white hover:bg-indigo-500 shadow-xs cursor-pointer transition-colors">
                                                    Emitir Certificado
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                    <!-- Acciones -->
                                    <td class="whitespace-nowrap px-6 py-4.5 text-right text-sm font-semibold">
                                        <form action="{{ route('courses.remove_student', [$course, $student]) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas dar de baja a este alumno del curso?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-800 dark:text-rose-400 dark:hover:text-rose-300 cursor-pointer">
                                                Dar de Baja
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center p-12">
                    <svg class="mx-auto h-12 w-12 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.109A11.386 11.386 0 0 1 10.089 18H8.25c-.621 0-1.125-.504-1.125-1.125V18M14.214 15.214a11.54 11.54 0 0 0-4.125-4.125m5.309 5.309a11.54 11.54 0 0 1-5.309-5.309m0 0a11.54 11.54 0 0 1 5.309-5.309M8.25 18H6.128A9.38 9.38 0 0 1 3.5 17.628A4.121 4.121 0 0 1 3 13.5a4.125 4.125 0 0 1 3.533-3.993M8.25 18v-.003c0-1.117.285-2.167.786-3.07M8.25 18v.109A11.386 11.386 0 0 0 13.172 18h2.125c.621 0 1.125-.504 1.125-1.125V18" />
                    </svg>
                    <h3 class="mt-2 text-sm font-semibold text-zinc-900 dark:text-white">Sin alumnos</h3>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Aún no hay alumnos inscritos en este curso presencial.</p>
                </div>
            @endif
        </div>

        <!-- Sección de Avisos de la Materia -->
        <div class="academic-card p-8 mt-6 space-y-6">
            <h3 class="text-lg font-bold text-zinc-950 dark:text-white border-b border-zinc-200 pb-3 dark:border-zinc-800">
                Tablón de Avisos para el Grupo
            </h3>

            <!-- Formulario para publicar nuevo aviso -->
            <form action="{{ route('announcements.store', $course) }}" method="POST" class="space-y-5">
                @csrf
                <div class="space-y-2">
                    <label for="announcement_title" class="block text-sm font-semibold text-zinc-900 dark:text-white">Título del Anuncio</label>
                    <input
                        type="text"
                        name="title"
                        id="announcement_title"
                        required
                        placeholder="Ej. Cambio de salón o Fecha de examen"
                        class="block w-full rounded-lg border border-zinc-200 bg-white px-3.5 py-2 text-sm text-zinc-900 shadow-xs placeholder:text-zinc-400 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 dark:border-zinc-800 dark:bg-zinc-900 dark:text-white dark:focus:border-indigo-500 dark:focus:ring-indigo-500/10 h-10 transition-all"
                    />
                </div>

                <div class="space-y-2">
                    <label for="announcement_content" class="block text-sm font-semibold text-zinc-900 dark:text-white">Contenido del Aviso</label>
                    <textarea
                        name="content"
                        id="announcement_content"
                        rows="3"
                        required
                        placeholder="Escribe los detalles importantes para los estudiantes aquí..."
                        class="block w-full rounded-lg border border-zinc-200 bg-white px-3.5 py-2.5 text-sm text-zinc-900 shadow-xs placeholder:text-zinc-400 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 dark:border-zinc-800 dark:bg-zinc-900 dark:text-white dark:focus:border-indigo-500 dark:focus:ring-indigo-500/10 transition-all"
                    ></textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 cursor-pointer transition-all">
                        Publicar y Notificar Alumnos
                    </button>
                </div>
            </form>

            <div class="border-t border-zinc-200 pt-6 dark:border-zinc-800 space-y-4">
                <h4 class="font-bold text-zinc-950 dark:text-white text-sm">Avisos Publicados</h4>
                
                @if($course->announcements()->count() > 0)
                    <div class="space-y-4">
                        @foreach($course->announcements()->orderBy('created_at', 'desc')->get() as $ann)
                            <div class="rounded-xl border border-zinc-200 bg-zinc-50/50 p-5 dark:border-zinc-800 dark:bg-zinc-900/30 flex justify-between items-start gap-4 hover:border-zinc-300 dark:hover:border-zinc-800 transition-colors">
                                <div class="space-y-1">
                                    <h5 class="font-bold text-zinc-950 dark:text-white text-sm">{{ $ann->title }}</h5>
                                    <p class="text-xs text-zinc-400">{{ $ann->created_at->format('d/m/Y H:i') }}</p>
                                    <p class="text-sm text-zinc-600 dark:text-zinc-300 mt-3 whitespace-pre-line leading-relaxed">{{ $ann->content }}</p>
                                </div>
                                <form action="{{ route('announcements.destroy', $ann) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este aviso?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-rose-600 hover:text-rose-800 dark:text-rose-400 dark:hover:text-rose-300 cursor-pointer">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Aún no has publicado avisos para esta clase presencial.</p>
                @endif
            </div>
        </div>
    </div>
</x-layouts::app>
