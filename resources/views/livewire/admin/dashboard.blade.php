<div class="py-6 px-4 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl space-y-6">

        {{-- ── Header ── --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900 dark:text-white tracking-tight">
                    {{ __('Dashboard') }}
                </h1>
                <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">
                    {{ __('People, leave, attendance, payroll at a glance.') }}
                </p>
            </div>
            @if ($stats['company'])
                <span class="inline-flex items-center gap-2 self-start sm:self-auto rounded-full border border-slate-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 px-4 py-1.5 text-sm font-medium text-slate-700 dark:text-zinc-200 shadow-sm">
                    <span class="h-2 w-2 rounded-full bg-emerald-500 flex-shrink-0"></span>
                    {{ $stats['company']->name ?? __('Active Company') }}
                </span>
            @endif
        </div>

        <div class="border-t border-slate-200 dark:border-zinc-800"></div>

        {{-- ── No Company Banner ── --}}
        @if (! $stats['company'])
            <div class="rounded-2xl border border-amber-200 bg-amber-50 dark:border-amber-800/50 dark:bg-amber-950/30 p-5">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <p class="font-semibold text-amber-900 dark:text-amber-200">{{ __('No company selected') }}</p>
                        <p class="mt-0.5 text-sm text-amber-700 dark:text-amber-400">
                            {{ __('Choose or create a company to see stats and manage resources.') }}
                        </p>
                    </div>
                    <div class="flex gap-2 flex-shrink-0">
                        <a href="{{ route('companies.index') }}" wire:navigate
                           class="rounded-xl bg-amber-600 hover:bg-amber-700 active:bg-amber-800 px-4 py-2 text-sm font-semibold text-white transition-colors">
                            {{ __('Select Company') }}
                        </a>
                        <a href="{{ route('companies.create') }}" wire:navigate
                           class="rounded-xl border border-amber-400 bg-white dark:bg-transparent px-4 py-2 text-sm font-semibold text-amber-700 dark:text-amber-300 hover:bg-amber-50 dark:hover:bg-amber-900/30 transition-colors">
                            {{ __('Create New') }}
                        </a>
                    </div>
                </div>
            </div>

        @else
            @php
                $happiness    = 80;
                $newEmployees = max(0, (int) floor($stats['employees'] * 0.1));
                $leaveCount   = $stats['leaves']['pending'] + $stats['leaves']['approved'] + $stats['leaves']['rejected'];
                $totalLeave   = max(1, $leaveCount);
                $approvedPct  = round($stats['leaves']['approved'] / $totalLeave * 100);
                $pendingPct   = round($stats['leaves']['pending']  / $totalLeave * 100);
                $rejectedPct  = 100 - $approvedPct - $pendingPct;

                $presentPct   = isset($stats['attendance']['present'], $stats['employees']) && $stats['employees']
                                    ? round($stats['attendance']['present'] / $stats['employees'] * 100) : 80;
                $onTimePct    = $stats['attendance']['on_time_pct'] ?? 71;
                $latePct      = $stats['attendance']['late_pct']    ?? 12;
                $presentCount = $stats['attendance']['present']  ?? 73;
                $absentCount  = $stats['attendance']['absent']   ?? 7;
                $onLeaveCount = $stats['attendance']['on_leave'] ?? 12;

                $leavesUrl  = \Illuminate\Support\Facades\Route::has('leaves.index')  ? route('leaves.index')  : null;
                $payrollUrl = \Illuminate\Support\Facades\Route::has('payroll.index') ? route('payroll.index') : null;
            @endphp

            {{-- ── Stat Tiles ── --}}
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-3 sm:gap-4">
                @foreach ([
                    ['label' => __('Total employees'), 'value' => $stats['employees'],                                         'delta' => '+15%', 'up' => true],
                    ['label' => __('Number of leave'),  'value' => $leaveCount,                                                'delta' => '-10%', 'up' => false],
                    ['label' => __('New employees'),    'value' => $newEmployees,                                              'delta' => '+12%', 'up' => true],
                    ['label' => __('Happiness rate'),   'value' => $happiness . '%',                                           'delta' => '-12%', 'up' => false],
                    ['label' => __('Requests'),         'value' => $stats['leaves']['pending'] + $stats['leaves']['approved'], 'delta' => '+5%',  'up' => true],
                ] as $tile)
                    <div class="group rounded-2xl border border-slate-200 dark:border-zinc-700/60 bg-white dark:bg-zinc-800/60 p-4 sm:p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                        <p class="text-[11px] font-semibold uppercase tracking-widest text-slate-400 dark:text-zinc-500 truncate">
                            {{ $tile['label'] }}
                        </p>
                        <div class="mt-3 flex items-end justify-between gap-2">
                            <p class="font-mono text-[28px] font-semibold leading-none text-slate-900 dark:text-white">
                                {{ $tile['value'] }}
                            </p>
                            <span @class([
                                'mb-0.5 flex-shrink-0 rounded-lg px-2 py-0.5 text-xs font-bold',
                                'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400' =>  $tile['up'],
                                'bg-rose-50 text-rose-600 dark:bg-rose-950/60 dark:text-rose-400'            => !$tile['up'],
                            ])>{{ $tile['delta'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- ── Leave Requests + Attendance ── --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

                {{-- Leave Requests --}}
                <div class="rounded-2xl border border-slate-200 dark:border-zinc-700/60 bg-white dark:bg-zinc-800/60 shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-zinc-700/60">
                        <h2 class="text-sm font-semibold text-slate-800 dark:text-zinc-100">{{ __('Leave requests') }}</h2>
                        @if ($leavesUrl)
                            <a href="{{ $leavesUrl }}" wire:navigate
                               class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 hover:underline transition-colors">
                                {{ __('View all') }} →
                            </a>
                        @endif
                    </div>

                    <div class="divide-y divide-slate-50 dark:divide-zinc-700/40">
                        @forelse ($stats['recent_leaves'] ?? [] as $leave)
                            <div class="flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50/60 dark:hover:bg-zinc-700/20 transition-colors">
                                <div class="h-9 w-9 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0 bg-blue-50 text-blue-700 dark:bg-blue-950/50 dark:text-blue-300">
                                    {{ strtoupper(substr($leave->user->name ?? 'U', 0, 2)) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold text-slate-800 dark:text-zinc-100 truncate">
                                        {{ $leave->user->name ?? '—' }}
                                    </p>
                                    <p class="text-xs text-slate-400 dark:text-zinc-500 mt-0.5">
                                        {{ \Carbon\Carbon::parse($leave->start_date)->format('M d') }}
                                        @if ($leave->end_date && $leave->end_date !== $leave->start_date)
                                            – {{ \Carbon\Carbon::parse($leave->end_date)->format('M d') }}
                                        @endif
                                        · {{ ucfirst($leave->type ?? 'Leave') }}
                                    </p>
                                </div>
                                <span @class([
                                    'flex-shrink-0 rounded-lg px-2.5 py-1 text-xs font-semibold',
                                    'bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300'         => $leave->status === 'pending',
                                    'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300' => $leave->status === 'approved',
                                    'bg-rose-50 text-rose-600 dark:bg-rose-950/50 dark:text-rose-400'             => $leave->status === 'rejected',
                                ])>{{ ucfirst($leave->status) }}</span>
                            </div>
                        @empty
                            @foreach ([
                                ['initials' => 'AH', 'name' => 'Arif Hossain',  'dates' => 'Apr 28 – Apr 30', 'type' => 'Annual', 'status' => 'pending'],
                                ['initials' => 'SI', 'name' => 'Sadia Islam',   'dates' => 'Apr 25 – Apr 26', 'type' => 'Sick',   'status' => 'approved'],
                                ['initials' => 'RK', 'name' => 'Raihan Karim',  'dates' => 'Apr 22',          'type' => 'Casual', 'status' => 'rejected'],
                                ['initials' => 'NJ', 'name' => 'Nusrat Jahan',  'dates' => 'May 1 – May 3',   'type' => 'Annual', 'status' => 'pending'],
                            ] as $row)
                                <div class="flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50/60 dark:hover:bg-zinc-700/20 transition-colors">
                                    <div class="h-9 w-9 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0 bg-blue-50 text-blue-700 dark:bg-blue-950/50 dark:text-blue-300">
                                        {{ $row['initials'] }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-semibold text-slate-800 dark:text-zinc-100">{{ $row['name'] }}</p>
                                        <p class="text-xs text-slate-400 dark:text-zinc-500 mt-0.5">{{ $row['dates'] }} · {{ $row['type'] }}</p>
                                    </div>
                                    <span @class([
                                        'flex-shrink-0 rounded-lg px-2.5 py-1 text-xs font-semibold',
                                        'bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300'         => $row['status'] === 'pending',
                                        'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300' => $row['status'] === 'approved',
                                        'bg-rose-50 text-rose-600 dark:bg-rose-950/50 dark:text-rose-400'             => $row['status'] === 'rejected',
                                    ])>{{ ucfirst($row['status']) }}</span>
                                </div>
                            @endforeach
                        @endforelse
                    </div>
                </div>

                {{-- Today's Attendance --}}
                <div class="rounded-2xl border border-slate-200 dark:border-zinc-700/60 bg-white dark:bg-zinc-800/60 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 dark:border-zinc-700/60">
                        <h2 class="text-sm font-semibold text-slate-800 dark:text-zinc-100">{{ __("Today's attendance") }}</h2>
                    </div>

                    <div class="p-5 space-y-5">
                        {{-- 3 count boxes --}}
                        <div class="grid grid-cols-3 gap-3">
                            <div class="rounded-xl bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-100 dark:border-emerald-900/40 p-3 sm:p-4 text-center">
                                <p class="font-mono text-2xl sm:text-3xl font-semibold text-emerald-700 dark:text-emerald-400">{{ $presentCount }}</p>
                                <p class="mt-1 text-[10px] font-bold uppercase tracking-widest text-emerald-500 dark:text-emerald-600">{{ __('Present') }}</p>
                            </div>
                            <div class="rounded-xl bg-rose-50 dark:bg-rose-950/30 border border-rose-100 dark:border-rose-900/40 p-3 sm:p-4 text-center">
                                <p class="font-mono text-2xl sm:text-3xl font-semibold text-rose-600 dark:text-rose-400">{{ $absentCount }}</p>
                                <p class="mt-1 text-[10px] font-bold uppercase tracking-widest text-rose-400 dark:text-rose-600">{{ __('Absent') }}</p>
                            </div>
                            <div class="rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-100 dark:border-amber-900/40 p-3 sm:p-4 text-center">
                                <p class="font-mono text-2xl sm:text-3xl font-semibold text-amber-600 dark:text-amber-400">{{ $onLeaveCount }}</p>
                                <p class="mt-1 text-[10px] font-bold uppercase tracking-widest text-amber-400 dark:text-amber-600">{{ __('On Leave') }}</p>
                            </div>
                        </div>

                        {{-- Progress bars --}}
                        <div class="space-y-3">
                            @foreach ([
                                ['label' => __('Present rate'),  'pct' => $presentPct, 'color' => 'bg-emerald-500'],
                                ['label' => __('On time'),       'pct' => $onTimePct,  'color' => 'bg-blue-500'],
                                ['label' => __('Late arrivals'), 'pct' => $latePct,    'color' => 'bg-amber-400'],
                            ] as $bar)
                                <div>
                                    <div class="flex justify-between items-center mb-1.5">
                                        <span class="text-xs text-slate-500 dark:text-zinc-400">{{ $bar['label'] }}</span>
                                        <span class="text-xs font-semibold text-slate-700 dark:text-zinc-300">{{ $bar['pct'] }}%</span>
                                    </div>
                                    <div class="h-1.5 w-full rounded-full bg-slate-100 dark:bg-zinc-700 overflow-hidden">
                                        <div class="h-full rounded-full {{ $bar['color'] }} transition-all duration-700"
                                             style="width: {{ $bar['pct'] }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Payroll + Leave Donut ── --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

                {{-- Payroll --}}
                <div class="lg:col-span-2 rounded-2xl border border-slate-200 dark:border-zinc-700/60 bg-white dark:bg-zinc-800/60 shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-zinc-700/60">
                        <h2 class="text-sm font-semibold text-slate-800 dark:text-zinc-100">{{ __('Payroll by department') }}</h2>
                        @if ($payrollUrl)
                            <a href="{{ $payrollUrl }}" wire:navigate
                               class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline transition-colors">
                                {{ __('View all') }} →
                            </a>
                        @endif
                    </div>
                    <div class="p-5 space-y-4">
                        @foreach ($stats['payroll_by_dept'] ?? [
                            ['dept' => 'Engineering', 'amount' => 420000, 'pct' => 90],
                            ['dept' => 'Sales',       'amount' => 305000, 'pct' => 65],
                            ['dept' => 'HR',          'amount' => 180000, 'pct' => 38],
                            ['dept' => 'Finance',     'amount' => 130000, 'pct' => 28],
                        ] as $row)
                            <div class="flex items-center gap-3 sm:gap-4">
                                <span class="w-24 flex-shrink-0 text-sm font-medium text-slate-600 dark:text-zinc-400 truncate">
                                    {{ $row['dept'] }}
                                </span>
                                <div class="flex-1 h-1.5 rounded-full bg-slate-100 dark:bg-zinc-700 overflow-hidden">
                                    <div class="h-full rounded-full bg-blue-500 transition-all duration-700"
                                         style="width: {{ $row['pct'] }}%"></div>
                                </div>
                                <span class="w-28 flex-shrink-0 text-right font-mono text-sm font-medium text-slate-700 dark:text-zinc-200">
                                    ৳ {{ number_format($row['amount']) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Leave Donut --}}
                <div class="rounded-2xl border border-slate-200 dark:border-zinc-700/60 bg-white dark:bg-zinc-800/60 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 dark:border-zinc-700/60">
                        <h2 class="text-sm font-semibold text-slate-800 dark:text-zinc-100">{{ __('Leave breakdown') }}</h2>
                    </div>
                    <div class="p-5 flex flex-col items-center gap-5">
                        <svg viewBox="0 0 110 110" class="w-32 h-32" aria-hidden="true">
                            @php
                                $circumference  = 2 * M_PI * 40;
                                $approvedDash   = $circumference * ($approvedPct / 100);
                                $pendingDash    = $circumference * ($pendingPct  / 100);
                                $rejectedDash   = $circumference * ($rejectedPct / 100);
                                $pendingOffset  = -$approvedDash;
                                $rejectedOffset = -$approvedDash - $pendingDash;
                            @endphp
                            <circle cx="55" cy="55" r="40" fill="none" stroke="currentColor" stroke-width="12"
                                    class="text-slate-100 dark:text-zinc-700"/>
                            <circle cx="55" cy="55" r="40" fill="none" stroke="#10b981" stroke-width="12"
                                    stroke-dasharray="{{ $approvedDash }} {{ $circumference }}"
                                    stroke-dashoffset="0" transform="rotate(-90 55 55)"/>
                            <circle cx="55" cy="55" r="40" fill="none" stroke="#f59e0b" stroke-width="12"
                                    stroke-dasharray="{{ $pendingDash }} {{ $circumference }}"
                                    stroke-dashoffset="{{ $pendingOffset }}" transform="rotate(-90 55 55)"/>
                            <circle cx="55" cy="55" r="40" fill="none" stroke="#f43f5e" stroke-width="12"
                                    stroke-dasharray="{{ $rejectedDash }} {{ $circumference }}"
                                    stroke-dashoffset="{{ $rejectedOffset }}" transform="rotate(-90 55 55)"/>
                            <text x="55" y="50" text-anchor="middle"
                                  font-family="ui-monospace,monospace" font-size="17" font-weight="700"
                                  fill="currentColor" class="text-slate-900 dark:text-white">{{ $leaveCount }}</text>
                            <text x="55" y="63" text-anchor="middle"
                                  font-family="ui-sans-serif,sans-serif" font-size="9" fill="#94a3b8">total</text>
                        </svg>
                        <div class="w-full space-y-2.5">
                            @foreach ([
                                ['color' => 'bg-emerald-500', 'label' => __('Approved'), 'count' => $stats['leaves']['approved']],
                                ['color' => 'bg-amber-400',   'label' => __('Pending'),  'count' => $stats['leaves']['pending']],
                                ['color' => 'bg-rose-500',    'label' => __('Rejected'), 'count' => $stats['leaves']['rejected']],
                            ] as $leg)
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="h-2.5 w-2.5 rounded-full {{ $leg['color'] }} flex-shrink-0"></span>
                                        <span class="text-sm text-slate-600 dark:text-zinc-400">{{ $leg['label'] }}</span>
                                    </div>
                                    <span class="font-mono text-sm font-semibold text-slate-800 dark:text-zinc-200">{{ $leg['count'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Recent Activity ── --}}
            <div class="rounded-2xl border border-slate-200 dark:border-zinc-700/60 bg-white dark:bg-zinc-800/60 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 dark:border-zinc-700/60">
                    <h2 class="text-sm font-semibold text-slate-800 dark:text-zinc-100">{{ __('Recent activity') }}</h2>
                </div>
                <div class="divide-y divide-slate-50 dark:divide-zinc-700/40">
                    @forelse ($stats['recent_activity'] ?? [] as $activity)
                        <div class="flex items-start gap-3 px-5 py-3.5 hover:bg-slate-50/60 dark:hover:bg-zinc-700/20 transition-colors">
                            <div class="h-9 w-9 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0 bg-blue-50 text-blue-700 dark:bg-blue-950/50 dark:text-blue-300">
                                {{ strtoupper(substr($activity->user->name ?? 'U', 0, 2)) }}
                            </div>
                            <p class="flex-1 text-sm text-slate-600 dark:text-zinc-400 leading-relaxed pt-0.5">
                                {{ $activity->description }}
                            </p>
                            <span class="flex-shrink-0 text-xs text-slate-400 dark:text-zinc-500 pt-1 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}
                            </span>
                        </div>
                    @empty
                        @foreach ([
                            ['initials' => 'AH', 'bg' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300',
                             'text' => 'Arif Hossain submitted a leave request for Apr 28–30.', 'time' => '2m ago'],
                            ['initials' => 'SI', 'bg' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300',
                             'text' => 'Leave approved for Sadia Islam — Apr 25–26.', 'time' => '1h ago'],
                            ['initials' => 'RK', 'bg' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300',
                             'text' => 'Raihan Karim was marked absent today.', 'time' => '3h ago'],
                            ['initials' => 'NJ', 'bg' => 'bg-rose-50 text-rose-600 dark:bg-rose-950/40 dark:text-rose-300',
                             'text' => 'Nusrat Jahan joined as Junior Designer (Engineering).', 'time' => 'Yesterday'],
                        ] as $row)
                            <div class="flex items-start gap-3 px-5 py-3.5 hover:bg-slate-50/60 dark:hover:bg-zinc-700/20 transition-colors">
                                <div class="h-9 w-9 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0 {{ $row['bg'] }}">
                                    {{ $row['initials'] }}
                                </div>
                                <p class="flex-1 text-sm text-slate-600 dark:text-zinc-400 leading-relaxed pt-0.5">
                                    {{ $row['text'] }}
                                </p>
                                <span class="flex-shrink-0 text-xs text-slate-400 dark:text-zinc-500 pt-1 whitespace-nowrap">
                                    {{ $row['time'] }}
                                </span>
                            </div>
                        @endforeach
                    @endforelse
                </div>
            </div>

        @endif
    </div>
</div>