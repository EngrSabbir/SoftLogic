<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-50 py-12">
    <div class="mx-auto max-w-4x px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="inline-flex items-center gap-4 mb-6 p-4 rounded-xl bg-white border border-slate-200 shadow-sm">
                <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-indigo-600 to-blue-600 flex items-center justify-center text-white">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Edit Payroll</h1>
                    <p class="text-sm text-slate-500">Update payroll information</p>
                </div>
            </div>
        </div>

        <!-- Main Form Card -->
        <div class="rounded-2xl border border-slate-200 bg-white shadow-lg overflow-hidden">
            <form wire:submit.prevent="update" class="space-y-8 p-8">

                <!-- Current Information Display Section -->
                <div>
                    <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                        <svg class="h-5 w-5 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2z" clip-rule="evenodd"></path>
                        </svg>
                        Current Information
                    </h3>

                    <div class="p-6 rounded-xl bg-gradient-to-br from-indigo-50 to-blue-50 border border-indigo-200 mb-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Employee Current -->
                            <div class="flex items-start justify-between p-4 bg-white rounded-lg border border-slate-200">
                                <div>
                                    <span class="block text-xs font-semibold text-slate-600 mb-1">Employee</span>
                                    <span class="text-sm text-slate-900 font-medium">{{ $payroll->employee->name ?? 'N/A' }}</span>
                                </div>
                            </div>

                            <!-- Month/Year Current -->
                            <div class="flex items-start justify-between p-4 bg-white rounded-lg border border-slate-200">
                                <div>
                                    <span class="block text-xs font-semibold text-slate-600 mb-1">Period</span>
                                    <span class="text-sm text-slate-900 font-medium">{{ $payroll->month }}/{{ $payroll->year }}</span>
                                </div>
                            </div>

                            <!-- Basic Salary Current -->
                            <div class="flex items-start justify-between p-4 bg-white rounded-lg border border-slate-200">
                                <div>
                                    <span class="block text-xs font-semibold text-slate-600 mb-1">Basic Salary</span>
                                    <span class="text-sm text-slate-900 font-medium">{{ number_format($payroll->basic_salary, 2) }} BDT</span>
                                </div>
                            </div>

                            <!-- Net Salary Current -->
                            <div class="flex items-start justify-between p-4 bg-white rounded-lg border border-slate-200">
                                <div>
                                    <span class="block text-xs font-semibold text-slate-600 mb-1">Net Salary</span>
                                    <span class="text-sm text-emerald-600 font-bold">{{ number_format($payroll->net_salary, 2) }} BDT</span>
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
                        Update Information
                    </h3>

                    <div class="space-y-6">
                        <!-- Employee Selection -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Employee
                                <span class="text-red-500">*</span>
                            </label>
                            <select wire:model="employee_id" class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">Select Employee</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                @endforeach
                            </select>
                            @error('employee_id')
                                <span class="mt-2 inline-flex items-center gap-1 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-md">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <!-- Year & Month -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Year
                                    <span class="text-red-500">*</span>
                                </label>
                                <input type="number" wire:model="year" class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                @error('year')
                                    <span class="mt-2 inline-flex items-center gap-1 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-md">
                                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </span>
                            @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Month
                                    <span class="text-red-500">*</span>
                                </label>
                                <input type="number" wire:model="month" min="1" max="12" class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                @error('month')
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
                </div>

                <div class="border-t-2 border-slate-200 pt-8"></div>

                <!-- Salary Information Section -->
                <div>
                    <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                        <svg class="h-5 w-5 text-slate-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M8.16 2.477a1 1 0 011.68 0l2.939 4.731H17a1 1 0 01.894 1.447l-4.985 7.98a1 1 0 01-1.79 0l-4.99-7.98A1 1 0 013 7.208h3.21L8.16 2.477z"></path>
                            <path d="M3 13a1 1 0 011 1v1.05A3.95 3.95 0 007.95 19H12a3 3 0 013-3h-2a1 1 0 110-2h2a1 1 0 100-2h-2a1 1 0 110-2h2a1 1 0 100-2h-2a1 1 0 110-2h2a3 3 0 01-3-3H7.95A3.95 3.95 0 005 16.95V14a1 1 0 01-2 0v-1a1 1 0 011-1z"></path>
                        </svg>
                        Salary Details
                    </h3>

                    <div class="space-y-6">
                        <!-- Basic Salary -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Basic Salary (BDT)
                                <span class="text-red-500">*</span>
                            </label>
                            <input type="number" wire:model.live="basic_salary" step="0.01" class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            @error('basic_salary')
                                <span class="mt-2 inline-flex items-center gap-1 text-xs text-red-600 bg-red-50 px-3 py-2 rounded-md">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <!-- Bonus & Deduction -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Bonus (BDT)
                                    <span class="text-slate-400 text-xs">(Optional)</span>
                                </label>
                                <input type="number" wire:model.live="bonus" step="0.01" class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Deduction (BDT)
                                    <span class="text-slate-400 text-xs">(Optional)</span>
                                </label>
                                <input type="number" wire:model.live="deduction" step="0.01" class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-t-2 border-slate-200 pt-8"></div>

                <!-- Net Salary Display -->
                <div>
                    <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                        <svg class="h-5 w-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        Calculated Net Salary
                    </h3>

                    <div class="p-6 rounded-xl bg-gradient-to-br from-emerald-50 to-green-50 border border-emerald-200">
                        <div class="text-center">
                            <p class="text-sm text-emerald-700 mb-2 font-semibold">Total Net Salary</p>
                            <p class="text-4xl font-bold text-emerald-600">{{ number_format($net_salary, 2) }} BDT</p>
                        </div>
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
                        Update Payroll
                    </button>
                    <a
                        href="{{ route('payrolls.index') }}"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-slate-200 hover:bg-slate-300 text-slate-800 font-semibold rounded-lg shadow-sm transition-all duration-200"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
