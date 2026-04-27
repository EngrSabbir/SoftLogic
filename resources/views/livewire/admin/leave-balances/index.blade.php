<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-10">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- HEADER -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

            <div>
                <h1 class="text-3xl font-bold text-slate-900">Leave Balances</h1>
                <p class="text-slate-600 text-sm">View employee leave entitlements and usage</p>
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700 block mb-2">Year:</label>
                <select wire:model.live="year"
                        class="px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                    @for($y = now()->year - 2; $y <= now()->year + 2; $y++)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
            </div>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- LEFT COLUMN: LEAVE BALANCE TABLE -->
            <div class="lg:col-span-2">
                <!-- TABLE -->
                <div class="bg-white rounded-2xl shadow border overflow-hidden">

                    @if($balances->count())

                    <div class="overflow-x-auto">

                        <table class="w-full">

                            <thead class="bg-slate-100 text-left">
                                <tr>
                                    <th class="p-4">#</th>
                                    <th class="p-4">Employee</th>
                                    <th class="p-4">Leave Type</th>
                                    <th class="p-4 text-center">Total</th>
                                    <th class="p-4 text-center">Applied</th>
                                    <th class="p-4 text-center">Remaining</th>
                                    <th class="p-4 text-center">Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($balances as $key => $balance)

                                <tr class="border-t hover:bg-slate-50 cursor-pointer" wire:click="selectEmployee({{ $balance->id }})">

                                    <td class="p-4 font-semibold">{{ $balances->firstItem() + $key }}</td>

                                    <td class="p-4">{{ $balance->employee->name ?? 'N/A' }}</td>

                                    <td class="p-4">{{ $balance->leaveType->name ?? 'N/A' }}</td>

                                    <td class="p-4 text-center">
                                        <span class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">
                                            {{ $balance->total_entitlement }} days
                                        </span>
                                    </td>

                                    <td class="p-4 text-center">
                                        <span class="px-3 py-1 text-xs bg-orange-100 text-orange-700 rounded-full">
                                            @php
                                                $appliedDays = $this->getTotalAppliedDays($balance->employee_id, $balance->leave_type_id);
                                            @endphp
                                            {{ $appliedDays }} days
                                        </span>
                                    </td>

                                    <td class="p-4 text-center">
                                        <span class="px-3 py-1 text-xs rounded-full
                                            {{ $balance->remaining_days > 0
                                                ? 'bg-green-100 text-green-700'
                                                : 'bg-red-100 text-red-700' }}">
                                            {{ $balance->remaining_days }} days
                                        </span>
                                    </td>

                                    <td class="p-4 text-center">
                                        <button wire:click="selectEmployee({{ $balance->id }})"
                                                class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition">
                                            View
                                        </button>
                                    </td>

                                </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <!-- PAGINATION -->
                    <div class="p-4 border-t">
                        {{ $balances->links() }}
                    </div>

                    @else

                    <!-- EMPTY -->
                    <div class="text-center py-10 text-gray-500">
                        No leave balances found for this year
                    </div>

                    @endif

                </div>
            </div>

            <!-- RIGHT COLUMN: DETAILS PANEL -->
            @if($selectedBalance)
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow border p-6 sticky top-6">

                    <!-- Header -->
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">{{ $selectedBalance->employee->name }}</h2>
                            <p class="text-sm text-slate-600">{{ $selectedBalance->leaveType->name }}</p>
                        </div>
                        <button wire:click="clearSelection" class="text-slate-400 hover:text-slate-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Balance Summary -->
                    <div class="space-y-4 mb-6 pb-6 border-b">
                        <div>
                            <p class="text-xs text-slate-600 uppercase tracking-wide">Total Entitlement</p>
                            <p class="text-2xl font-bold text-blue-600">{{ $selectedBalance->total_entitlement }}</p>
                            <p class="text-xs text-slate-500">days per year</p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-600 uppercase tracking-wide">Applied Leave</p>
                            <p class="text-2xl font-bold text-orange-600">
                                @php
                                    $appliedDays = $this->getTotalAppliedDays($selectedBalance->employee_id, $selectedBalance->leave_type_id);
                                @endphp
                                {{ $appliedDays }}
                            </p>
                            <p class="text-xs text-slate-500">pending + approved</p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-600 uppercase tracking-wide">Remaining Balance</p>
                            <p class="text-2xl font-bold {{ $selectedBalance->remaining_days > 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $selectedBalance->remaining_days }}
                            </p>
                            <p class="text-xs text-slate-500">days available</p>
                        </div>
                    </div>

                    <!-- Pending Requests Count -->
                    <div class="mb-6">
                        <p class="text-xs text-slate-600 uppercase tracking-wide mb-2">Pending Requests</p>
                        <div class="inline-flex items-center gap-2 px-3 py-2 bg-yellow-100 text-yellow-700 rounded-lg text-sm font-semibold">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>{{ $this->getPendingRequestsCount($selectedBalance->employee_id, $selectedBalance->leave_type_id) }} pending</span>
                        </div>
                    </div>

                    <!-- Leave Requests -->
                    @if($leaveRequests->count())
                    <div>
                        <h3 class="font-semibold text-slate-900 mb-3">Recent Requests</h3>
                        <div class="space-y-2 max-h-96 overflow-y-auto">
                            @foreach($leaveRequests as $req)
                            <div class="p-3 border rounded-lg hover:bg-slate-50 transition">
                                <div class="flex justify-between items-start mb-2">
                                    <div class="flex-1">
                                        <p class="text-xs text-slate-600">{{ $req->start_date->format('d M') }} - {{ $req->end_date->format('d M Y') }}</p>
                                        <p class="text-sm font-semibold text-slate-900">{{ $req->days_requested }} days</p>
                                    </div>
                                    <span class="px-2 py-1 text-xs rounded-full font-semibold
                                        {{ $req->status === 'pending'
                                            ? 'bg-yellow-100 text-yellow-700'
                                            : 'bg-green-100 text-green-700' }}">
                                        {{ ucfirst($req->status) }}
                                    </span>
                                </div>
                                @if($req->reason)
                                <p class="text-xs text-slate-600">{{ Str::limit($req->reason, 50) }}</p>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @else
                    <div class="text-center py-6 text-slate-500">
                        <p class="text-sm">No active leave requests</p>
                    </div>
                    @endif

                </div>
            </div>
            @endif

        </div>

    </div>
</div>
