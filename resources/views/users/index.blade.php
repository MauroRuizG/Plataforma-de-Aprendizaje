<x-layouts::app :title="__('Gestión de Usuarios')">
    <div class="flex flex-col gap-6 p-6">
        <!-- Encabezado -->
        <div class="flex items-center justify-between border-b border-zinc-200 pb-5 dark:border-zinc-700">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">Administración de Usuarios</h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Ver, registrar y modificar los accesos y roles de la plataforma.</p>
            </div>
            <div>
                <a href="{{ route('users.create') }}" class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500">
                    Crear Usuario
                </a>
            </div>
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

        <!-- Tabla -->
        <div class="academic-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700">
                    <thead class="bg-zinc-50 dark:bg-zinc-900/50">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-zinc-500 uppercase tracking-wider dark:text-zinc-400">Nombre</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-zinc-500 uppercase tracking-wider dark:text-zinc-400">Correo Electrónico</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-zinc-500 uppercase tracking-wider dark:text-zinc-400">Rol</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-zinc-500 uppercase tracking-wider dark:text-zinc-400">Fecha de Registro</th>
                            <th scope="col" class="relative px-6 py-4">
                                <span class="sr-only">Acciones</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 bg-white dark:divide-zinc-700 dark:bg-zinc-800">
                        @foreach($users as $user)
                            <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                                <!-- Nombre -->
                                <td class="whitespace-nowrap px-6 py-4.5 text-sm font-semibold text-zinc-900 dark:text-white">
                                    {{ $user->name }}
                                    @if(auth()->id() === $user->id)
                                        <span class="ml-1.5 rounded-full bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-600 dark:bg-zinc-700 dark:text-zinc-300">Tú</span>
                                    @endif
                                </td>
                                <!-- Email -->
                                <td class="whitespace-nowrap px-6 py-4.5 text-sm text-zinc-500 dark:text-zinc-400">
                                    {{ $user->email }}
                                </td>
                                <!-- Rol -->
                                <td class="whitespace-nowrap px-6 py-4.5 text-sm">
                                    @if($user->isAdmin())
                                        <span class="inline-flex items-center rounded-md bg-purple-50 px-2.5 py-1 text-xs font-semibold text-purple-700 ring-1 ring-inset ring-purple-600/10 dark:bg-purple-950/30 dark:text-purple-400">
                                            Administrador
                                        </span>
                                    @elseif($user->isDocente())
                                        <span class="inline-flex items-center rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-600/10 dark:bg-indigo-950/30 dark:text-indigo-400">
                                            Docente
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-md bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/10 dark:bg-emerald-950/30 dark:text-emerald-400">
                                            Alumno
                                        </span>
                                    @endif
                                </td>
                                <!-- Fecha -->
                                <td class="whitespace-nowrap px-6 py-4.5 text-sm text-zinc-500 dark:text-zinc-400">
                                    {{ $user->created_at ? $user->created_at->format('d/m/Y') : 'N/A' }}
                                </td>
                                <!-- Acciones -->
                                <td class="whitespace-nowrap px-6 py-4.5 text-right text-sm font-semibold">
                                    <div class="flex items-center justify-end gap-4">
                                        <a href="{{ route('users.edit', $user) }}" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300">
                                            Editar
                                        </a>

                                        @if(auth()->id() !== $user->id)
                                            <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este usuario?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:text-rose-800 dark:text-rose-400 dark:hover:text-rose-300 cursor-pointer">
                                                    Eliminar
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts::app>
