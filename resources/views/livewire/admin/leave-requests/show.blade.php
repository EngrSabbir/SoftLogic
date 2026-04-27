<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-10">

    <div class="mx-auto max-w-3xl px-4">

        <!-- Header -->
        <div class="mb-6">
            <a href="{{ route('leave-requests.index') }}" class="text-blue-600 hover:text-blue-700 mb-2">← Back to Requests</a>
            <h1 class="text-3xl font-bold text-slate-900">Leave Request Details</h1>
        </div>

        <!-- Request Details -->
        <div class="bg-white rounded-2xl shadow-lg border p-6 mb-6">

            <div class="grid grid-cols-2 gap-4">

                <div>
                    <p class="text-sm text-slate-600">Employee</p>
                    <p class="text-lg font-semibold">{{ $request->employee->name ?? 'N/A' }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-600">Leave Type</p>
                    <p class="text-lg font-semibold">{{ $request->leaveType->name ?? 'N/A' }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-600">Start Date</p>
                    <p class="text-lg font-semibold">{{ $request->start_date->format('d M Y') }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-600">End Date</p>
                    <p class="text-lg font-semibold">{{ $request->end_date->format('d M Y') }}</p>
                </div>

                <div>
                    <p class="text-sm text-slate-600">Days Requested</p>
                    <p class="text-lg font-semibold">{{ $request->days_requested }} days</p>
                </div>

                <div>
                    <p class="text-sm text-slate-600">Status</p>
                    <span class="px-3 py-1 text-xs rounded-full inline-block
                        {{ $request->status === 'pending'
                            ? 'bg-yellow-100 text-yellow-700'
                            : ($request->status === 'approved'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-red-100 text-red-700') }}">
                        {{ ucfirst($request->status) }}
                    </span>
                </div>

            </div>

            @if($request->reason)
            <div class="mt-6 pt-6 border-t">
                <p class="text-sm text-slate-600 mb-2">Reason</p>
                <p class="text-slate-700">{{ $request->reason }}</p>
            </div>
            @endif

        </div>

        <!-- Action Buttons -->
        @if($request->status === 'pending')
        <div class="bg-white rounded-2xl shadow-lg border p-6 flex gap-3">

            <button wire:click="approve"
                    class="px-6 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 shadow">
                Approve Request
            </button>

            <button wire:click="reject"
                    class="px-6 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 shadow">
                Reject Request
            </button>

            <a href="{{ route('leave-requests.index') }}"
               class="px-6 py-3 bg-slate-200 rounded-xl hover:bg-slate-300 transition">
                Back
            </a>

        </div>
        @else
        <div class="bg-white rounded-2xl shadow-lg border p-6">

            <a href="{{ route('leave-requests.index') }}"
               class="px-6 py-3 bg-slate-200 rounded-xl hover:bg-slate-300 transition">
                Back to Requests
            </a>

        </div>
        @endif

    </div>

</div>
