<x-layouts.auth>
    <div class="flex flex-col gap-6 p-6 lg:p-8 rounded-lg shadow-lg"
         style="background: linear-gradient(135deg, #f3e5ff 0%, #e0c3fc 100%);">
        
        {{-- Título y descripción en morado --}}
        <x-auth-header 
            :title="__('Log in to your account')" 
            :description="__('Enter your email and password below to log in')" 
            class="text-purple-700 dark:text-purple-300"
        />

        <!-- Session Status -->
        <x-auth-session-status 
            class="text-center text-purple-600 dark:text-purple-300" 
            :status="session('status')" 
        />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Email address')"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="email@example.com"
                class="focus:ring-purple-500 border-purple-300 dark:border-purple-600 dark:bg-[#161615] dark:text-white"
            />

            <!-- Password -->
            <div class="relative">
                <flux:input
                    name="password"
                    :label="__('Password')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Password')"
                    viewable
                    class="focus:ring-purple-500 border-purple-300 dark:border-purple-600 dark:bg-[#161615] dark:text-white"
                />

                @if (Route::has('password.request'))
                    <flux:link 
                        class="absolute top-0 text-sm end-0 text-purple-600 hover:text-purple-700 dark:text-purple-300 dark:hover:text-purple-400" 
                        :href="route('password.request')" 
                        wire:navigate
                    >
                        {{ __('Forgot your password?') }}
                    </flux:link>
                @endif
            </div>

            <!-- Remember Me -->
            <flux:checkbox 
                name="remember" 
                :label="__('Remember me')" 
                :checked="old('remember')" 
                class="text-purple-600 dark:text-purple-300"
            />

            <div class="flex items-center justify-end">
                <flux:button 
                    variant="primary" 
                    type="submit" 
                    class="w-full bg-purple-600 hover:bg-purple-700 text-white dark:bg-purple-500 dark:hover:bg-purple-600 shadow-lg shadow-purple-300/40 dark:shadow-purple-900/50 transition-all"
                    data-test="login-button"
                >
                    {{ __('Log in') }}
                </flux:button>
            </div>
        </form>

        {{-- Link a registro --}}
        @if (Route::has('register'))
            <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-purple-700 dark:text-purple-300">
                <span>{{ __('Don\'t have an account?') }}</span>
                <flux:link 
                    :href="route('register')" 
                    wire:navigate
                    class="text-purple-600 hover:text-purple-700 dark:text-purple-300 dark:hover:text-purple-400"
                >
                    {{ __('Sign up') }}
                </flux:link>
            </div>
        @endif

    </div>
</x-layouts.auth>
