<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-50 py-12">
    <div class="mx-auto px-4 sm:px-6 lg:px-8">
        <flux:heading size="xl" level="1">
            {{ __('Edit Contract') }}
        </flux:heading>
        <flux:subheading size="lg" class="mb-6">
            {{ __('Update contract terms for employees.') }}
        </flux:subheading>
        <flux:separator variant="subtle"/>

        <div class="rounded-2xl border border-slate-200 bg-white shadow-lg overflow-hidden mt-6">
            <form wire:submit.prevent="save" class="space-y-8 p-8">
                
                <!-- Employee Selection -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        {{ __('Employee') }} <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input
                            type="text"
                            wire:model.live="search"
                            placeholder="{{ __('Search employee by name...') }}"
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        />
                        @if(!empty($search) && $contract->employee_id != $employees->firstWhere('name', $search)?->id)
                            <div class="absolute z-10 w-full mt-1 bg-white border border-slate-200 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                                @forelse($employees as $employee)
                                    <button
                                        type="button"
                                        wire:click="selectEmployee({{ $employee->id }})"
                                        class="w-full px-4 py-2 text-left hover:bg-slate-50 focus:bg-slate-50 focus:outline-none"
                                    >
                                        <div class="font-medium text-slate-900">{{ $employee->name }}</div>
                                        <div class="text-sm text-slate-500">{{ $employee->email }}</div>
                                    </button>
                                @empty
                                    <div class="px-4 py-2 text-sm text-slate-500">{{ __('No employees found.') }}</div>
                                @endforelse
                            </div>
                        @endif
                    </div>
                    @if($contract->employee_id)
                        <div class="mt-2 text-sm text-green-600 font-medium">
                            {{ __('Selected:') }} {{ $this->contract->employee->name ?? '' }}
                        </div>
                    @endif
                    @error('contract.employee_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Department -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            {{ __('Department') }}
                        </label>
                        <select
                            wire:model.live="department_id"
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                            <option value="">{{ __('Select Department') }}</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Designation -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            {{ __('Designation') }} <span class="text-red-500">*</span>
                        </label>
                        <select
                            wire:model="contract.designation_id"
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                            <option value="">{{ __('Select Designation') }}</option>
                            @foreach($designations as $designation)
                                <option value="{{ $designation->id }}">{{ $designation->name }}</option>
                            @endforeach
                        </select>
                        @error('contract.designation_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Start Date -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            {{ __('Start Date') }} <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="date"
                            wire:model="contract.start_date"
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        />
                        @error('contract.start_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- End Date -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            {{ __('End Date') }}
                        </label>
                        <input
                            type="date"
                            wire:model="contract.end_date"
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        />
                        @error('contract.end_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Rate Type -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            {{ __('Rate Type') }} <span class="text-red-500">*</span>
                        </label>
                        <select
                            wire:model="contract.rate_type"
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                            <option value="">{{ __('Select Rate Type') }}</option>
                            <option value="monthly">{{ __('Monthly') }}</option>
                            <option value="daily">{{ __('Daily') }}</option>
                        </select>
                        @error('contract.rate_type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Rate Amount -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            {{ __('Rate Amount') }} <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="number"
                            step="0.01"
                            wire:model="contract.rate"
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        />
                        @error('contract.rate') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-4">
                    <a href="{{ route('contracts.index') }}" class="px-6 py-3 rounded-lg border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition">
                        {{ __('Cancel') }}
                    </a>
                    <button type="submit" class="px-6 py-3 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        {{ __('Update Contract') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
