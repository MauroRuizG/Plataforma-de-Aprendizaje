<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Académico - Plataforma de Aprendizaje</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fonts
    @fluxAppearance
</head>
<body class="min-h-screen bg-zinc-50 text-zinc-800 antialiased dark:bg-zinc-950 dark:text-zinc-100">

    <!-- Header -->
    <header class="sticky top-0 z-50 border-b border-zinc-200 bg-white/90 backdrop-blur dark:border-zinc-800 dark:bg-zinc-950/85">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-6">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-sm">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25A8.967 8.967 0 0118 3.75c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-zinc-950 dark:text-white">Portal Académico</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Plataforma de Aprendizaje</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-500">
                            Ir al panel
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-900">
                            Iniciar sesión
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-500">
                                Registrarse
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </header>

    <!-- Main -->
    <main class="mx-auto max-w-7xl px-6 py-12 lg:py-20">
        <div class="grid gap-8 lg:grid-cols-[1.4fr_.9fr] lg:items-center">

            <!-- Hero principal -->
            <section class="space-y-8">
                <div class="space-y-4">
                    <span class="inline-flex items-center rounded-full border border-indigo-500/20 bg-indigo-500/10 px-3 py-1 text-xs font-medium text-indigo-600 dark:text-indigo-300">
                        Sistema académico institucional
                    </span>

                    <div class="space-y-3">
                        <h1 class="max-w-3xl text-4xl font-bold tracking-tight text-zinc-950 dark:text-white sm:text-5xl">
                            Gestiona cursos, avisos y seguimiento académico desde un solo lugar.
                        </h1>

                        <p class="max-w-2xl text-base leading-7 text-zinc-600 dark:text-zinc-400 sm:text-lg">
                            Plataforma orientada a la administración de cursos presenciales para estudiantes y docentes.
                            Accede a tus clases, consulta información importante y da seguimiento a la actividad académica.
                        </p>
                    </div>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-500">
                            Entrar al panel
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-500">
                            Acceder al sistema
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="inline-flex items-center justify-center rounded-lg border border-zinc-300 px-5 py-3 text-sm font-semibold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-900">
                                Crear cuenta
                            </a>
                        @endif
                    @endauth
                </div>

                <!-- Resumen funcional -->
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
                        <p class="text-sm font-semibold text-zinc-900 dark:text-white">Cursos</p>
                        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">
                            Consulta, administra o inscríbete a la oferta disponible.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
                        <p class="text-sm font-semibold text-zinc-900 dark:text-white">Avisos</p>
                        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">
                            Recibe información relevante relacionada con tus clases.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
                        <p class="text-sm font-semibold text-zinc-900 dark:text-white">Seguimiento</p>
                        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">
                            Da continuidad a tu actividad académica de forma ordenada.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Panel lateral -->
            <aside class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Acceso</p>
                            <h2 class="text-xl font-semibold text-zinc-950 dark:text-white">Portal Académico</h2>
                        </div>
                        <span class="rounded-full bg-indigo-500/10 px-3 py-1 text-xs font-medium text-indigo-600 dark:text-indigo-300">
                            Activo
                        </span>
                    </div>

                    <div class="space-y-4">
                        <div class="rounded-2xl border border-zinc-200 p-4 dark:border-zinc-800">
                            <p class="text-sm font-semibold text-zinc-900 dark:text-white">Estudiantes</p>
                            <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">
                                Acceso a clases, avisos, inscripciones y seguimiento escolar.
                            </p>
                        </div>

                        <div class="rounded-2xl border border-zinc-200 p-4 dark:border-zinc-800">
                            <p class="text-sm font-semibold text-zinc-900 dark:text-white">Docentes</p>
                            <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">
                                Gestión de cursos, organización académica y comunicación con alumnos.
                            </p>
                        </div>

                        <div class="rounded-2xl border border-zinc-200 p-4 dark:border-zinc-800">
                            <p class="text-sm font-semibold text-zinc-900 dark:text-white">Disponibilidad</p>
                            <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">
                                Acceso centralizado para la operación del sistema escolar.
                            </p>
                        </div>
                    </div>

                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-500">
                            Continuar al panel
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-500">
                            Iniciar sesión
                        </a>
                    @endauth
                </div>
            </aside>
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-950">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-6 py-6 text-sm text-zinc-500 dark:text-zinc-400 sm:flex-row sm:items-center sm:justify-between">
            <p>Proyecto Final · Programación Web Avanzada</p>
            <p>&copy; {{ date('Y') }} Portal Académico</p>
        </div>
    </footer>
</body>
</html>