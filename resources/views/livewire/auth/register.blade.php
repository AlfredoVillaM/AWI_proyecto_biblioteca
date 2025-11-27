<x-layouts.auth>
    <div class="flex flex-col gap-6 bg-gradient-to-b from-purple-100 via-purple-50 to-white dark:from-purple-900 dark:via-purple-800 dark:to-gray-900 p-8 rounded-xl shadow-lg min-h-screen justify-center items-center">
        <x-auth-header :title="__('Crea una Cuenta')" :description="__('Escribe tus datos para crear tu cuenta')" class="text-purple-700 dark:text-purple-300"/>

        <!-- Session Status -->
        <x-auth-session-status class="text-center text-purple-600 dark:text-purple-400" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6 w-full max-w-md">
            @csrf

            <!-- Name -->
            <flux:input
                name="name"
                :label="__('Nombre')"
                :value="old('name')"
                type="text"
                required
                autofocus
                autocomplete="name"
                :placeholder="__('Nombre Completo')"
                class="focus:ring-purple-500 border-purple-300 dark:border-purple-600 dark:bg-purple-900 dark:text-white"
            />

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Correo Electrónico')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="correo@ejemplo.com"
                class="focus:ring-purple-500 border-purple-300 dark:border-purple-600 dark:bg-purple-900 dark:text-white"
            />

            <!-- Password -->
            <flux:input
                name="password"
                :label="__('Contraseña')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Contraseña')"
                viewable
                class="focus:ring-purple-500 border-purple-300 dark:border-purple-600 dark:bg-purple-900 dark:text-white"
            />

            <!-- Confirm Password -->
            <flux:input
                name="password_confirmation"
                :label="__('Confirma la Contraseña')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Confirma la Contraseña')"
                viewable
                class="focus:ring-purple-500 border-purple-300 dark:border-purple-600 dark:bg-purple-900 dark:text-white"
            />

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full bg-purple-600 hover:bg-purple-700 text-white cursor-pointer">
                    {{ __('Crear Cuenta') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-purple-700 dark:text-purple-400">
            <span>{{ __('¿Ya tienes una cuenta?') }}</span>
            <flux:link :href="route('login')" wire:navigate class="text-purple-600 hover:text-purple-700 dark:text-purple-300 dark:hover:text-purple-400">
                {{ __('Inicia Sesión') }}
            </flux:link>
        </div>
    </div>
</x-layouts.auth>