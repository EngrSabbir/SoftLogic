<div class="min-h-screen py-6 sm:py-8 lg:py-10">
    <div class="mx-auto max-w-3x px-4 sm:px-6 lg:px-8">

        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center gap-3 sm:gap-4">
                <div class="h-12 w-12 sm:h-14 sm:w-14 rounded-lg bg-blue-600 flex items-center justify-center shadow-md">
                    <svg class="h-7 w-7 sm:h-8 sm:w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ __('Edit User') }}</h1>
                    <p class="text-sm text-slate-600 mt-1">{{ __('Update user information') }}</p>
                </div>
            </div>
        </div>

        <!-- Main Form Card -->
        <div class="rounded-lg border border-slate-200 bg-white shadow-md overflow-hidden">
            <form wire:submit.prevent="save" class="space-y-6 p-6 sm:p-8">

                <!-- User Information Section -->
                <div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <!-- Full Name -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Full Name') }}
                                <span class="text-red-600">*</span>
                            </label>
                            <input
                                type="text"
                                id="name"
                                wire:model.defer="name"
                                placeholder="{{ __('John Doe') }}"
                                autocomplete="off"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-500 text-sm transition-all duration-200 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/10 hover:border-slate-400"
                            />
                            @error('name')
                                <p class="mt-1.5 text-xs text-red-600 bg-red-50 px-2.5 py-1.5 rounded">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Email Address') }}
                                <span class="text-red-600">*</span>
                            </label>
                            <input
                                type="email"
                                id="email"
                                wire:model.defer="email"
                                placeholder="{{ __('user@example.com') }}"
                                autocomplete="off"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-500 text-sm transition-all duration-200 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/10 hover:border-slate-400"
                            />
                            @error('email')
                                <p class="mt-1.5 text-xs text-red-600 bg-red-50 px-2.5 py-1.5 rounded">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password (Optional) -->
                        <div>
                            <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('New Password') }}
                                <span class="text-slate-500 text-xs font-normal">({{ __('optional') }})</span>
                            </label>
                            <input
                                type="password"
                                id="password"
                                wire:model.defer="password"
                                placeholder="{{ __('Min 8 characters') }}"
                                autocomplete="off"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-500 text-sm transition-all duration-200 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/10 hover:border-slate-400"
                            />
                            @error('password')
                                <p class="mt-1.5 text-xs text-red-600 bg-red-50 px-2.5 py-1.5 rounded">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Confirm Password') }}
                            </label>
                            <input
                                type="password"
                                id="password_confirmation"
                                wire:model.defer="password_confirmation"
                                placeholder="{{ __('Re-enter password') }}"
                                autocomplete="off"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-500 text-sm transition-all duration-200 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/10 hover:border-slate-400"
                            />
                            @error('password_confirmation')
                                <p class="mt-1.5 text-xs text-red-600 bg-red-50 px-2.5 py-1.5 rounded">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Role -->
                        <div>
                            <label for="role" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Role') }}
                                <span class="text-red-600">*</span>
                            </label>
                            <select
                                id="role"
                                wire:model.defer="role"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm transition-all duration-200 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/10 hover:border-slate-400 cursor-pointer"
                            >
                                <option value="">{{ __('Select a role') }}</option>
                                <option value="employee">{{ __('Employee') }}</option>
                                <option value="manager">{{ __('Manager') }}</option>
                                <option value="admin">{{ __('Admin') }}</option>
                                <option value="super_admin">{{ __('Super Admin') }}</option>
                            </select>
                            @error('role')
                                <p class="mt-1.5 text-xs text-red-600 bg-red-50 px-2.5 py-1.5 rounded">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Company -->
                        <div>
                            <label for="company_id" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Assign Company') }}
                            </label>
                            <select
                                id="company_id"
                                wire:model.defer="company_id"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-900 text-sm transition-all duration-200 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/10 hover:border-slate-400 cursor-pointer"
                            >
                                <option value="">{{ __('Select a company (optional)') }}</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                @endforeach
                            </select>
                            @error('company_id')
                                <p class="mt-1.5 text-xs text-red-600 bg-red-50 px-2.5 py-1.5 rounded">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="border-t border-slate-200"></div>

                <!-- Account Status Section -->
                <div>
                    <h3 class="text-base font-semibold text-slate-900 mb-4">{{ __('Account Status') }}</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <!-- Active -->
                        <label class="flex items-center gap-3 p-4 border-2 rounded-lg cursor-pointer transition-all hover:border-green-300 {{ $is_active ? 'border-green-500 bg-green-50' : 'border-slate-200' }}">
                            <input
                                type="radio"
                                wire:model.live="is_active"
                                name="status"
                                value="1"
                                class="h-4 w-4 border-2 border-slate-300 text-green-600 focus:ring-2 focus:ring-green-200"
                            />
                            <div>
                                <span class="text-sm font-semibold text-slate-900">{{ __('Active') }}</span>
                                <p class="text-xs text-slate-600">{{ __('User can access') }}</p>
                            </div>
                        </label>

                        <!-- Inactive -->
                        <label class="flex items-center gap-3 p-4 border-2 rounded-lg cursor-pointer transition-all hover:border-red-300 {{ !$is_active ? 'border-red-500 bg-red-50' : 'border-slate-200' }}">
                            <input
                                type="radio"
                                wire:model.live="is_active"
                                name="status"
                                value="0"
                                class="h-4 w-4 border-2 border-slate-300 text-red-600 focus:ring-2 focus:ring-red-200"
                            />
                            <div>
                                <span class="text-sm font-semibold text-slate-900">{{ __('Inactive') }}</span>
                                <p class="text-xs text-slate-600">{{ __('User cannot access') }}</p>
                            </div>
                        </label>

                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row items-center gap-3 pt-4 border-t border-slate-200">
                    <button
                        type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-lg shadow-md hover:shadow-lg transition-all duration-200 hover:scale-105 active:scale-95"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ __('Update User') }}
                    </button>
                    <a
                        href="{{ route('users.index') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-800 font-semibold text-sm rounded-lg shadow-sm transition-all duration-200 active:scale-95"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        {{ __('Cancel') }}
                    </a>
                </div>

            </form>
        </div>

    </div>
</div>
