<x-layouts.auth>
    <div class="flex flex-col gap-6 bg-gradient-to-b from-purple-100 via-purple-50 to-white dark:from-purple-900 dark:via-purple-800 dark:to-gray-900 p-8 rounded-xl shadow-lg min-h-screen justify-center items-center">
        <x-auth-header 
            :title="__('Create an account')" 
            :description="__('Enter your details below to create your account')" 
            class="text-purple-700 dark:text-purple-300"
        />

        <!-- Session Status -->
        <x-auth-session-status class="text-center text-purple-600 dark:text-purple-400" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6 w-full max-w-md">
            @csrf

            <!-- Name -->
            <flux:input
                name="name"
                :label="__('Name')"
                :value="old('name')"
                type="text"
                required
                autofocus
                autocomplete="name"
                :placeholder="__('Full name')"
                class="focus:ring-purple-500 border-purple-300 dark:border-purple-600 dark:bg-purple-900 dark:text-white"
            />

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Email address')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
                class="focus:ring-purple-500 border-purple-300 dark:border-purple-600 dark:bg-purple-900 dark:text-white"
            />

            <!-- Password -->
            <flux:input
                name="password"
                :label="__('Password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Password')"
                viewable
                class="focus:ring-purple-500 border-purple-300 dark:border-purple-600 dark:bg-purple-900 dark:text-white"
            />

            <!-- Confirm Password -->
            <flux:input
                name="password_confirmation"
                :label="__('Confirm password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Confirm password')"
                viewable
                class="focus:ring-purple-500 border-purple-300 dark:border-purple-600 dark:bg-purple-900 dark:text-white"
            />

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full bg-purple-600 hover:bg-purple-700 text-white">
                    {{ __('Create account') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-purple-700 dark:text-purple-400">
            <span>{{ __('Already have an account?') }}</span>
            <flux:link :href="route('login')" wire:navigate class="underline hover:text-purple-900 dark:hover:text-purple-200">
                {{ __('Log in') }}
            </flux:link>
        </div>
    </div>
</x-layouts.auth>
