<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-10">

    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

        <!-- HEADER -->
        <div class="mb-8">
            <a href="{{ route('leave-requests.index') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium mb-4 inline-block">
                ← Back to Leave Requests
            </a>
            <h1 class="text-3xl font-bold text-slate-900">Request Leave</h1>
            <p class="text-slate-600 text-sm mt-1">Submit a new leave request</p>
        </div>

        <!-- FORM -->
        <form wire:submit="submit" class="bg-white rounded-2xl shadow p-8 space-y-6">

            @if (!$employee)
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 text-red-700">
                    <p class="font-semibold">Employee Record Not Found</p>
                    <p class="text-sm">Your user account is not linked to an employee record. Please contact your administrator.</p>
                </div>
            @else

                <!-- EMPLOYEE INFO -->
                <div class="bg-slate-50 rounded-lg p-4 border border-slate-200">
                    <p class="text-sm text-slate-600 mb-1">Employee</p>
                    <p class="text-lg font-semibold text-slate-900">{{ $employee->name }}</p>
                </div>

                <!-- LEAVE TYPE -->
                <div>
                    <label for="leave_type_id" class="block text-sm font-semibold text-slate-900 mb-2">
                        Leave Type <span class="text-red-500">*</span>
                    </label>
                    <select
                        wire:model.live="leave_type_id"
                        id="leave_type_id"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >
                        <option value="">Select Leave Type</option>
                        @foreach($leaveTypes as $type)
                            <option value="{{ $type->id }}">
                                {{ $type->name }}
                                @if(isset($leaveBalances[$type->id]))
                                    ({{ $leaveBalances[$type->id]->remaining_days }} days available)
                                @endif
                            </option>
                        @endforeach
                    </select>
                    @error('leave_type_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- LEAVE BALANCE DISPLAY -->
                @if($leave_type_id && isset($leaveBalances[$leave_type_id]))
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        @php $balance = $leaveBalances[$leave_type_id]; @endphp
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <p class="text-sm text-blue-600 font-medium">Total Entitlement</p>
                                <p class="text-2xl font-bold text-blue-700">{{ $balance->total_entitlement }} days</p>
                            </div>
                            <div>
                                <p class="text-sm text-blue-600 font-medium">Used</p>
                                <p class="text-2xl font-bold text-blue-700">{{ $balance->used_days }} days</p>
                            </div>
                            <div>
                                <p class="text-sm text-blue-600 font-medium">Remaining</p>
                                <p class="text-2xl font-bold text-blue-700">{{ $balance->remaining_days }} days</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- START DATE -->
                <div>
                    <label for="start_date" class="block text-sm font-semibold text-slate-900 mb-2">
                        Start Date <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="date"
                        wire:model.live="start_date"
                        id="start_date"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        min="{{ now()->format('Y-m-d') }}"
                        required
                    />
                    @error('start_date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- END DATE -->
                <div>
                    <label for="end_date" class="block text-sm font-semibold text-slate-900 mb-2">
                        End Date <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="date"
                        wire:model.live="end_date"
                        id="end_date"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        :min="start_date || now()->format('Y-m-d')"
                        required
                    />
                    @error('end_date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- DAYS REQUESTED -->
                <div class="bg-slate-50 rounded-lg p-4 border border-slate-200">
                    <p class="text-sm text-slate-600 mb-1">Days Requested</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $days_requested }}</p>
                    <p class="text-xs text-slate-500 mt-2">(Business days only - Monday to Friday)</p>
                </div>

                <!-- REASON -->
                <div>
                    <label for="reason" class="block text-sm font-semibold text-slate-900 mb-2">
                        Reason <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        wire:model="reason"
                        id="reason"
                        rows="4"
                        placeholder="Please provide a reason for your leave request..."
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    ></textarea>
                    <p class="text-xs text-slate-500 mt-1">Minimum 10 characters</p>
                    @error('reason') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- BUTTONS -->
                <div class="flex gap-3 pt-6 border-t">
                    <a href="{{ route('leave-requests.index') }}" class="px-6 py-2 border border-slate-300 rounded-lg text-slate-700 font-medium hover:bg-slate-50">
                        Cancel
                    </a>
                    <button
                        type="submit"
                        class="px-6 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 flex items-center gap-2"
                    >
                        <span>Submit Request</span>
                    </button>
                </div>

            @endif

        </form>

    </div>
</div>

@script
<script>
    Livewire.on('notify', (data) => {
        console.log('Notification:', data);
    });
</script>
@endscript
