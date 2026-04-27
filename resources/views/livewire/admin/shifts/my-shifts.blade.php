<div class="space-y-8">
    <!-- Header -->
    <div>
        <flux:heading size="xl" level="1">
            {{ __('My Shifts') }}
        </flux:heading>
        <flux:subheading size="lg" class="mb-6">
            {{ __('View and manage your scheduled shifts') }}
        </flux:subheading>
        <flux:separator variant="subtle"/>
    </div>

    <!-- Filter Tabs -->
    <div class="flex flex-wrap gap-2">
        @foreach(['upcoming' => __('Upcoming'), 'completed' => __('Completed'), 'all' => __('All Shifts')] as $filterValue => $label)
            <button wire:click="$set('filter', '{{ $filterValue }}')" @class([
                'px-4 py-2 rounded-lg font-medium transition',
                'bg-blue-600 text-white shadow-md' => $filter === $filterValue,
                'bg-zinc-200 text-zinc-900 hover:bg-zinc-300 dark:bg-zinc-700 dark:text-white dark:hover:bg-zinc-600' => $filter !== $filterValue,
            ])>
                {{ $label }}
            </button>
        @endforeach
    </div>

    <!-- Statistics Cards -->
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
        <!-- Total Hours Card -->
        <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-zinc-600 dark:text-zinc-400">{{ __('Total Hours') }}</p>
                    <p class="mt-2 text-3xl font-bold text-zinc-900 dark:text-white">
                        {{ number_format($shifts->sum(function($s) { return $s->getDurationInHours(); }), 1) }}h
                    </p>
                </div>
                <div class="rounded-lg bg-blue-100 p-3 dark:bg-blue-900">
                    <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Upcoming Shifts Card -->
        <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-zinc-600 dark:text-zinc-400">{{ __('Upcoming Shifts') }}</p>
                    <p class="mt-2 text-3xl font-bold text-zinc-900 dark:text-white">
                        {{ $shifts->where('shift_date', '>=', now()->toDateString())->count() }}
                    </p>
                </div>
                <div class="rounded-lg bg-green-100 p-3 dark:bg-green-900">
                    <svg class="h-6 w-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Completed Shifts Card -->
        <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-zinc-600 dark:text-zinc-400">{{ __('Completed Shifts') }}</p>
                    <p class="mt-2 text-3xl font-bold text-zinc-900 dark:text-white">
                        {{ $shifts->where('shift_date', '<', now()->toDateString())->count() }}
                    </p>
                </div>
                <div class="rounded-lg bg-orange-100 p-3 dark:bg-orange-900">
                    <svg class="h-6 w-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m7-4a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Pending Swaps Card -->
        <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-zinc-600 dark:text-zinc-400">{{ __('Pending Swaps') }}</p>
                    <p class="mt-2 text-3xl font-bold text-zinc-900 dark:text-white">
                        {{ $shifts->sum(function($s) { return $s->swapsFrom->where('status', 'pending')->count(); }) }}
                    </p>
                </div>
                <div class="rounded-lg bg-purple-100 p-3 dark:bg-purple-900">
                    <svg class="h-6 w-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m0 0l4 4m10-4v12m0 0l4-4m0 0l-4-4"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Shifts Table -->
    @if($shifts->count())
        <div class="rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-700/50">
                            <th class="px-6 py-4 text-left font-semibold text-zinc-900 dark:text-white">{{ __('Date') }}</th>
                            <th class="px-6 py-4 text-left font-semibold text-zinc-900 dark:text-white">{{ __('Time') }}</th>
                            <th class="px-6 py-4 text-left font-semibold text-zinc-900 dark:text-white">{{ __('Department') }}</th>
                            <th class="px-6 py-4 text-left font-semibold text-zinc-900 dark:text-white">{{ __('Type') }}</th>
                            <th class="px-6 py-4 text-left font-semibold text-zinc-900 dark:text-white">{{ __('Duration') }}</th>
                            <th class="px-6 py-4 text-left font-semibold text-zinc-900 dark:text-white">{{ __('Status') }}</th>
                            <th class="px-6 py-4 text-right font-semibold text-zinc-900 dark:text-white">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @foreach($shifts as $shift)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-zinc-900 dark:text-white">{{ $shift->shift_date->format('M d, Y') }}</div>
                                    <div class="text-xs text-zinc-500">
                                        @if($shift->isPast())
                                            <span class="text-gray-500">{{ __('Past') }}</span>
                                        @else
                                            <span class="text-green-600 dark:text-green-400">{{ __('Upcoming') }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-mono text-sm text-zinc-700 dark:text-zinc-300">{{ $shift->start_time }}-{{ $shift->end_time }}</td>
                                <td class="px-6 py-4 text-zinc-700 dark:text-zinc-300">{{ $shift->department->name }}</td>
                                <td class="px-6 py-4">
                                    <span @class([
                                        'px-3 py-1 rounded-full text-xs font-semibold inline-block',
                                        'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' => $shift->shift_type === 'morning',
                                        'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200' => $shift->shift_type === 'evening',
                                        'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200' => $shift->shift_type === 'night',
                                        'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200' => $shift->shift_type === 'custom',
                                    ])>
                                        {{ ucfirst($shift->shift_type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-medium text-zinc-900 dark:text-white">{{ number_format($shift->getDurationInHours(), 1) }}h</td>
                                <td class="px-6 py-4">
                                    <span @class([
                                        'px-3 py-1 rounded-full text-xs font-semibold inline-block',
                                        'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' => $shift->status === 'draft',
                                        'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' => $shift->status === 'published',
                                        'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' => $shift->status === 'locked',
                                    ])>
                                        {{ ucfirst($shift->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if(!$shift->isPast() && $shift->status !== 'locked')
                                        <a href="{{ route('shifts.swaps.request', $shift->id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-sm hover:shadow-md transition text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m0 0l4 4m10-4v12m0 0l4-4m0 0l-4-4"></path>
                                            </svg>
                                            {{ __('Swap') }}
                                        </a>
                                    @else
                                        <span class="text-gray-400 text-sm">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="border-t border-zinc-200 dark:border-zinc-700 px-6 py-4 bg-zinc-50 dark:bg-zinc-700/50">
                {{ $shifts->links(data: ['scrollTo' => false]) }}
            </div>
        </div>
    @else
        <!-- Empty State -->
        <div class="rounded-2xl border border-zinc-200 bg-white p-12 text-center shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
            <svg class="h-20 w-20 mx-auto text-zinc-400 dark:text-zinc-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <h3 class="text-lg font-semibold text-zinc-900 dark:text-white mb-2">{{ __('No shifts assigned') }}</h3>
            <p class="text-zinc-600 dark:text-zinc-400">{{ __('Your shifts will appear here when they are assigned') }}</p>
        </div>
    @endif
</div>
