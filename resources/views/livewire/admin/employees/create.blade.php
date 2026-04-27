<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-50 py-12">
    <div class="mx-auto px-4 sm:px-6 lg:px-8">
    <flux:heading size="xl" level="1">
        {{ __('Create New Employee') }}
        </flux:heading>
        <flux:subheading size="lg" class="mb-6">
            {{ __('Fill in the details below to add a new employee to the system.') }}
        </flux:subheading>
        <flux:separator variant="subtle"/>
        <!-- Main Form Card -->
        <div class="rounded-2xl border border-slate-200 bg-white shadow-lg overflow-hidden">
            <form wire:submit.prevent="save" class="space-y-8 p-8">

                <!-- Basic Information Section -->
                <div>
                    <div class="space-y-5">
                        <!-- First Name -->
                        <div>
                            <label for="first_name" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('First Name') }}
                                <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="first_name"
                                wire:model.live="first_name"
                                placeholder="{{ __('e.g., John') }}"
                                autocomplete="off"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-400 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            />
                            @error('first_name')
                                <span class="mt-2 inline-flex items-center gap-1 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-md">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <!-- Create Login Toggle -->
                        <div class="flex items-center space-x-3">
                            <input
                                type="checkbox"
                                id="create_login"
                                wire:model.live="create_login"
                                class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-slate-300 rounded"
                            />
                            <label for="create_login" class="text-sm font-medium text-slate-700 cursor-pointer">
                                {{ __('Create login credentials for this employee') }}
                            </label>
                        </div>

                        <!-- Login Info Section (Shown when toggle is enabled) -->
                        @if($create_login)
                            <div class="space-y-5 p-4 bg-slate-50 rounded-lg border border-slate-200">
                                <h4 class="text-sm font-semibold text-slate-800 mb-3">{{ __('Login Information') }}</h4>
                                
                                <!-- Password -->
                                <div>
                                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                                        {{ __('Password') }}
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        type="password"
                                        id="password"
                                        wire:model.live="password"
                                        placeholder="{{ __('Enter a secure password') }}"
                                        autocomplete="new-password"
                                        class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-400 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                    />
                                    @error('password')
                                        <span class="mt-2 inline-flex items-center gap-1 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-md">
                                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <!-- Role -->
                        <div>
                            <label for="role" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Role') }}
                                <span class="text-red-500">*</span>
                            </label>
                            <select
                                id="role"
                                wire:model.live="role"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            >
                                @foreach($roleOptions as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('role')
                                <span class="mt-2 inline-flex items-center gap-1 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-md">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                            </div>
                        @endif

                        <!-- Last Name -->
                        <div>
                            <label for="last_name" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Last Name') }}
                                <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="last_name"
                                wire:model.live="last_name"
                                placeholder="{{ __('e.g., Doe') }}"
                                autocomplete="off"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-400 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            />
                            @error('last_name')
                                <span class="mt-2 inline-flex items-center gap-1 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-md">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Email Address') }}
                                <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="email"
                                id="email"
                                wire:model.live="email"
                                placeholder="{{ __('e.g., john.doe@company.com') }}"
                                autocomplete="off"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-400 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            />
                            @error('email')
                                <span class="mt-2 inline-flex items-center gap-1 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-md">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Phone Number') }}
                                <span class="text-slate-400 text-xs">({{ __('Optional') }})</span>
                            </label>
                            <input
                                type="text"
                                id="phone"
                                wire:model.live="phone"
                                placeholder="{{ __('e.g., +1 (555) 123-4567') }}"
                                autocomplete="off"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-400 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            />
                            @error('phone')
                                <span class="mt-2 inline-flex items-center gap-1 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-md">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-200"></div>

                <!-- Department & Designation Section -->
                <div>
                    <h3 class="text-lg font-bold text-slate-900 mb-6">📋 {{ __('Position Information') }}</h3>
                    <div class="space-y-5">
                        <!-- Department -->
                        <div>
                            <label for="department_id" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Department') }}
                                <span class="text-red-500">*</span>
                            </label>
                            <select
                                id="department_id"
                                wire:model.live="department_id"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            >
                                <option value="">{{ __('Select Department') }}</option>
                                @foreach($departments as $id => $name)
                                    <option value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                            @error('department_id')
                                <span class="mt-2 inline-flex items-center gap-1 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-md">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <!-- Designation -->
                        <div>
                            <label for="designation_id" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Designation') }}
                                <span class="text-red-500">*</span>
                            </label>
                            <select
                                id="designation_id"
                                wire:model.live="designation_id"
                                @disabled(empty($department_id))
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 disabled:bg-slate-100 disabled:text-slate-500 disabled:cursor-not-allowed"
                            >
                                <option value="">{{ __('Select Designation') }}</option>
                                @foreach($designations as $id => $name)
                                    <option value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                            @error('designation_id')
                                <span class="mt-2 inline-flex items-center gap-1 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-md">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-200"></div>

                <!-- Address Section -->
                <div>
                    <h3 class="text-lg font-bold text-slate-900 mb-6">📍 {{ __('Address') }}</h3>
                    <div>
                        <label for="address" class="block text-sm font-semibold text-slate-700 mb-2">
                            {{ __('Address') }}
                            <span class="text-slate-400 text-xs">({{ __('Optional') }})</span>
                        </label>
                        <textarea
                            id="address"
                            wire:model.live="address"
                            rows="4"
                            placeholder="{{ __('123 Main Street, City, State, Country') }}"
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-400 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        ></textarea>
                        @error('address')
                            <span class="mt-2 inline-flex items-center gap-1 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-md">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center gap-3 pt-6 border-t border-slate-200">
                    <button type="submit" style="background-color: #428bca; border-color: #428bca;" class="inline-flex items-center justify-center gap-2 px-6 py-3 text-white font-semibold rounded-lg shadow-md transition-all duration-200 transform hover:scale-105 hover:shadow-lg" onmouseover="this.style.backgroundColor='#3878b4'; this.style.borderColor='#3878b4';" onmouseout="this.style.backgroundColor='#428bca'; this.style.borderColor='#428bca';">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        {{ __('Create Employee') }}
                    </button>
                    <a href="{{ route('employees.index') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-slate-200 hover:bg-slate-300 text-slate-800 font-semibold rounded-lg shadow-sm transition-all duration-200">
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
