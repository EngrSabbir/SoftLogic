<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-10">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- HEADER -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-slate-900">Attendance Records</h1>
            <p class="text-slate-600 text-sm">View and manage attendance</p>
        </div>

        <!-- FILTERS -->
        <div class="mb-6 flex gap-4 flex-wrap">
            <div class="flex-1 min-w-48">
                <label class="block text-sm font-medium text-slate-700 mb-2">Search by Date</label>
                <input type="date" wire:model.live="searchDate" class="w-full px-4 py-2 rounded-lg border border-slate-300">
            </div>

            @if(auth()->user()->role !== 'employee')
            <div class="flex-1 min-w-48">
                <label class="block text-sm font-medium text-slate-700 mb-2">Search by Employee</label>
                <input type="text" wire:model.live="searchEmployee" placeholder="Employee name..." class="w-full px-4 py-2 rounded-lg border border-slate-300">
            </div>
            @endif

            <div class="flex items-end">
                <button wire:click="$set('searchDate', ''); $set('searchEmployee', '')" class="px-4 py-2 rounded-lg bg-slate-300 text-slate-700 hover:bg-slate-400">
                    Clear Filters
                </button>
            </div>
        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-2xl shadow border overflow-hidden">

            @if($attendances->count())

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-slate-100 text-left">
                        <tr>
                            <th class="p-4">#</th>
                            @if(auth()->user()->role !== 'employee')
                            <th class="p-4">Employee</th>
                            @endif
                            <th class="p-4">Date</th>
                            <th class="p-4">Check-in Time</th>
                            <th class="p-4">Check-out Time</th>
                            <th class="p-4">Hours Worked</th>
                            <th class="p-4">Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($attendances as $key => $attendance)

                        <tr class="border-t hover:bg-slate-50">

                            <td class="p-4 font-semibold">{{ $attendances->firstItem() + $key }}</td>

                            @if(auth()->user()->role !== 'employee')
                            <td class="p-4">{{ $attendance->employee->name ?? 'N/A' }}</td>
                            @endif

                            <td class="p-4">{{ $attendance->work_date->format('d M Y') }}</td>

                            <td class="p-4">
                                @if($attendance->check_in_time)
                                    {{ $attendance->check_in_time->format('h:i A') }}
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>

                            <td class="p-4">
                                @if($attendance->check_out_time)
                                    {{ $attendance->check_out_time->format('h:i A') }}
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>

                            <td class="p-4">
                                <span class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">
                                    {{ number_format($attendance->hours_worked, 2) }} hrs
                                </span>
                            </td>

                            <td class="p-4">
                                <span class="px-3 py-1 text-xs rounded-full
                                    {{ $attendance->status === 'checked_out'
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ ucfirst(str_replace('_', ' ', $attendance->status ?? 'pending')) }}
                                </span>
                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            <div class="p-4 border-t">
                {{ $attendances->links() }}
            </div>

            @else

            <!-- EMPTY -->
            <div class="text-center py-10 text-gray-500">
                No attendance records found
            </div>

            @endif

        </div>

    </div>
</div>
