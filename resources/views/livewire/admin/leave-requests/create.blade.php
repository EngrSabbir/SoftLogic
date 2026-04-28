<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-10">

    <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">

        <!-- HEADER -->
        <div class="mb-8">
            <a href="{{ route('leave-requests.index') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm mb-4 inline-block">
                ← Back to Leave Requests
            </a>
            <h1 class="text-3xl font-bold text-slate-900">Request Leave</h1>
            <p class="text-slate-600 text-sm mt-2">Submit a new leave request</p>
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

                @if ($isAdmin)
                    <!-- Employee Selection (For Admins Only) -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Select Employee <span class="text-red-600">*</span>
                        </label>
                        <select wire:model.live="employee_id" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">-- Select an Employee --</option>
                            @foreach ($employees as $emp)
                                <option value="{{ $emp->id }}">
                                    {{ $emp->name }} ({{ $emp->designation?->name ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                        @error('employee_id')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <!-- Employee Info (Display Only for Regular Employees) -->
                @if ($employee)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 bg-blue-50 rounded-lg border border-blue-200">
                        <div>
                            <label class="text-sm font-medium text-slate-700">Name</label>
                            <p class="text-lg font-semibold text-slate-900">{{ $employee->name }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Employee ID</label>
                            <p class="text-lg font-semibold text-slate-900">{{ $employee->id }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Department</label>
                            <p class="text-lg font-semibold text-slate-900">{{ $employee->department?->name ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Designation</label>
                            <p class="text-lg font-semibold text-slate-900">{{ $employee->designation?->name ?? 'N/A' }}</p>
                        </div>
                    </div>
                @endif

                <!-- Employee Details (when selected by admin) -->
                @if ($isAdmin && $employee_id && $employee)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 bg-blue-50 rounded-lg border border-blue-200">
                        <div>
                            <label class="text-sm font-medium text-slate-700">Name</label>
                            <p class="text-lg font-semibold text-slate-900">{{ $employee->name }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Employee ID</label>
                            <p class="text-lg font-semibold text-slate-900">{{ $employee->id }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Department</label>
                            <p class="text-lg font-semibold text-slate-900">{{ $employee->department?->name ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-slate-700">Designation</label>
                            <p class="text-lg font-semibold text-slate-900">{{ $employee->designation?->name ?? 'N/A' }}</p>
                        </div>
                    </div>
                @endif

                <!-- Leave Type -->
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

                <!-- Available Balance -->
                @if ($leave_type_id && $availableBalance !== null)
                    <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                        <p class="text-sm text-slate-700 mb-1">Available Balance</p>
                        <p class="text-2xl font-bold text-green-600">{{ number_format($availableBalance, 1) }} days</p>
                    </div>
                @endif

                <!-- Start Date -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Start Date <span class="text-red-600">*</span>
                    </label>
                    <input type="date" wire:model.live="start_date" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('start_date')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- End Date -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        End Date <span class="text-red-600">*</span>
                    </label>
                    <input type="date" wire:model.live="end_date" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('end_date')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Days Requested (Display Only) -->
                @if ($days_requested)
                    <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <p class="text-sm text-slate-700 mb-1">Days Requested</p>
                        <p class="text-2xl font-bold text-blue-600">{{ $days_requested }} days</p>
                    </div>
                @endif

                <!-- Reason -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Reason <span class="text-red-600">*</span>
                    </label>
                    <textarea wire:model="reason" rows="5" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Please provide a reason for your leave request"></textarea>
                    @error('reason')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="flex gap-3 pt-6">
                    <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition">
                        Submit Request
                    </button>
                    <a href="{{ route('leave-requests.index') }}" class="flex-1 px-6 py-3 bg-slate-200 text-slate-700 font-medium rounded-lg hover:bg-slate-300 transition text-center">
                        Cancel
                    </a>
                </div>

            </form>

        </div>

    </div>

</div>
