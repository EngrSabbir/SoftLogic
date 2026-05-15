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

        <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-5 gap-6">

            <!-- SIDEBAR -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-2xl shadow border p-6 sticky top-6">

                    <!-- Quick Stats -->
                    <div class="mb-6">
                        <h3 class="font-bold text-slate-900 mb-4">Quick Stats</h3>
                        <div class="space-y-3">
                            <div class="p-3 bg-blue-50 rounded-lg border border-blue-100">
                                <p class="text-xs text-slate-600 uppercase tracking-wide">Total Employees</p>
                                <p class="text-2xl font-bold text-blue-600">{{ $balances->total() }}</p>
                            </div>
                            <div class="p-3 bg-green-50 rounded-lg border border-green-100">
                                <p class="text-xs text-slate-600 uppercase tracking-wide">Current Year</p>
                                <p class="text-2xl font-bold text-green-600">{{ $year }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-6 pb-6 border-b">
                        <h3 class="font-bold text-slate-900 mb-4">Navigation</h3>
                        <div class="space-y-2">
                            <a href="{{ route('leave-requests.index') }}"
                               class="block px-4 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-blue-100 hover:text-blue-600 transition">
                                <svg class="inline-block h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                Leave Requests
                            </a>
                            <a href="{{ route('leave-types.index') }}"
                               class="block px-4 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-blue-100 hover:text-blue-600 transition">
                                <svg class="inline-block h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                Leave Types
                            </a>
                            <a href="{{ route('employees.index') }}"
                               class="block px-4 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-blue-100 hover:text-blue-600 transition">
                                <svg class="inline-block h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM6 20a6 6 0 1112 0v-2a6 6 0 00-12 0v2z"></path>
                                </svg>
                                Employees
                            </a>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div>
                        <h3 class="font-bold text-slate-900 mb-4">Leave Status</h3>
                        <div class="space-y-2 text-xs">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded font-semibold">Pending</span>
                                <span class="text-slate-600">Awaiting approval</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-1 bg-green-100 text-green-700 rounded font-semibold">Approved</span>
                                <span class="text-slate-600">Confirmed leave</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-1 bg-red-100 text-red-700 rounded font-semibold">Rejected</span>
                                <span class="text-slate-600">Not approved</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- MAIN CONTENT -->
            <div class="md:col-span-3 lg:col-span-4">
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

            <!-- RIGHT PANEL: DETAILS -->
            @if($selectedBalance)
            <div class="md:col-span-3 lg:col-span-4 lg:col-start-2">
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
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('leave-requests.show', $req->id) }}"
                                           class="px-3 py-1 text-xs font-semibold text-slate-700 bg-slate-100 rounded-full hover:bg-slate-200 transition">
                                            View
                                        </a>
                                        <span class="px-2 py-1 text-xs rounded-full font-semibold
                                            {{ $req->status === 'pending'
                                                ? 'bg-yellow-100 text-yellow-700'
                                                : 'bg-green-100 text-green-700' }}">
                                            {{ ucfirst($req->status) }}
                                        </span>
                                    </div>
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
