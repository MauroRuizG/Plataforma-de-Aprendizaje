<x-layouts::app :title="__('Editar Curso')">
    <div class="flex flex-col gap-6 p-6 max-w-2xl mx-auto">
        <!-- Encabezado -->
        <div class="border-b border-zinc-200 pb-5 dark:border-zinc-800">
            <h1 class="text-2xl font-bold tracking-tight text-zinc-950 dark:text-white">Editar Curso</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400">Modifica los detalles del curso: {{ $course->title }}.</p>
        </div>

        <!-- Formulario en Tarjeta -->
        <div class="academic-card p-8">
            <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Título -->
                <div class="space-y-2">
                    <label for="title" class="block text-xs font-bold uppercase tracking-wider text-zinc-450 dark:text-zinc-500">Título del Curso</label>
                    <input
                        type="text"
                        name="title"
                        id="title"
                        value="{{ old('title', $course->title) }}"
                        required
                        placeholder="Ej. Programación Web Avanzada"
                        class="block w-full rounded-lg border border-zinc-200 bg-white px-3.5 py-2.5 text-sm text-zinc-900 shadow-xs placeholder:text-zinc-400 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 dark:border-zinc-800 dark:bg-zinc-900 dark:text-white dark:focus:border-indigo-500 dark:focus:ring-indigo-500/10 h-10 transition-all"
                    />
                    @error('title')
                        <p class="text-xs text-rose-600 dark:text-rose-400 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Descripción -->
                <div class="space-y-2">
                    <label for="description" class="block text-xs font-bold uppercase tracking-wider text-zinc-450 dark:text-zinc-500">Descripción / Temario breve</label>
                    <textarea
                        name="description"
                        id="description"
                        rows="4"
                        placeholder="Ej. Temas de Laravel, MVC, Rutas, Middlewares..."
                        class="block w-full rounded-lg border border-zinc-200 bg-white px-3.5 py-2.5 text-sm text-zinc-900 shadow-xs placeholder:text-zinc-400 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 dark:border-zinc-800 dark:bg-zinc-900 dark:text-white dark:focus:border-indigo-500 dark:focus:ring-indigo-500/10 transition-all"
                    >{{ old('description', $course->description) }}</textarea>
                    @error('description')
                        <p class="text-xs text-rose-600 dark:text-rose-400 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <!-- Horario -->
                    <div class="space-y-2">
                        <label for="schedule" class="block text-xs font-bold uppercase tracking-wider text-zinc-450 dark:text-zinc-500">Horario Presencial</label>
                        <input
                            type="text"
                            name="schedule"
                            id="schedule"
                            value="{{ old('schedule', $course->schedule) }}"
                            required
                            placeholder="Ej. Lunes y Miércoles 10:00 - 12:00"
                            class="block w-full rounded-lg border border-zinc-200 bg-white px-3.5 py-2.5 text-sm text-zinc-900 shadow-xs placeholder:text-zinc-400 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 dark:border-zinc-800 dark:bg-zinc-900 dark:text-white dark:focus:border-indigo-500 dark:focus:ring-indigo-500/10 h-10 transition-all"
                        />
                        @error('schedule')
                            <p class="text-xs text-rose-600 dark:text-rose-400 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Lugar / Salón -->
                    <div class="space-y-2">
                        <label for="location" class="block text-xs font-bold uppercase tracking-wider text-zinc-450 dark:text-zinc-500">Salón o Ubicación</label>
                        <input
                            type="text"
                            name="location"
                            id="location"
                            value="{{ old('location', $course->location) }}"
                            required
                            placeholder="Ej. Aula 102, Edificio Beta"
                            class="block w-full rounded-lg border border-zinc-200 bg-white px-3.5 py-2.5 text-sm text-zinc-900 shadow-xs placeholder:text-zinc-400 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 dark:border-zinc-800 dark:bg-zinc-900 dark:text-white dark:focus:border-indigo-500 dark:focus:ring-indigo-500/10 h-10 transition-all"
                        />
                        @error('location')
                            <p class="text-xs text-rose-600 dark:text-rose-400 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Docente Asignado (Solo Administrador) -->
                @if(auth()->user()->isAdmin())
                    <div class="space-y-2">
                        <label for="teacher_id" class="block text-xs font-bold uppercase tracking-wider text-zinc-450 dark:text-zinc-500">Docente Asignado</label>
                        <select
                            name="teacher_id"
                            id="teacher_id"
                            required
                            class="block w-full rounded-lg border border-zinc-200 bg-white px-3.5 py-2.5 text-sm text-zinc-900 shadow-xs focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 dark:border-zinc-800 dark:bg-zinc-900 dark:text-white dark:focus:border-indigo-500 dark:focus:ring-indigo-500/10 h-10 transition-all"
                        >
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ old('teacher_id', $course->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }} ({{ $teacher->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('teacher_id')
                            <p class="text-xs text-rose-600 dark:text-rose-400 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <!-- Botones de Acción -->
                <div class="flex items-center justify-end gap-3 border-t border-zinc-200 pt-6 dark:border-zinc-800">
                    <a href="{{ route('courses.index') }}" class="rounded-lg border border-zinc-200 bg-white px-4 py-2 text-sm font-semibold text-zinc-700 shadow-xs hover:bg-zinc-50 dark:bg-zinc-900 dark:border-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-800 transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 transition-colors cursor-pointer">
                        Actualizar Curso
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
