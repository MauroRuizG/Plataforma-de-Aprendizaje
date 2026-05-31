<x-layouts::app :title="__('Notificaciones')">
    <div class="flex flex-col gap-6 p-6 max-w-3xl mx-auto">
        <!-- Encabezado -->
        <div class="flex items-center justify-between border-b border-zinc-200 pb-5 dark:border-zinc-700">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">Centro de Notificaciones</h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Mantente al tanto de los avisos y estados escolares.</p>
            </div>
            
            @if($notifications->where('read', false)->count() > 0)
                <form action="{{ route('notifications.read_all') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center justify-center rounded-md bg-white border border-zinc-300 dark:border-zinc-700 px-3 py-1.5 text-xs font-semibold text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors cursor-pointer">
                        Marcar todas como leídas
                    </button>
                </form>
            @endif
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

        <!-- Listado de Notificaciones -->
        <div class="academic-card overflow-hidden divide-y divide-zinc-200 dark:divide-zinc-800/80">
            @if($notifications->count() > 0)
                @foreach($notifications as $notification)
                    <form action="{{ route('notifications.read', $notification) }}" method="POST">
                        @csrf
                        <button type="submit" class="text-left w-full block hover:bg-zinc-50/60 dark:hover:bg-zinc-800/50 p-5 transition-all cursor-pointer border-l-4 {{ !$notification->read ? 'bg-indigo-50/15 dark:bg-indigo-950/10 border-indigo-600 dark:border-indigo-500' : 'border-transparent' }}">
                            <div class="flex items-start justify-between gap-4">
                                <div class="space-y-1.5">
                                    <div class="flex items-center gap-2">
                                        <!-- Globo indicador de no leída -->
                                        @if(!$notification->read)
                                            <span class="h-2 w-2 rounded-full bg-indigo-600 shrink-0"></span>
                                        @endif
                                        <h4 class="font-bold text-zinc-950 dark:text-white text-sm leading-none">
                                            {{ $notification->title }}
                                        </h4>
                                    </div>
                                    <p class="text-xs text-zinc-600 dark:text-zinc-300 leading-relaxed">
                                        {{ $notification->message }}
                                    </p>
                                </div>
                                <span class="text-[10px] font-semibold text-zinc-400 dark:text-zinc-500 bg-zinc-100 dark:bg-zinc-900/50 px-2 py-0.5 rounded border border-zinc-200/30 dark:border-zinc-800/40 shrink-0">
                                    {{ $notification->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </button>
                    </form>
                @endforeach
            @else
                <div class="text-center py-20">
                    <svg class="mx-auto h-12 w-12 text-zinc-300 dark:text-zinc-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                    </svg>
                    <h3 class="mt-4 text-sm font-semibold text-zinc-900 dark:text-white">Sin notificaciones</h3>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Todo al corriente. No hay novedades pendientes.</p>
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>
