<x-layouts::auth :title="__('¿Olvidaste tu contraseña?')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('¿Olvidaste tu contraseña?')" :description="__('Ingresa tu correo electrónico para recibir un enlace de restablecimiento de contraseña')" />

        <!-- Estado de la Sesión -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Correo Electrónico -->
            <flux:input
                name="email"
                :label="__('Correo electrónico')"
                type="email"
                required
                autofocus
                placeholder="correo@ejemplo.com"
            />

            <flux:button variant="primary" type="submit" class="w-full" data-test="email-password-reset-link-button">
                {{ __('Enviar enlace de restablecimiento') }}
            </flux:button>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-400">
            <span>{{ __('O volver al') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('inicio de sesión') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
