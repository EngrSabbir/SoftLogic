<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-900 dark:to-slate-800 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">Shift Swaps</h1>
            <p class="text-slate-600 dark:text-slate-400">Manage and approve shift swap requests</p>
        </div>

        <!-- Filters -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Status</label>
                <select wire:model.live="status_filter"
                    class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-slate-700 dark:text-white transition">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>

            @if(!auth()->user()->isEmployee())
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">View</label>
                    <select wire:model.live="view_filter"
                        class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-slate-700 dark:text-white transition">
                        <option value="all">All Requests</option>
                        <option value="my_requests">My Requests</option>
                        <option value="for_approval">For My Approval</option>
                    </select>
                </div>
            @endif
        </div>

        <!-- Success/Error Messages -->
        @if (session()->has('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg dark:bg-green-900 dark:border-green-700 dark:text-green-200 flex items-start gap-3">
                <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg dark:bg-red-900 dark:border-red-700 dark:text-red-200 flex items-start gap-3">
                <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Swap Requests -->
        @if($swaps->count())
            <div class="space-y-4">
                @foreach($swaps as $swap)
                    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-6 border-l-4 {{ $swap->status === 'pending' ? 'border-yellow-500' : ($swap->status === 'approved' ? 'border-green-500' : 'border-red-500') }}">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- From Shift -->
                            <div>
                                <p class="text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase mb-2">From Shift</p>
                                <div class="bg-slate-50 dark:bg-slate-700 p-4 rounded-lg">
                                    <p class="font-semibold text-slate-900 dark:text-white">{{ $swap->fromShift->employee->name }}</p>
                                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                                        <span class="font-mono">{{ $swap->fromShift->start_time }}-{{ $swap->fromShift->end_time }}</span>
                                    </p>
                                    <p class="text-sm text-slate-600 dark:text-slate-400">
                                        {{ $swap->fromShift->shift_date->format('M d, Y') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Arrow -->
                            <div class="flex items-center justify-center">
                                <div class="text-2xl text-slate-400 dark:text-slate-500">⇄</div>
                            </div>

                            <!-- To Shift -->
                            <div>
                                <p class="text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase mb-2">To Shift</p>
                                <div class="bg-slate-50 dark:bg-slate-700 p-4 rounded-lg">
                                    <p class="font-semibold text-slate-900 dark:text-white">{{ $swap->toShift->employee->name }}</p>
                                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                                        <span class="font-mono">{{ $swap->toShift->start_time }}-{{ $swap->toShift->end_time }}</span>
                                    </p>
                                    <p class="text-sm text-slate-600 dark:text-slate-400">
                                        {{ $swap->toShift->shift_date->format('M d, Y') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Reason & Status -->
                        <div class="mt-6 pt-6 border-t border-slate-200 dark:border-slate-700 grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <p class="text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase mb-2">Reason</p>
                                <p class="text-slate-700 dark:text-slate-300 text-sm">{{ $swap->reason ?: 'No reason provided' }}</p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold text-slate-600 dark:text-slate-400 uppercase mb-2">Status</p>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold inline-block
                                    {{ $swap->status === 'pending' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' : '' }}
                                    {{ $swap->status === 'approved' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : '' }}
                                    {{ $swap->status === 'rejected' ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' : '' }}
                                ">
                                    {{ ucfirst($swap->status) }}
                                </span>
                            </div>

                            <div class="flex items-center justify-end gap-2">
                                @if($swap->status === 'pending')
                                    <button wire:click="approve({{ $swap->id }})" class="inline-flex items-center gap-1 px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition text-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Approve
                                    </button>
                                    <button wire:click="reject({{ $swap->id }})" class="inline-flex items-center gap-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition text-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        Reject
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $swaps->links(data: ['scrollTo' => false]) }}
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-16 text-center">
                <svg class="w-20 h-20 mx-auto text-slate-400 dark:text-slate-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m0 0l4 4m10-4v12m0 0l4-4m0 0l-4-4"></path>
                </svg>
                <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-2">No swap requests</h3>
                <p class="text-slate-600 dark:text-slate-400">No shift swap requests found for the selected filters</p>
            </div>
        @endif
    </div>
</div>
