<flux:dropdown position="bottom" align="start">
    <flux:sidebar.profile
        :name="auth()->user()->name"
        :initials="auth()->user()->initials()"
        icon:trailing="chevrons-up-down"
        data-test="sidebar-menu-button"
    />

    <flux:menu>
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
        <flux:menu.separator />
        <flux:menu.heading>{{ __('Apariencia') }}</flux:menu.heading>
        <div class="px-2 py-1.5" x-data>
            <div class="flex items-center justify-between rounded-lg bg-zinc-100 p-1 dark:bg-zinc-800">
                <button 
                    type="button" 
                    x-on:click="$flux.appearance = 'light'" 
                    :class="$flux.appearance === 'light' ? 'bg-white text-zinc-900 shadow-xs dark:bg-zinc-700 dark:text-white' : 'text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200'"
                    class="flex flex-1 items-center justify-center rounded-md py-1 text-xs font-medium transition-all cursor-pointer"
                    title="Modo Claro"
                >
                    <flux:icon name="sun" class="size-4" />
                </button>
                <button 
                    type="button" 
                    x-on:click="$flux.appearance = 'dark'" 
                    :class="$flux.appearance === 'dark' ? 'bg-white text-zinc-900 shadow-xs dark:bg-zinc-700 dark:text-white' : 'text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200'"
                    class="flex flex-1 items-center justify-center rounded-md py-1 text-xs font-medium transition-all cursor-pointer"
                    title="Modo Oscuro"
                >
                    <flux:icon name="moon" class="size-4" />
                </button>
                <button 
                    type="button" 
                    x-on:click="$flux.appearance = 'system'" 
                    :class="$flux.appearance === 'system' ? 'bg-white text-zinc-900 shadow-xs dark:bg-zinc-700 dark:text-white' : 'text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200'"
                    class="flex flex-1 items-center justify-center rounded-md py-1 text-xs font-medium transition-all cursor-pointer"
                    title="Tema del Sistema"
                >
                    <flux:icon name="computer-desktop" class="size-4" />
                </button>
            </div>
        </div>

        <flux:menu.separator />
        <flux:menu.radio.group>
            <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                {{ __('Settings') }}
            </flux:menu.item>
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
        </flux:menu.radio.group>
    </flux:menu>
</flux:dropdown>
