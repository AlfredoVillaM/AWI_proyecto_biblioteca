<x-layouts.auth>
    <div class="flex flex-col gap-6 p-6 lg:p-8 rounded-lg shadow-lg bg-gradient-to-b from-purple-100 via-purple-50 to-white dark:from-purple-900 dark:via-purple-800 dark:to-gray-900">
        <x-auth-header :title="__('Ingresa a tu Cuenta')" :description="__('Escribe tu correo y contraseña para entrar')" class="text-purple-700 dark:text-purple-300"/>
        
        <!-- Session Status -->
        <x-auth-session-status class="text-center text-purple-600 dark:text-purple-300" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Correo Electrónico')"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="correo@ejemplo.com"
                class="focus:ring-purple-500 border-purple-300 dark:border-purple-600 dark:bg-[#161615] dark:text-white"
            />

            <!-- Password -->
            <div class="relative">
                <flux:input
                    name="password"
                    :label="__('Contraseña')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Contraseña')"
                    viewable
                    class="focus:ring-purple-500 border-purple-300 dark:border-purple-600 dark:bg-[#161615] dark:text-white"
                />

                @if (Route::has('password.request'))
                    <flux:link 
                        class="absolute top-0 text-sm end-0 text-purple-600 hover:text-purple-700 dark:text-purple-300 dark:hover:text-purple-400" 
                        :href="route('password.request')" 
                        wire:navigate
                    >
                        {{ __('¿Olvidaste tu contraseña?') }}
                    </flux:link>
                @endif
            </div>

            <!-- Remember Me -->
            <flux:checkbox 
                name="remember" 
                :label="__('Recuérdame')" 
                :checked="old('remember')" 
                class="text-purple-600 dark:text-purple-300"
            />

            <div class="flex items-center justify-end">
                <flux:button 
                    variant="primary" 
                    type="submit" 
                    class="w-full bg-purple-600 hover:bg-purple-700 text-white dark:bg-purple-500 dark:hover:bg-purple-600 shadow-lg shadow-purple-300/40 dark:shadow-purple-900/50 transition-all cursor-pointer"
                    data-test="login-button"
                >
                    {{ __('Ingresar') }}
                </flux:button>
            </div>
        </form>

        @if (Route::has('register'))
            <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-purple-700 dark:text-purple-300">
                <span>{{ __('¿No tienes una cuenta?') }}</span>
                <flux:link 
                    :href="route('register')" 
                    wire:navigate
                    class="text-purple-600 hover:text-purple-700 dark:text-purple-300 dark:hover:text-purple-400"
                >
                    {{ __('Regístrate') }}
                </flux:link>
            </div>
        @endif
    </div>
</x-layouts.auth>