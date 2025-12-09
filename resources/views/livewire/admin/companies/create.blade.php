<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-50 py-12">
    <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
    <flux:heading size="xl" level="1">
        {{ __('Create New Company') }}
        </flux:heading>
        <flux:subheading size="lg" class="mb-6">
            {{ __('Fill in the details below to add a new company to the system.') }}
        </flux:subheading>
        <flux:separator variant="subtle"/>
        <!-- Main Form Card -->
        <div class="rounded-2xl border border-slate-200 bg-white shadow-lg overflow-hidden">
            <form wire:submit.prevent="save" class="space-y-8 p-8">

                <!-- Basic Information Section -->
                <div>
                    <div class="space-y-5">
                        <!-- Company Name -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Company Name') }}
                                <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="name"
                                wire:model.defer="name"
                                placeholder="{{ __('e.g., Tech Solutions Inc.') }}"
                                autocomplete="off"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-400 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            />
                            @error('name')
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
                                wire:model.defer="email"
                                placeholder="{{ __('e.g., info@company.com') }}"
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

                        <!-- Website -->
                        <div>
                            <label for="website" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Website') }}
                                <span class="text-slate-400 text-xs">({{ __('Optional') }})</span>
                            </label>
                            <input
                                type="url"
                                id="website"
                                wire:model.defer="website"
                                placeholder="{{ __('https://www.company.com') }}"
                                autocomplete="off"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-400 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            />
                            @error('website')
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

                <!-- Company Logo Section -->
                <div>
                    <h3 class="text-lg font-bold text-slate-900 mb-6"> {{ __('Company Logo') }}</h3>
                    <div class="space-y-4">
                        <label for="logo" class="block">
                            <div class="relative flex items-center justify-center gap-4 rounded-xl border-2 border-dashed border-slate-300 bg-gradient-to-br from-slate-50 to-slate-100 px-6 py-12 transition-all duration-200 hover:border-indigo-400 hover:from-indigo-50 hover:to-indigo-100 cursor-pointer">
                                <div class="text-center">
                                   
                                    <p class="mt-3 text-sm font-semibold text-slate-700">{{ __('Drag or click to upload logo') }}</p>
                                    <p class="text-xs text-slate-500 mt-1">{{ __('PNG, JPG, SVG - Max 2MB') }}</p>
                                </div>
                                <input
                                    type="file"
                                    id="logo"
                                    wire:model="logo"
                                    accept="image/jpeg,image/png,image/jpg,image/svg+xml"
                                    class="absolute inset-0 cursor-pointer opacity-0"
                                />
                            </div>
                        </label>

                        @if($logo)
                            <div class="rounded-lg border border-indigo-200 bg-indigo-50 p-4">
                                <p class="mb-3 text-sm font-semibold text-indigo-900">✓ {{ __('Logo Selected') }}</p>
                                <img
                                    src="{{ $logo->temporaryUrl() }}"
                                    alt="Logo preview"
                                    class="h-24 w-24 rounded-lg border-2 border-indigo-300 object-cover shadow-md"
                                />
                            </div>
                        @else
                            <p class="text-xs text-slate-500 text-center">{{ __('No logo selected') }}</p>
                        @endif

                        @error('logo')
                            <span class="inline-flex items-center gap-2 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-md">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="border-t border-slate-200"></div>

                <!-- Status Section -->
                <div>
                    <h3 class="text-lg font-bold text-slate-900 mb-6">⚙️ {{ __('Status') }}</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="flex items-center gap-3 p-4 border-2 rounded-lg cursor-pointer transition-all duration-200 @if($is_active) border-emerald-500 bg-emerald-50 @else border-slate-300 bg-white hover:border-emerald-300 @endif">
                            <input
                                type="radio"
                                wire:model.live="is_active"
                                name="status"
                                value="1"
                                class="h-5 w-5 rounded-full border-2 border-slate-300 text-emerald-600 transition-all group-hover:border-emerald-400 focus:ring-2 focus:ring-emerald-200"
                            />
                            <div>
                                <span class="text-sm font-semibold text-slate-900">{{ __('Active') }}</span>
                                <p class="text-xs text-slate-500">{{ __('Company is operational') }}</p>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 p-4 border-2 rounded-lg cursor-pointer transition-all duration-200 @if(!$is_active) border-amber-500 bg-amber-50 @else border-slate-300 bg-white hover:border-amber-300 @endif">
                            <input
                                type="radio"
                                wire:model.live="is_active"
                                name="status"
                                value="0"
                                class="h-5 w-5 rounded-full border-2 border-slate-300 text-amber-600 transition-all group-hover:border-amber-400 focus:ring-2 focus:ring-amber-200"
                            />
                            <div>
                                <span class="text-sm font-semibold text-slate-900">{{ __('Inactive') }}</span>
                                <p class="text-xs text-slate-500">{{ __('Company is paused') }}</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center gap-3 pt-6 border-t border-slate-200">
                    <button type="submit" style="background-color: #428bca; border-color: #428bca;" class="inline-flex items-center justify-center gap-2 px-6 py-3 text-white font-semibold rounded-lg shadow-md transition-all duration-200 transform hover:scale-105 hover:shadow-lg" onmouseover="this.style.backgroundColor='#3878b4'; this.style.borderColor='#3878b4';" onmouseout="this.style.backgroundColor='#428bca'; this.style.borderColor='#428bca';">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        {{ __('Create Company') }}
                    </button>
                    <a href="{{ route('companies.index') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-slate-200 hover:bg-slate-300 text-slate-800 font-semibold rounded-lg shadow-sm transition-all duration-200">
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
