<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-10">

    <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">

        <!-- HEADER -->
        <div class="mb-8">
            <a href="{{ route('leave-balances.index') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm mb-4 inline-block">
                ← Back to Leave Balances
            </a>
            <h1 class="text-3xl font-bold text-slate-900">Add Leave Balance</h1>
            <p class="text-slate-600 text-sm mt-2">Create or update an employee's leave entitlement</p>
        </div>

        @if (session()->has('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <!-- FORM -->
        <div class="bg-white rounded-2xl shadow-lg border overflow-hidden p-6">

            <form wire:submit.prevent="submit" class="space-y-6">

                <!-- Employee Selection -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Select Employee <span class="text-red-600">*</span>
                    </label>
                    <select wire:model.live="employee_id" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Select an Employee --</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}">
                                {{ $employee->name }} ({{ $employee->designation?->name ?? 'N/A' }})
                            </option>
                        @endforeach
                    </select>
                    @error('employee_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Leave Type Selection -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Leave Type <span class="text-red-600">*</span>
                    </label>
                    <select wire:model.live="leave_type_id" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Select Leave Type --</option>
                        @foreach ($leaveTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                    @error('leave_type_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Year Selection -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Year <span class="text-red-600">*</span>
                    </label>
                    <select wire:model.live="year" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @for($y = now()->year - 5; $y <= now()->year + 5; $y++)
                            <option value="{{ $y }}">{{ $y }}</option>
                        @endfor
                    </select>
                    @error('year')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Total Entitlement -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Total Entitlement (Days) <span class="text-red-600">*</span>
                    </label>
                    <input type="number" wire:model="total_entitlement" step="0.5" min="0" max="999"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g., 20">
                    @error('total_entitlement')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Existing Balance Alert -->
                @if ($existingBalance)
                    <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <p class="text-sm font-semibold text-yellow-800 mb-2">⚠️ Balance Already Exists</p>
                        <div class="space-y-1 text-sm text-yellow-700">
                            <p>Total Entitlement: <strong>{{ $existingBalance->total_entitlement }} days</strong></p>
                            <p>Used Days: <strong>{{ $existingBalance->used_days }} days</strong></p>
                            <p>Remaining: <strong>{{ $existingBalance->remaining_days }} days</strong></p>
                            <p class="text-xs mt-2 text-yellow-600">Submitting will update the total entitlement only.</p>
                        </div>
                    </div>
                @endif

                <!-- Submit Button -->
                <div class="flex gap-3 pt-6">
                    <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition">
                        {{ $existingBalance ? 'Update Balance' : 'Create Balance' }}
                    </button>
                    <a href="{{ route('leave-balances.index') }}" class="flex-1 px-6 py-3 bg-slate-200 text-slate-700 font-medium rounded-lg hover:bg-slate-300 transition text-center">
                        Cancel
                    </a>
                </div>

            </form>

        </div>

    </div>

</div>
