<x-layouts.auth>
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('SoftLogic Limited')" :description="__('Administrator Control Panel')" />
<flux:separator variant="subtle"/>
        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Email Address -->
            <div class="space-y-1">
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                    {{ __('Email address') }}
                    <span class="text-red-500">*</span>
                </label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                    autocomplete="email" placeholder="{{ __('e.g., email@example.com') }}"
                    class="w-full px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-400 transition-all duration-200
               focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            </div>


            <!-- Password -->
            <div class="space-y-1 relative">
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                    {{ __('Password') }}
                    <span class="text-red-500">*</span>
                </label>

                <input id="password" name="password" type="password" required autocomplete="current-password"
                    placeholder="{{ __('Password') }}"
                    class="w-full px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-400 transition-all duration-200
               focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
            </div>

            {{-- <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full" data-test="login-button">
                    {{ __('Log in') }}
                </flux:button>
            </div> --}}
              <button type="submit" style="background-color: #428bca; border-color: #428bca;" class="inline-flex items-center justify-center gap-2 px-6 py-2 text-white font-semibold rounded-lg shadow-md transition-all duration-200 transform hover:scale-105 hover:shadow-lg" onmouseover="this.style.backgroundColor='#3878b4'; this.style.borderColor='#3878b4';" onmouseout="this.style.backgroundColor='#428bca'; this.style.borderColor='#428bca';">
                {{ __('Log in') }}
            </button>
        </form>

        {{-- @if (Route::has('register'))
            <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-zinc-600 dark:text-zinc-400">
                <span>{{ __('Don\'t have an account?') }}</span>
                <flux:link :href="route('register')" wire:navigate>{{ __('Sign up') }}</flux:link>
            </div>
        @endif --}}
    </div>
</x-layouts.auth>
