<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-900 dark:to-slate-800 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">Create New Shift</h1>
            <p class="text-slate-600 dark:text-slate-400">Assign shifts to one or multiple employees</p>
        </div>

        <!-- Form Card -->
        <form wire:submit="save" class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-8 space-y-6">
            <!-- Department Selection -->
            <div>
                <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-3">
                    Department <span class="text-red-500">*</span>
                </label>
                <select wire:model.live="department_id"
                    class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-slate-700 dark:text-white transition text-base">
                    <option value="">Choose a department</option>
                    @foreach($departments as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
                @error('department_id')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            @if($this->department_id)
                <!-- Shift Date -->
                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-3">
                        Shift Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" wire:model="shift_date"
                        class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-slate-700 dark:text-white transition text-base">
                    @error('shift_date')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Time Selection -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-3">
                            Start Time <span class="text-red-500">*</span>
                        </label>
                        <input type="time" wire:model="start_time"
                            class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-slate-700 dark:text-white transition text-base">
                        @error('start_time')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-3">
                            End Time <span class="text-red-500">*</span>
                        </label>
                        <input type="time" wire:model="end_time"
                            class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-slate-700 dark:text-white transition text-base">
                        @error('end_time')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Shift Type -->
                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-3">
                        Shift Type <span class="text-red-500">*</span>
                    </label>
                    <select wire:model="shift_type"
                        class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-slate-700 dark:text-white transition text-base">
                        <option value="custom">Custom Shift</option>
                        <option value="morning">Morning (8AM - 4PM)</option>
                        <option value="evening">Evening (4PM - 12AM)</option>
                        <option value="night">Night (12AM - 8AM)</option>
                    </select>
                </div>

                <!-- Notes -->
                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-3">Notes</label>
                    <textarea wire:model="notes" rows="3" placeholder="Optional notes about this shift..."
                        class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-slate-700 dark:text-white transition text-base"></textarea>
                </div>

                <!-- Employee Selection -->
                <div>
                    <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-3">
                        Select Employees <span class="text-red-500">*</span>
                        <span class="font-normal text-slate-600 dark:text-slate-400">({{ count($employee_ids) }} selected)</span>
                    </label>

                    @if($employees->count())
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 p-4 border border-slate-300 dark:border-slate-600 rounded-lg bg-slate-50 dark:bg-slate-700 max-h-80 overflow-y-auto">
                            @foreach($employees as $id => $name)
                                <label class="flex items-center gap-3 p-3 bg-white dark:bg-slate-800 rounded-lg cursor-pointer hover:shadow-sm transition border border-slate-200 dark:border-slate-600">
                                    <input type="checkbox" value="{{ $id }}" wire:model="employee_ids" class="w-5 h-5 rounded text-blue-600 cursor-pointer">
                                    <span class="text-slate-900 dark:text-white font-medium flex-1">{{ $name }}</span>
                                    {{ (in_array($id, $employee_ids)) ? '✓' : '' }}
                                </label>
                            @endforeach
                        </div>
                        @error('employee_ids')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    @else
                        <div class="p-6 text-center bg-slate-50 dark:bg-slate-700 rounded-lg border-2 border-dashed border-slate-300 dark:border-slate-600">
                            <p class="text-slate-600 dark:text-slate-400">No employees available in this department</p>
                        </div>
                    @endif
                </div>

                <!-- Summary -->
                @if(count($employee_ids) > 0)
                    <div class="p-4 bg-blue-50 dark:bg-blue-900 rounded-lg border border-blue-200 dark:border-blue-700">
                        <p class="text-sm text-blue-900 dark:text-blue-100">
                            <span class="font-semibold">Summary:</span> Creating {{ count($employee_ids) }} shift(s) on {{ \Carbon\Carbon::parse($shift_date)->format('M d, Y') }} from {{ $start_time }} - {{ $end_time }}
                        </p>
                    </div>
                @endif

                <!-- Actions -->
                <div class="flex gap-4 pt-6 border-t border-slate-200 dark:border-slate-700">
                    <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition transform hover:scale-105 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Create Shift(s)
                    </button>
                    <a href="{{ route('shifts.index') }}" class="flex-1 px-6 py-3 bg-slate-200 hover:bg-slate-300 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-900 dark:text-white font-semibold rounded-lg transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Cancel
                    </a>
                </div>
            @else
                <div class="p-8 text-center bg-slate-50 dark:bg-slate-700 rounded-lg border-2 border-dashed border-slate-300 dark:border-slate-600">
                    <svg class="w-12 h-12 mx-auto text-slate-400 dark:text-slate-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-slate-600 dark:text-slate-400">Select a department to get started</p>
                </div>
            @endif
        </form>
    </div>
</div>
