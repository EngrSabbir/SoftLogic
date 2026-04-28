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
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ __('Edit Company') }}</h1>
                    <p class="text-sm text-slate-600 mt-1">{{ __('Update company information') }}</p>
                </div>
            </div>
        </div>

        <!-- Main Form Card -->
        <div class="rounded-lg border border-slate-200 bg-white shadow-md overflow-hidden">
            <form wire:submit.prevent="save" class="space-y-6 p-6 sm:p-8">

                <!-- Company Information Section -->
                <div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <!-- Company Name -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Company Name') }}
                                <span class="text-red-600">*</span>
                            </label>
                            <input
                                type="text"
                                id="name"
                                wire:model.defer="name"
                                placeholder="{{ __('Enter company name') }}"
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
                                placeholder="{{ __('company@example.com') }}"
                                autocomplete="off"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-500 text-sm transition-all duration-200 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/10 hover:border-slate-400"
                            />
                            @error('email')
                                <p class="mt-1.5 text-xs text-red-600 bg-red-50 px-2.5 py-1.5 rounded">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Website -->
                        <div class="sm:col-span-2">
                            <label for="website" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Website') }}
                                <span class="text-slate-500 text-xs font-normal">({{ __('optional') }})</span>
                            </label>
                            <input
                                type="url"
                                id="website"
                                wire:model.defer="website"
                                placeholder="{{ __('https://www.company.com') }}"
                                autocomplete="off"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-500 text-sm transition-all duration-200 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/10 hover:border-slate-400"
                            />
                            @error('website')
                                <p class="mt-1.5 text-xs text-red-600 bg-red-50 px-2.5 py-1.5 rounded">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="border-t border-slate-200"></div>

                <!-- Logo Upload Section -->
                <div>
                    <h3 class="text-base font-semibold text-slate-900 mb-4">{{ __('Company Logo') }}</h3>

                    <div class="flex flex-col sm:flex-row gap-6">
                        <!-- Current Logo -->
                        @if($company->logo)
                            <div class="flex flex-col items-center">
                                <img src="{{ $company->logo_url }}" alt="Current logo" class="h-20 w-20 rounded-lg border-2 border-slate-300 object-contain shadow-sm mb-2" />
                                <span class="text-xs text-slate-500">{{ __('Current Logo') }}</span>
                            </div>
                        @else
                            <div class="flex flex-col items-center text-center">
                                <div class="h-20 w-20 rounded-lg border-2 border-dashed border-slate-300 flex items-center justify-center bg-slate-50">
                                    <svg class="h-8 w-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <span class="text-xs text-slate-500 mt-2">{{ __('No logo') }}</span>
                            </div>
                        @endif

                        <!-- Logo Upload -->
                        <div class="flex-1">
                            <label for="logo" class="block">
                                <div class="relative flex items-center justify-center rounded-lg border-2 border-dashed border-slate-300 bg-slate-50 px-4 py-6 transition-all duration-200 hover:border-blue-400 hover:bg-blue-50 cursor-pointer">
                                    <div class="text-center">
                                        <svg class="mx-auto h-10 w-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <p class="mt-2 text-xs font-semibold text-slate-700">{{ __('Click or drag logo') }}</p>
                                        <p class="text-xs text-slate-500">{{ __('PNG, JPG - Max 2MB') }}</p>
                                    </div>
                                    <input
                                        type="file"
                                        id="logo"
                                        wire:model="logo"
                                        accept="image/jpeg,image/png,image/jpg"
                                        class="absolute inset-0 cursor-pointer opacity-0"
                                    />
                                </div>
                            </label>

                            @if($logo)
                                <div class="mt-3 p-3 rounded-lg border border-blue-200 bg-blue-50">
                                    <p class="text-xs font-semibold text-blue-900 mb-2">{{ __('New Logo Preview') }}</p>
                                    <img
                                        src="{{ $logo->temporaryUrl() }}"
                                        alt="New logo"
                                        class="h-16 w-16 rounded border border-blue-300 object-cover"
                                    />
                                </div>
                            @endif

                            @error('logo')
                                <p class="mt-1.5 text-xs text-red-600 bg-red-50 px-2.5 py-1.5 rounded">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-200"></div>

                <!-- Company Status Section -->
                <div>
                    <h3 class="text-base font-semibold text-slate-900 mb-4">{{ __('Company Status') }}</h3>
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
                                <p class="text-xs text-slate-600">{{ __('Company is operational') }}</p>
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
                                <p class="text-xs text-slate-600">{{ __('Company is paused') }}</p>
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
                        {{ __('Update Company') }}
                    </button>
                    <a
                        href="{{ route('companies.index') }}"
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
