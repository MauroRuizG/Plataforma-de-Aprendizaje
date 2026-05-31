<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-zinc-50/70 dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 antialiased font-sans">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-white dark:bg-zinc-900 dark:border-zinc-900 dark:border-zinc-800/50">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group :heading="__('Platform')" class="grid">
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>

                    @can('admin')
                        <flux:sidebar.item icon="users" :href="route('users.index')" :current="request()->routeIs('users.*')" wire:navigate>
                            {{ __('Gestionar Usuarios') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="book-open" :href="route('courses.index')" :current="request()->routeIs('courses.*')" wire:navigate>
                            {{ __('Gestionar Cursos') }}
                        </flux:sidebar.item>
                    @endcan

                    @can('docente')
                        <flux:sidebar.item icon="book-open" :href="route('courses.index')" :current="request()->routeIs('courses.*')" wire:navigate>
                            {{ __('Mis Cursos Impartidos') }}
                        </flux:sidebar.item>
                    @endcan

                    @can('alumno')
                        <flux:sidebar.item icon="book-open" :href="route('courses.index')" :current="request()->routeIs('courses.*')" wire:navigate>
                            {{ __('Oferta Educativa') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="bookmark" :href="route('my-courses.index')" :current="request()->routeIs('my-courses.*')" wire:navigate>
                            {{ __('Mis Cursos') }}
                        </flux:sidebar.item>
                    @endcan
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            <flux:sidebar.nav>
                @php
                    $unreadCount = auth()->user()->notifications()->where('read', false)->count();
                @endphp
                <flux:sidebar.item icon="bell" :href="route('notifications.index')" :current="request()->routeIs('notifications.*')" wire:navigate>
                    {{ __('Notificaciones') }}
                    @if($unreadCount > 0)
                        <flux:badge size="sm" variant="danger" class="ms-auto bg-rose-600 text-white rounded-full text-[10px] py-0.5 px-1.5">{{ $unreadCount }}</flux:badge>
                    @endif
                </flux:sidebar.item>
            </flux:sidebar.nav>

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            @php
                $unreadCount = auth()->user()->notifications()->where('read', false)->count();
            @endphp
            <a href="{{ route('notifications.index') }}" wire:navigate class="relative p-2 text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-white mr-2">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75v-.7V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                </svg>
                @if($unreadCount > 0)
                    <span class="absolute top-1 right-1 block h-2.5 w-2.5 rounded-full bg-rose-600 ring-2 ring-white dark:ring-zinc-900"></span>
                @endif
            </a>

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.heading>{{ __('Apariencia') }}</flux:menu.heading>
                    <div class="px-2 py-1.5" x-data>
                        <div class="flex items-center justify-between rounded-lg bg-zinc-100 p-1 dark:bg-zinc-800">
                            <button 
                                type="button" 
                                x-on:click="$flux.appearance = 'light'" 
                                :class="$flux.appearance === 'light' ? 'bg-white text-zinc-900 shadow-xs dark:bg-zinc-700 dark:text-white' : 'text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200'"
                                class="flex flex-1 items-center justify-center rounded-md py-1 text-xs font-medium transition-all cursor-pointer"
                            >
                                <flux:icon name="sun" class="size-4 mr-1" />
                                <span class="text-[10px]">Claro</span>
                            </button>
                            <button 
                                type="button" 
                                x-on:click="$flux.appearance = 'dark'" 
                                :class="$flux.appearance === 'dark' ? 'bg-white text-zinc-900 shadow-xs dark:bg-zinc-700 dark:text-white' : 'text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200'"
                                class="flex flex-1 items-center justify-center rounded-md py-1 text-xs font-medium transition-all cursor-pointer"
                            >
                                <flux:icon name="moon" class="size-4 mr-1" />
                                <span class="text-[10px]">Oscuro</span>
                            </button>
                            <button 
                                type="button" 
                                x-on:click="$flux.appearance = 'system'" 
                                :class="$flux.appearance === 'system' ? 'bg-white text-zinc-900 shadow-xs dark:bg-zinc-700 dark:text-white' : 'text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200'"
                                class="flex flex-1 items-center justify-center rounded-md py-1 text-xs font-medium transition-all cursor-pointer"
                            >
                                <flux:icon name="computer-desktop" class="size-4 mr-1" />
                                <span class="text-[10px]">Sist</span>
                            </button>
                        </div>
                    </div>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
