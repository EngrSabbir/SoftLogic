<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-10">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- HEADER -->
        <div class="mb-6">

            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900">Leave Requests</h1>
                    <p class="text-slate-600 text-sm">Manage employee leave requests</p>
                </div>
                <a href="{{ route('leave-requests.create') }}" class="px-6 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition">
                    + Request Leave
                </a>
            </div>

        </div>

        <!-- FILTERS -->
        <div class="mb-6 flex gap-2">
            <button wire:click="$set('filter', 'all')"
                    class="px-4 py-2 rounded-lg {{ $filter === 'all' ? 'bg-blue-600 text-white' : 'bg-white text-slate-700 border' }}">
                All
            </button>
            <button wire:click="$set('filter', 'pending')"
                    class="px-4 py-2 rounded-lg {{ $filter === 'pending' ? 'bg-yellow-600 text-white' : 'bg-white text-slate-700 border' }}">
                Pending
            </button>
            <button wire:click="$set('filter', 'approved')"
                    class="px-4 py-2 rounded-lg {{ $filter === 'approved' ? 'bg-green-600 text-white' : 'bg-white text-slate-700 border' }}">
                Approved
            </button>
            <button wire:click="$set('filter', 'rejected')"
                    class="px-4 py-2 rounded-lg {{ $filter === 'rejected' ? 'bg-red-600 text-white' : 'bg-white text-slate-700 border' }}">
                Rejected
            </button>
        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-2xl shadow border overflow-hidden">

            @if($requests->count())

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-slate-100 text-left">
                        <tr>
                            <th class="p-4">#</th>
                            <th class="p-4">Employee</th>
                            <th class="p-4">Leave Type</th>
                            <th class="p-4">Start Date</th>
                            <th class="p-4">End Date</th>
                            <th class="p-4">Days</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($requests as $key => $request)

                        <tr class="border-t hover:bg-slate-50">

                            <td class="p-4 font-semibold">{{ $requests->firstItem() + $key }}</td>

                            <td class="p-4">{{ $request->employee->name ?? 'N/A' }}</td>

                            <td class="p-4">{{ $request->leaveType->name ?? 'N/A' }}</td>

                            <td class="p-4">{{ $request->start_date->format('d M Y') }}</td>

                            <td class="p-4">{{ $request->end_date->format('d M Y') }}</td>

                            <td class="p-4">
                                <span class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">
                                    {{ $request->days_requested }} days
                                </span>
                            </td>

                            <td class="p-4 text-center">
                                <span class="px-3 py-1 text-xs rounded-full
                                    {{ $request->status === 'pending'
                                        ? 'bg-yellow-100 text-yellow-700'
                                        : ($request->status === 'approved'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-red-100 text-red-700') }}">
                                    {{ ucfirst($request->status) }}
                                </span>
                            </td>

                            <td class="p-4 text-center">

                                <a href="{{ route('leave-requests.show', $request->id) }}"
                                   class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200">
                                    View
                                </a>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            <div class="p-4 border-t">
                {{ $requests->links() }}
            </div>

            @else

            <!-- EMPTY -->
            <div class="text-center py-10 text-gray-500">
                No leave requests found
            </div>

            @endif

        </div>

    </div>
</div>
