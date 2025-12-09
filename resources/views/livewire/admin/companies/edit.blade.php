<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-50 py-12">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="inline-flex items-center gap-4 mb-6 p-4 rounded-xl bg-white border border-slate-200 shadow-sm">
                <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-indigo-600 to-blue-600 flex items-center justify-center text-white">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">{{ __('Edit Company') }}</h1>
                    <p class="text-sm text-slate-500">{{ __('Update company information') }}</p>
                </div>
            </div>
        </div>

        <!-- Main Form Card -->
        <div class="rounded-2xl border border-slate-200 bg-white shadow-lg overflow-hidden">
            <form wire:submit.prevent="save" class="space-y-8 p-8">

                <!-- Current Information Display Section -->
                <div>
                    <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                        <svg class="h-5 w-5 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2z" clip-rule="evenodd"></path>
                        </svg>
                        {{ __('Current Information') }}
                    </h3>

                    <div class="p-6 rounded-xl bg-gradient-to-br from-indigo-50 to-blue-50 border border-indigo-200 mb-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Company Name Current -->
                            <div class="flex items-start justify-between p-4 bg-white rounded-lg border border-slate-200">
                                <div>
                                    <span class="block text-xs font-semibold text-slate-600 mb-1">{{ __('Company Name') }}</span>
                                    <span class="text-sm text-slate-900 font-medium">{{ $company->name }}</span>
                                </div>
                            </div>

                            <!-- Email Current -->
                            <div class="flex items-start justify-between p-4 bg-white rounded-lg border border-slate-200">
                                <div>
                                    <span class="block text-xs font-semibold text-slate-600 mb-1">{{ __('Email Address') }}</span>
                                    <span class="text-sm text-slate-900 font-medium break-all">{{ $company->email }}</span>
                                </div>
                            </div>

                            <!-- Website Current -->
                            <div class="flex items-start justify-between p-4 bg-white rounded-lg border border-slate-200">
                                <div>
                                    <span class="block text-xs font-semibold text-slate-600 mb-1">{{ __('Website') }}</span>
                                    <span class="text-sm text-slate-900 font-medium">{{ $company->website ?? __('Not set') }}</span>
                                </div>
                            </div>

                            <!-- Status Current -->
                            <div class="flex items-start justify-between p-4 bg-white rounded-lg border border-slate-200">
                                <div>
                                    <span class="block text-xs font-semibold text-slate-600 mb-1">{{ __('Status') }}</span>
                                    <div class="inline-flex items-center gap-1">
                                        @if($company->is_active == 1)
                                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                                {{ __('Active') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                                </svg>
                                                {{ __('Inactive') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Current Logo -->
                            <div class="flex items-start justify-between p-4 bg-white rounded-lg border border-slate-200 md:col-span-2">
                                <div>
                                    <span class="block text-xs font-semibold text-slate-600 mb-3">{{ __('Current Logo') }}</span>
                                    @if($company->logo)
                                        <img src="{{ $company->logo_url }}" alt="Current logo" class="h-16 w-16 rounded-lg border-2 border-indigo-300 object-contain shadow-sm" />
                                    @else
                                        <span class="text-xs text-slate-400">{{ __('No logo uploaded') }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-t-2 border-slate-200 pt-8"></div>

                <!-- Edit Form Section -->
                <div>
                    <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                        <svg class="h-5 w-5 text-slate-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                        </svg>
                        {{ __('Update Information') }}
                    </h3>

                    <div class="space-y-6">
                        <!-- Company Name Edit -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Company Name') }}
                                <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="name"
                                wire:model="company.name"
                                value="{{ $company->name }}"
                                placeholder="{{ __('Enter company name') }}"
                                autocomplete="off"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            />
                            @error('company.name')
                                <span class="mt-2 inline-flex items-center gap-1 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-md">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <!-- Email Edit -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Email Address') }}
                                <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="email"
                                id="email"
                                wire:model="company.email"
                                value="{{ $company->email }}"
                                placeholder="{{ __('Enter email address') }}"
                                autocomplete="off"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            />
                            @error('company.email')
                                <span class="mt-2 inline-flex items-center gap-1 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-md">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <!-- Website Edit -->
                        <div>
                            <label for="website" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Website') }}
                                <span class="text-slate-400 text-xs">({{ __('Optional') }})</span>
                            </label>
                            <input
                                type="url"
                                id="website"
                                wire:model="company.website"
                                value="{{ $company->website }}"
                                placeholder="{{ __('https://www.company.com') }}"
                                autocomplete="off"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            />
                            @error('company.website')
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

                <div class="border-t-2 border-slate-200 pt-8"></div>

                <!-- Logo Upload Section -->
                <div>
                    <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                        <svg class="h-5 w-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        {{ __('Update Logo') }}
                    </h3>

                    <label for="logo" class="block">
                        <div class="relative flex items-center justify-center gap-4 rounded-xl border-2 border-dashed border-slate-300 bg-gradient-to-br from-slate-50 to-slate-100 px-6 py-12 transition-all duration-200 hover:border-indigo-400 hover:from-indigo-50 hover:to-indigo-100 cursor-pointer">
                            <div class="text-center">
                                <svg class="mx-auto h-14 w-14 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <p class="mt-3 text-sm font-semibold text-slate-700">{{ __('Click or drag logo to upload') }}</p>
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
                        <div class="mt-4 rounded-lg border border-indigo-200 bg-indigo-50 p-4">
                            <p class="mb-3 text-sm font-semibold text-indigo-900 flex items-center gap-2">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                {{ __('New Logo Selected') }}
                            </p>
                            <img
                                src="{{ $logo->temporaryUrl() }}"
                                alt="New logo preview"
                                class="h-24 w-24 rounded-lg border-2 border-indigo-300 object-cover shadow-md"
                            />
                        </div>
                    @endif

                    @error('logo')
                        <span class="mt-2 inline-flex items-center gap-2 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-md">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="border-t-2 border-slate-200 pt-8"></div>

                <!-- Status Update Section -->
                <div>
                    <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                        <svg class="h-5 w-5 text-slate-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        {{ __('Update Status') }}
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <label class="flex items-center gap-3 p-5 border-2 rounded-lg cursor-pointer transition-all duration-200 @if($company->is_active == 1) border-emerald-500 bg-emerald-50 @else border-slate-300 bg-white hover:border-emerald-300 @endif">
                            <input
                                type="radio"
                                wire:model="company.is_active"
                                name="status"
                                value="1"
                                class="h-5 w-5 rounded-full border-2 border-slate-300 text-emerald-600 transition-all focus:ring-2 focus:ring-emerald-200"
                            />
                            <div>
                                <span class="text-sm font-semibold text-slate-900">{{ __('Active') }}</span>
                                <p class="text-xs text-slate-500">{{ __('Company is operational') }}</p>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 p-5 border-2 rounded-lg cursor-pointer transition-all duration-200 @if($company->is_active == 0) border-amber-500 bg-amber-50 @else border-slate-300 bg-white hover:border-amber-300 @endif">
                            <input
                                type="radio"
                                wire:model="company.is_active"
                                name="status"
                                value="0"
                                class="h-5 w-5 rounded-full border-2 border-slate-300 text-amber-600 transition-all focus:ring-2 focus:ring-amber-200"
                            />
                            <div>
                                <span class="text-sm font-semibold text-slate-900">{{ __('Inactive') }}</span>
                                <p class="text-xs text-slate-500">{{ __('Company is paused') }}</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center gap-3 pt-6 border-t-2 border-slate-200">
                    <button
                        type="submit"
                        style="background-color: #428bca; border-color: #428bca;"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 text-white font-semibold rounded-lg shadow-md transition-all duration-200 transform hover:scale-105 hover:shadow-lg"
                        onmouseover="this.style.backgroundColor='#3878b4'; this.style.borderColor='#3878b4';"
                        onmouseout="this.style.backgroundColor='#428bca'; this.style.borderColor='#428bca';"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ __('Update Company') }}
                    </button>
                    <a
                        href="{{ route('companies.index') }}"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-slate-200 hover:bg-slate-300 text-slate-800 font-semibold rounded-lg shadow-sm transition-all duration-200"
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
