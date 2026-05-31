<x-layouts::app :title="__('Crear Usuario')">
    <div class="flex flex-col gap-6 p-6 max-w-2xl mx-auto">
        <!-- Encabezado -->
        <div class="border-b border-zinc-200 pb-5 dark:border-zinc-800">
            <h1 class="text-2xl font-bold tracking-tight text-zinc-950 dark:text-white">Registrar Nuevo Usuario</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400">Introduce los datos para crear un nuevo usuario en la plataforma.</p>
        </div>

        <!-- Formulario en Tarjeta -->
        <div class="academic-card p-8">
            <form action="{{ route('users.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Nombre -->
                <div class="space-y-2">
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-zinc-450 dark:text-zinc-500">Nombre Completo</label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        required
                        placeholder="Ej. Juan Pérez"
                        class="block w-full rounded-lg border border-zinc-200 bg-white px-3.5 py-2.5 text-sm text-zinc-900 shadow-xs focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 dark:border-zinc-800 dark:bg-zinc-900 dark:text-white dark:focus:border-indigo-500 dark:focus:ring-indigo-500/10 h-10 transition-all"
                    />
                    @error('name')
                        <p class="text-xs text-rose-600 dark:text-rose-400 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-zinc-450 dark:text-zinc-500">Correo Electrónico</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        required
                        placeholder="correo@ejemplo.com"
                        class="block w-full rounded-lg border border-zinc-200 bg-white px-3.5 py-2.5 text-sm text-zinc-900 shadow-xs focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 dark:border-zinc-800 dark:bg-zinc-900 dark:text-white dark:focus:border-indigo-500 dark:focus:ring-indigo-500/10 h-10 transition-all"
                    />
                    @error('email')
                        <p class="text-xs text-rose-600 dark:text-rose-400 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Rol -->
                <div class="space-y-2">
                    <label for="role" class="block text-xs font-bold uppercase tracking-wider text-zinc-450 dark:text-zinc-500">Rol del Usuario</label>
                    <select
                        name="role"
                        id="role"
                        required
                        class="block w-full rounded-lg border border-zinc-200 bg-white px-3.5 py-2.5 text-sm text-zinc-900 shadow-xs focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 dark:border-zinc-800 dark:bg-zinc-900 dark:text-white dark:focus:border-indigo-500 dark:focus:ring-indigo-500/10 h-10 transition-all"
                    >
                        <option value="">-- Seleccionar Rol --</option>
                        <option value="alumno" {{ old('role') == 'alumno' ? 'selected' : '' }}>Alumno</option>
                        <option value="docente" {{ old('role') == 'docente' ? 'selected' : '' }}>Docente / Profesor</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrador</option>
                    </select>
                    @error('role')
                        <p class="text-xs text-rose-600 dark:text-rose-400 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <!-- Contraseña -->
                    <div class="space-y-2">
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-zinc-450 dark:text-zinc-500">Contraseña</label>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            required
                            placeholder="Mínimo 8 caracteres"
                            class="block w-full rounded-lg border border-zinc-200 bg-white px-3.5 py-2.5 text-sm text-zinc-900 shadow-xs focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 dark:border-zinc-800 dark:bg-zinc-900 dark:text-white dark:focus:border-indigo-500 dark:focus:ring-indigo-500/10 h-10 transition-all"
                        />
                        @error('password')
                            <p class="text-xs text-rose-600 dark:text-rose-400 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirmar Contraseña -->
                    <div class="space-y-2">
                        <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-zinc-450 dark:text-zinc-500">Confirmar Contraseña</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            required
                            placeholder="Confirmar contraseña"
                            class="block w-full rounded-lg border border-zinc-200 bg-white px-3.5 py-2.5 text-sm text-zinc-900 shadow-xs focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 dark:border-zinc-800 dark:bg-zinc-900 dark:text-white dark:focus:border-indigo-500 dark:focus:ring-indigo-500/10 h-10 transition-all"
                        />
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="flex items-center justify-end gap-3 border-t border-zinc-200 pt-6 dark:border-zinc-800">
                    <a href="{{ route('users.index') }}" class="rounded-lg border border-zinc-200 bg-white px-4 py-2 text-sm font-semibold text-zinc-700 shadow-xs hover:bg-zinc-50 dark:bg-zinc-900 dark:border-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-800 transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 transition-colors cursor-pointer">
                        Crear Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
