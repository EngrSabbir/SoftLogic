<div class="min-h-screen from-slate-50 via-white to-slate-50 py-12">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <form wire:submit="save">
        <!-- Edit Form Section -->
        <div>
            <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                <svg class="h-5 w-5 text-slate-600" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                </svg>
                {{ __('Update Information') }}
            </h3>

            <div class="space-y-6">
                <!-- Name Edit -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">
                        {{ __('Employee Name') }}
                        <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="name"
                        wire:model="name"
                        required
                        class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        placeholder="Enter full name" />
                    @error('name')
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
                        wire:model="email"
                        required
                        class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        placeholder="Enter email address" />
                    @error('email')
                    <span class="mt-2 inline-flex items-center gap-1 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-md">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $message }}
                    </span>
                    @enderror
                </div>

                <!-- Phone Edit -->
                <div>
                    <label for="phone" class="block text-sm font-semibold text-slate-700 mb-2">
                        {{ __('Phone Number') }}
                        <span class="text-slate-400 text-xs">({{ __('Optional') }})</span>
                    </label>
                    <input
                        type="tel"
                        id="phone"
                        wire:model="phone"
                        class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        placeholder="Enter phone number" />
                    @error('phone')
                    <span class="mt-2 inline-flex items-center gap-1 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-md">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $message }}
                    </span>
                    @enderror
                </div>

                <!-- Department Edit -->
                <div>
                    <label for="departmentId" class="block text-sm font-semibold text-slate-700 mb-2">
                        {{ __('Department') }}
                        <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="departmentId"
                        wire:model="department_id"
                        required
                        class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Select Department</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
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

                <!-- Designation Edit -->
                <div>
                    <label for="designationId" class="block text-sm font-semibold text-slate-700 mb-2">
                        {{ __('Designation') }}
                        <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="designationId"
                        wire:model="designation_id"
                        wire:change="updateDepartmentFromDesignation"
                        required
                        class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Select Designation</option>
                        @foreach($designations as $desig)
                            <option value="{{ $desig->id }}">{{ $desig->name }}</option>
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

                <!-- Address Edit -->
                <div>
                    <label for="address" class="block text-sm font-semibold text-slate-700 mb-2">
                        {{ __('Address') }}
                        <span class="text-slate-400 text-xs">({{ __('Optional') }})</span>
                    </label>
                    <textarea
                        id="address"
                        wire:model="address"
                        rows="3"
                        class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        placeholder="Enter address">
                    </textarea>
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
        </div>

        <!-- Form Actions -->
        <div class="flex items-center gap-3 pt-6  border-slate-200">
            <button
                type="submit"
                style="background-color: #428bca; border-color: #428bca;"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 text-white font-semibold rounded-lg shadow-md transition-all duration-200 transform hover:scale-105 hover:shadow-lg"
                onmouseover="this.style.backgroundColor='#3878b4'; this.style.borderColor='#3878b4';"
                onmouseout="this.style.backgroundColor='#428bca'; this.style.borderColor='#428bca';">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                {{ __('Update Employee') }}
            </button>
            <a
                href="{{ route('employees.index') }}"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-slate-200 hover:bg-slate-300 text-slate-800 font-semibold rounded-lg shadow-sm transition-all duration-200">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                {{ __('Cancel') }}
            </a>
        </div>
        </form>
    </div>
</div>
