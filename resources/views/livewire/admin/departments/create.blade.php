<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-50 py-12">
    <div class="mx-auto px-4 sm:px-6 lg:px-8">
    <flux:heading size="xl" level="1">
        {{ __('Create New Department') }}
        </flux:heading>
        <flux:subheading size="lg" class="mb-6">
            {{ __('Fill in the details below to add a new department to the system.') }}
        </flux:subheading>
        <flux:separator variant="subtle"/>
        <!-- Main Form Card -->
        <div class="rounded-2xl border border-slate-200 bg-white shadow-lg overflow-hidden">
            <form wire:submit="save" class="space-y-8 p-8">

                <!-- Basic Information Section -->
                <div>
                    <div class="space-y-5">
                        <!-- Department Name -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Department Name') }}
                                <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="name"
                                wire:model.live="name"
                                placeholder="{{ __('e.g., Human Resources') }}"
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

                        <!-- Manager -->
                        <div>
                            <label for="manager_id" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Manager') }}
                                <span class="text-slate-400 text-xs">({{ __('Optional') }})</span>
                            </label>
                            <select
                                id="manager_id"
                                wire:model.live="manager_id"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-400 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            >
                                <option value="">{{ __('Select Manager') }}</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                @endforeach
                            </select>
                            @error('manager_id')
                                <span class="mt-2 inline-flex items-center gap-1 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-md">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">
                                {{ __('Description') }}
                                <span class="text-slate-400 text-xs">({{ __('Optional') }})</span>
                            </label>
                            <textarea
                                id="description"
                                wire:model.live="description"
                                rows="4"
                                placeholder="{{ __('Brief description of the department...') }}"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-400 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            ></textarea>
                            @error('description')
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

                <!-- Form Actions -->
                <div class="flex items-center gap-3 pt-6 border-t border-slate-200">
                    <button type="submit" style="background-color: #428bca; border-color: #428bca;" class="inline-flex items-center justify-center gap-2 px-6 py-3 text-white font-semibold rounded-lg shadow-md transition-all duration-200 transform hover:scale-105 hover:shadow-lg" onmouseover="this.style.backgroundColor='#3878b4'; this.style.borderColor='#3878b4';" onmouseout="this.style.backgroundColor='#428bca'; this.style.borderColor='#428bca';">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        {{ __('Create Department') }}
                    </button>
                    <a href="{{ route('departments.index') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-slate-200 hover:bg-slate-300 text-slate-800 font-semibold rounded-lg shadow-sm transition-all duration-200">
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
