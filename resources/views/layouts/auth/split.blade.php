<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-zinc-50 antialiased dark:bg-linear-to-b dark:from-zinc-950 dark:to-zinc-900">
    <div
        class="relative grid h-dvh flex-col items-center justify-center px-8 sm:px-0 lg:max-w-none lg:grid-cols-2 lg:px-0">
        <!-- Panel Izquierdo: Diseño e Inspiración -->
        <div
            class="relative hidden h-full flex-col p-10 text-white lg:flex border-e border-zinc-200 dark:border-zinc-800 overflow-hidden bg-zinc-950">
            <!-- Fondo sólido oscuro -->
            <div class="absolute inset-0 bg-zinc-950"></div>

            <!-- Contenido superior: Logo y Nombre -->
            <a href="{{ route('home') }}"
                class="relative z-20 flex items-center gap-3 text-xl font-semibold tracking-tight text-white"
                wire:navigate>
                <span
                    class="flex h-10 w-10 items-center justify-center rounded-lg bg-zinc-900 border border-zinc-800 text-indigo-500 shadow-sm">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25A8.967 8.967 0 0118 3.75c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                </span>
                <span>Portal Académico</span>
            </a>

            <!-- Ilustración/Detalle Educativo en el Centro -->
            <div class="relative z-20 my-auto flex flex-col items-center justify-center text-center px-6">
                <div class="mb-5">
                    <div
                        class="relative flex h-20 w-20 items-center justify-center rounded-xl bg-zinc-900 border border-zinc-800 text-indigo-400">
                        <svg class="size-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>

                    </div>
                </div>
                <h2 class="text-xl font-bold tracking-tight text-white mb-2">¡Bienvenido!</h2>
                <p class="text-zinc-400 max-w-sm text-sm">Gestiona tus cursos, consulta avisos y realiza el seguimiento
                    académico desde una interfaz unificada.</p>
            </div>

            @php
            $quotes = [
            [
            'quote' => 'La educación es el arma más poderosa que puedes usar para cambiar el mundo.',
            'author' => 'Nelson Mandela'
            ],
            [
            'quote' => 'El aprendizaje es un tesoro que seguirá a su dueño a todas partes.',
            'author' => 'Proverbio Chino'
            ],
            [
            'quote' => 'La mente no es un vaso para llenar, sino un fuego para encender.',
            'author' => 'Plutarco'
            ],
            [
            'quote' => 'Nunca consideres el estudio como una obligación, sino como una oportunidad para penetrar en el
            bello y maravilloso mundo del saber.',
            'author' => 'Albert Einstein'
            ],
            [
            'quote' => 'Aprender sin reflexionar es malgastar la energía.',
            'author' => 'Confucio'
            ],
            [
            'quote' => 'La educación no es preparación para la vida; la educación es la vida misma.',
            'author' => 'John Dewey'
            ],
            [
            'quote' => 'El arte supremo del maestro es despertar el placer de la expresión creativa y el conocimiento.',
            'author' => 'Albert Einstein'
            ]
            ];
            $selected = $quotes[array_rand($quotes)];
            $message = $selected['quote'];
            $author = $selected['author'];
            @endphp

            <!-- Citas Inspiradoras con Card Sobria -->
            <div class="relative z-20 mt-auto">
                <blockquote class="space-y-3 bg-zinc-900/40 border border-zinc-800/80 p-5 rounded-xl">
                    <p class="text-sm font-medium leading-relaxed italic text-zinc-300">&ldquo;{{ trim($message)
                        }}&rdquo;</p>
                    <footer class="text-[10px] text-zinc-500 font-semibold tracking-wider uppercase">— {{ trim($author)
                        }}</footer>
                </blockquote>
            </div>
        </div>

        <!-- Panel Derecho: Formulario de Autenticación -->
        <div class="w-full lg:p-8 py-12">
            <div class="mx-auto flex w-full flex-col justify-center space-y-6 sm:w-[400px]">
                <!-- Logo para móviles -->
                <a href="{{ route('home') }}" class="z-20 flex flex-col items-center gap-2 font-medium lg:hidden"
                    wire:navigate>
                    <span
                        class="flex h-11 w-11 items-center justify-center rounded-xl bg-zinc-100 border border-zinc-200 dark:bg-zinc-900 dark:border-zinc-800 text-indigo-600 dark:text-indigo-450 mb-2">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25A8.967 8.967 0 0118 3.75c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                    </span>
                    <span class="text-xl font-bold tracking-tight text-zinc-950 dark:text-white">Portal Académico</span>
                </a>

                {{ $slot }}
            </div>
        </div>
    </div>

    @persist('toast')
    <flux:toast.group>
        <flux:toast />
    </flux:toast.group>
    @endpersist

    @fluxScripts
</body>

</html>