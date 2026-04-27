
<div class="space-y-8">
    @if(isset($stats['is_employee_view']) && $stats['is_employee_view'])
        {{-- Employee Dashboard --}}
        <div>
            <flux:heading size="xl" level="1">
                {{ __('Welcome back,') }} {{ $stats['employee']?->name ?? auth()->user()->name }}
            </flux:heading>
            <flux:subheading size="lg" class="mb-6">
                {{ __('Here is your daily overview.') }}
            </flux:subheading>
            <flux:separator variant="subtle"/>
        </div>

        @if(!$stats['employee'])
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-800 shadow-sm">
                <p class="font-semibold">{{ __('Profile Not Linked') }}</p>
                <p class="text-sm">{{ __('Your user account is not linked to an employee profile. Please contact HR.') }}</p>
            </div>
        @else
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <!-- Check In / Out Card -->
                <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
                    <h3 class="text-lg font-semibold text-zinc-900 dark:text-white mb-4">{{ __('Attendance') }}</h3>
                    
                    @if($stats['today_attendance'] && $stats['today_attendance']->check_in_at && $stats['today_attendance']->check_out_at)
                        <div class="text-center py-4">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100 text-green-600 mb-3">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <p class="text-zinc-600 dark:text-zinc-400">{{ __('You have completed your work day.') }}</p>
                            <p class="text-sm font-medium mt-2">{{ __('In:') }} {{ \Carbon\Carbon::parse($stats['today_attendance']->check_in_at)->format('h:i A') }} | {{ __('Out:') }} {{ \Carbon\Carbon::parse($stats['today_attendance']->check_out_at)->format('h:i A') }}</p>
                        </div>
                    @elseif($stats['today_attendance'] && $stats['today_attendance']->check_in_at)
                        <div class="text-center py-4">
                            <p class="text-zinc-600 dark:text-zinc-400 mb-4">{{ __('You are currently checked in.') }}</p>
                            <p class="text-2xl font-bold text-zinc-900 dark:text-white mb-1">{{ \Carbon\Carbon::parse($stats['today_attendance']->check_in_at)->format('h:i A') }}</p>
                            <p class="text-xs text-zinc-500 mb-6">{{ __('Checked in time') }}</p>
                            
                            <form action="{{ route('attendance.checkout') }}" method="POST">
                                @csrf
                                <input type="hidden" name="employee_id" value="{{ $stats['employee']->id }}">
                                <button type="submit" class="w-full rounded-lg bg-rose-600 px-4 py-2 text-white font-semibold hover:bg-rose-700 transition">
                                    {{ __('Check Out') }}
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <p class="text-zinc-600 dark:text-zinc-400 mb-6">{{ __('You have not checked in yet today.') }}</p>
                            
                            <form action="{{ route('attendance.checkin') }}" method="POST">
                                @csrf
                                <input type="hidden" name="employee_id" value="{{ $stats['employee']->id }}">
                                <button type="submit" class="w-full rounded-lg bg-emerald-600 px-4 py-2 text-white font-semibold hover:bg-emerald-700 transition">
                                    {{ __('Check In') }}
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

                <!-- Stats Card -->
                <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
                    <h3 class="text-lg font-semibold text-zinc-900 dark:text-white mb-4">{{ __('Overview') }}</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-zinc-600 dark:text-zinc-400">{{ __('Present Days (Month)') }}</span>
                            <span class="font-bold text-zinc-900 dark:text-white">{{ $stats['present_days'] }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-zinc-600 dark:text-zinc-400">{{ __('Designation') }}</span>
                            <span class="font-bold text-zinc-900 dark:text-white">{{ $stats['employee']->designation->name ?? '-' }}</span>
                        </div>
                         <div class="flex justify-between items-center">
                            <span class="text-zinc-600 dark:text-zinc-400">{{ __('Department') }}</span>
                            <span class="font-bold text-zinc-900 dark:text-white">{{ $stats['employee']->designation->department->name ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Payroll Card -->
                <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
                     <h3 class="text-lg font-semibold text-zinc-900 dark:text-white mb-4">{{ __('Latest Payroll') }}</h3>
                     @if($stats['last_salary'])
                        <div class="space-y-2">
                            <p class="text-sm text-zinc-600 dark:text-zinc-400">{{ __('Processed Date') }}</p>
                            <p class="font-medium text-zinc-900 dark:text-white">{{ $stats['last_salary']->created_at->format('M d, Y') }}</p>
                            
                            <div class="mt-4 pt-4 border-t border-zinc-100 dark:border-zinc-700">
                                <a href="{{ route('payrolls.index') }}" wire:navigate class="text-blue-600 hover:underline text-sm font-medium">
                                    {{ __('View All Payslips') }} &rarr;
                                </a>
                            </div>
                        </div>
                     @else
                        <p class="text-zinc-500 italic">{{ __('No payroll records found.') }}</p>
                     @endif
                </div>
            </div>
        @endif

    @else
    <!-- Header -->
    <div>
        <flux:heading size="xl" level="1">
            {{ __('Dashboard') }}
        </flux:heading>
        <flux:subheading size="lg" class="mb-6">
            {{ __('People, leave, attendance, payroll at a glance.') }}
        </flux:subheading>
        <flux:separator variant="subtle"/>
    </div>

    @if (! $stats['company'])
        <div class="rounded-xl border border-blue-200 bg-blue-50 p-4 text-blue-800 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="font-semibold">{{ __('No company selected') }}</p>
                    <p class="text-sm opacity-80">{{ __('Choose or create a company to see stats and manage resources.') }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('companies.index') }}" 
                     class=" bg-green-500 inline-flex items-center justify-center gap-2 px-6 py-3 text-white font-semibold rounded-lg shadow-md transition-all duration-200 transform hover:scale-105 hover:shadow-lg"
                    wire:navigate >{{ __('Select Company') }}</a>

                    <a href="{{ route('companies.create') }}" 
                    style="background-color: #428bca; border-color: #428bca;" class="inline-flex items-center justify-center gap-2 px-6 py-3 text-white font-semibold rounded-lg shadow-md transition-all duration-200 transform hover:scale-105 hover:shadow-lg"
                    wire:navigate >{{ __('Create New') }}</a>
                </div>
            </div>
        </div>
    @else
        @php
            $happiness = 80;
            $newEmployees = max(0, (int) floor($stats['employees'] * 0.1));
            $leaveCount = $stats['leaves']['pending'] + $stats['leaves']['approved'] + $stats['leaves']['rejected'];
        @endphp

        <!-- Top stat tiles -->
        <div class="grid gap-4 xl:grid-cols-5 md:grid-cols-3 sm:grid-cols-2">
            @foreach ([
                ['label' => __('Total employees'), 'value' => $stats['employees'], 'delta' => '+15%', 'color' => 'text-emerald-500'],
                ['label' => __('Number of leave'), 'value' => $leaveCount, 'delta' => '-10%', 'color' => 'text-rose-500'],
                ['label' => __('New employees'), 'value' => $newEmployees, 'delta' => '+12%', 'color' => 'text-emerald-500'],
                ['label' => __('Happiness rate'), 'value' => $happiness . "%", 'delta' => '-12%', 'color' => 'text-rose-500'],
                ['label' => __('Requests'), 'value' => $stats['leaves']['pending'] + $stats['leaves']['approved'], 'delta' => '+5%', 'color' => 'text-emerald-500'],
            ] as $card)
                <div class="rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-zinc-700 dark:bg-zinc-800">
                    <p class="text-xs uppercase tracking-wide text-zinc-500 dark:text-zinc-400">{{ $card['label'] }}</p>
                    <div class="mt-2 flex items-end justify-between">
                        <p class="text-3xl font-semibold text-zinc-900 dark:text-white">{{ $card['value'] }}</p>
                        <span class="text-sm font-semibold {{ $card['color'] }}">{{ $card['delta'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
    @endif
</div>
