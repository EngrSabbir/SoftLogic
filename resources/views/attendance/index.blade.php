<x-layouts.app>
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Attendance</h1>
        @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdmin() || auth()->user()->isHrAdmin() || auth()->user()->isAccountAdmin() || auth()->user()->isEmployee())
            <div class="flex gap-2">
                <form method="POST" action="{{ route('attendance.checkin') }}">
                    @csrf
                    @if(auth()->user()->isEmployee())
                         @php
                            $employee = \App\Models\Employee::where('email', auth()->user()->email)->first();
                         @endphp
                         @if($employee)
                            <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                         @endif
                    @endif
                    <button type="submit" class="bg-green-500 text-white px-3 py-2 rounded">Check In</button>
                </form>
                <form method="POST" action="{{ route('attendance.checkout') }}">
                    @csrf
                    @if(auth()->user()->isEmployee())
                         @php
                            $employee = \App\Models\Employee::where('email', auth()->user()->email)->first();
                         @endphp
                         @if($employee)
                            <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                         @endif
                    @endif
                    <button type="submit" class="bg-yellow-500 text-white px-3 py-2 rounded">Check Out</button>
                </form>
            </div>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Employee</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Company</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Check In</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Check Out</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Notes</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($attendances as $att)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">{{ $att->date ? $att->date->format('Y-m-d') : '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $att->employee->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $att->company->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($att->check_in_at)
                                <span class="text-green-600 font-semibold">{{ $att->check_in_at->setTimezone(config('datetime.timezone'))->format('h:i:s A') }}</span>
                                <div class="text-xs text-gray-500">{{ $att->check_in_at->setTimezone(config('datetime.timezone'))->format('d M Y') }}</div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($att->check_out_at)
                                <span class="text-red-600 font-semibold">{{ $att->check_out_at->setTimezone(config('datetime.timezone'))->format('h:i:s A') }}</span>
                                <div class="text-xs text-gray-500">{{ $att->check_out_at->setTimezone(config('datetime.timezone'))->format('d M Y') }}</div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">{{ $att->notes ?? '' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            @php $user = auth()->user(); @endphp
                            @if($user->isSuperAdmin() || ($user->isAdmin() || $user->isHrAdmin()) && $user->belongsToCompanyId($att->company_id))
                                <form method="POST" action="{{ route('attendance.checkin') }}" style="display:inline;">
                                    @csrf
                                    <input type="hidden" name="employee_id" value="{{ $att->employee_id }}">
                                    <button type="submit" class="text-green-600 hover:text-green-900">Check In</button>
                                </form>
                                <form method="POST" action="{{ route('attendance.checkout') }}" style="display:inline; margin-left:8px;">
                                    @csrf
                                    <input type="hidden" name="employee_id" value="{{ $att->employee_id }}">
                                    <button type="submit" class="text-yellow-600 hover:text-yellow-900">Check Out</button>
                                </form>
                            @else
                                <span class="text-gray-500">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">No attendance records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $attendances->links() }}
    </div>
</div>
</x-layouts.app>
