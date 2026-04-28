<div class="space-y-6 py-6 px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mx-auto max-w-7xl">
        <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-zinc-900 dark:text-white">Welcome, {{ auth()->user()->name }}</h1>
                    <p class="text-zinc-600 dark:text-zinc-400 mt-1">{{ now()->format('l, F j, Y') }}</p>
                </div>
                <div class="text-right">
                    <div class="text-5xl font-bold text-blue-600 dark:text-blue-400">
                        {{ now()->format('H:i') }}
                    </div>
                    <p class="text-zinc-600 dark:text-zinc-400">Current Time</p>
                </div>
            </div>
        </div>

        <!-- Check In/Out Card -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Check In/Out Status -->
            <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-zinc-900 dark:text-white mb-4">Attendance</h2>

                @if ($employee)
                    @if ($todayCheckInOut)
                        <div class="space-y-4">
                            @if ($checkInTime)
                                <div class="flex items-center justify-between p-4 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200 dark:border-green-800">
                                    <div>
                                        <p class="text-sm text-zinc-600 dark:text-zinc-400">Check In Time</p>
                                        <p class="text-2xl font-bold text-green-600 dark:text-green-400">
                                            {{ $checkInTime->format('H:i A') }}
                                        </p>
                                        <p class="text-xs text-zinc-500 dark:text-zinc-500 mt-1">
                                            {{ $checkInTime->format('M d, Y') }}
                                        </p>
                                    </div>
                                    <div class="w-12 h-12 bg-green-600 dark:bg-green-400 rounded-full flex items-center justify-center">
                                        <span class="text-white text-xl">✓</span>
                                    </div>
                                </div>
                            @endif

                            @if ($checkOutTime)
                                <div class="flex items-center justify-between p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                                    <div>
                                        <p class="text-sm text-zinc-600 dark:text-zinc-400">Check Out Time</p>
                                        <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                                            {{ $checkOutTime->format('H:i A') }}
                                        </p>
                                        <p class="text-xs text-zinc-500 dark:text-zinc-500 mt-1">
                                            {{ $checkOutTime->format('M d, Y') }}
                                        </p>
                                    </div>
                                    <div class="w-12 h-12 bg-blue-600 dark:bg-blue-400 rounded-full flex items-center justify-center">
                                        <span class="text-white text-xl">✓</span>
                                    </div>
                                </div>
                            @endif

                            @if ($hoursWorked)
                                <div class="flex items-center justify-between p-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg border border-purple-200 dark:border-purple-800">
                                    <div>
                                        <p class="text-sm text-zinc-600 dark:text-zinc-400">Hours Worked</p>
                                        <p class="text-2xl font-bold text-purple-600 dark:text-purple-400">
                                            {{ number_format($hoursWorked, 2) }} hrs
                                        </p>
                                    </div>
                                    <div class="w-12 h-12 bg-purple-600 dark:bg-purple-400 rounded-full flex items-center justify-center">
                                        <span class="text-white text-xl">⏱</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-zinc-600 dark:text-zinc-400">No check-in record yet today</p>
                        </div>
                    @endif

                    <!-- Check In/Out Buttons -->
                    <div class="mt-6 flex gap-3">
                        @if (!$isCheckedIn && $employee)
                            <flux:button
                                wire:click="checkIn"
                                class="flex-1"
                                variant="primary"
                            >
                                ➜ Check In
                            </flux:button>
                        @elseif ($employee)
                            <flux:button
                                wire:click="checkOut"
                                class="flex-1"
                                variant="danger"
                            >
                                ← Check Out
                            </flux:button>
                        @endif
                    </div>
                @else
                    <div class="text-center py-8">
                        <p class="text-red-600 dark:text-red-400 font-semibold mb-2">No Employee Record Found</p>
                        <p class="text-zinc-600 dark:text-zinc-400">Your user account is not linked to an employee record. Please contact your administrator.</p>
                    </div>
                @endif
            </div>

            <!-- Employee Information -->
            <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-zinc-900 dark:text-white mb-4">Personal Information</h2>

                @if ($employee)
                    <div class="space-y-4">
                        <div class="border-b border-zinc-200 dark:border-zinc-700 pb-4">
                            <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-1">Full Name</p>
                            <p class="text-lg font-semibold text-zinc-900 dark:text-white">{{ $employee->name }}</p>
                        </div>

                        <div class="border-b border-zinc-200 dark:border-zinc-700 pb-4">
                            <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-1">Email</p>
                            <p class="text-lg font-semibold text-zinc-900 dark:text-white">{{ $employee->email }}</p>
                        </div>

                        <div class="border-b border-zinc-200 dark:border-zinc-700 pb-4">
                            <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-1">Phone</p>
                            <p class="text-lg font-semibold text-zinc-900 dark:text-white">{{ $employee->phone }}</p>
                        </div>

                        <div class="border-b border-zinc-200 dark:border-zinc-700 pb-4">
                            <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-1">Designation</p>
                            <p class="text-lg font-semibold text-zinc-900 dark:text-white">
                                {{ $employee->designation?->name ?? 'N/A' }}
                            </p>
                        </div>

                        <div class="border-b border-zinc-200 dark:border-zinc-700 pb-4">
                            <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-1">Department</p>
                            <p class="text-lg font-semibold text-zinc-900 dark:text-white">
                                {{ $employee->department?->name ?? 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-zinc-600 dark:text-zinc-400 mb-1">Address</p>
                            <p class="text-lg font-semibold text-zinc-900 dark:text-white">{{ $employee->address }}</p>
                        </div>
                    </div>
                @else
                    <div class="text-center py-8">
                        <p class="text-zinc-600 dark:text-zinc-400">Employee information not available</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Stats -->
        @if ($employee)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-zinc-600 dark:text-zinc-400">This Week</p>
                            <p class="text-2xl font-bold text-zinc-900 dark:text-white mt-1">
                                {{ $employee->checkInOuts()->whereBetween('work_date', [now()->startOfWeek(), now()->endOfWeek()])->sum('hours_worked') }} hrs
                            </p>
                        </div>
                        <div class="text-3xl">⏱</div>
                    </div>
                </div>

                <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-zinc-600 dark:text-zinc-400">This Month</p>
                            <p class="text-2xl font-bold text-zinc-900 dark:text-white mt-1">
                                {{ $employee->checkInOuts()->whereBetween('work_date', [now()->startOfMonth(), now()->endOfMonth()])->count() }} days
                            </p>
                        </div>
                        <div class="text-3xl">📅</div>
                    </div>
                </div>

                <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-sm text-zinc-600 dark:text-zinc-400">Leave Balance</p>
                            <p class="text-2xl font-bold text-zinc-900 dark:text-white mt-1">
                                {{ $employee->leaveBalances()->sum('remaining_days') ?? 0 }} days
                            </p>
                        </div>
                        <div class="text-3xl">🗓</div>
                    </div>
                    <a href="{{ route('leave-requests.create') }}" class="w-full px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition text-center">
                        Request Leave
                    </a>
                </div>
            </div>

            <!-- Recent Check-in Records -->
            <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold text-zinc-900 dark:text-white mb-4">Recent Check-in Records</h2>

                @php
                    $recentRecords = $employee->checkInOuts()
                        ->orderBy('work_date', 'desc')
                        ->limit(7)
                        ->get();
                @endphp

                @if ($recentRecords->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-zinc-50 dark:bg-zinc-800">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-zinc-900 dark:text-white">Date</th>
                                    <th class="px-4 py-3 text-left font-semibold text-zinc-900 dark:text-white">Check In</th>
                                    <th class="px-4 py-3 text-left font-semibold text-zinc-900 dark:text-white">Check Out</th>
                                    <th class="px-4 py-3 text-left font-semibold text-zinc-900 dark:text-white">Hours</th>
                                    <th class="px-4 py-3 text-left font-semibold text-zinc-900 dark:text-white">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                                @foreach ($recentRecords as $record)
                                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800">
                                        <td class="px-4 py-3 text-zinc-900 dark:text-white">
                                            {{ $record->work_date->format('M d, Y') }}
                                        </td>
                                        <td class="px-4 py-3 text-zinc-900 dark:text-white">
                                            {{ $record->check_in_time?->format('H:i A') ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3 text-zinc-900 dark:text-white">
                                            {{ $record->check_out_time?->format('H:i A') ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3 text-zinc-900 dark:text-white">
                                            {{ $record->hours_worked ? number_format($record->hours_worked, 2) . ' hrs' : '-' }}
                                        </td>
                                        <td class="px-4 py-3">
                                            @if ($record->status === 'checked_in')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200">
                                                    Checked In
                                                </span>
                                            @elseif ($record->status === 'checked_out')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">
                                                    Checked Out
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-200">
                                                    Pending
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12">
                        <p class="text-zinc-600 dark:text-zinc-400">No check-in records yet</p>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>

@script
<script>
    Livewire.on('notify', (data) => {
        console.log('Notification:', data);
    });
</script>
@endscript
