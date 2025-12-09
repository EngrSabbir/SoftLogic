
<div class="space-y-8">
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
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-800 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="font-semibold">{{ __('No company selected') }}</p>
                    <p class="text-sm opacity-80">{{ __('Choose or create a company to see stats and manage resources.') }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('companies.index') }}" wire:navigate class="rounded-lg bg-amber-600 px-3 py-2 text-sm font-semibold text-white hover:bg-amber-700">{{ __('Select Company') }}</a>
                    <a href="{{ route('companies.create') }}" wire:navigate class="rounded-lg border border-amber-500 px-3 py-2 text-sm font-semibold text-amber-700 hover:bg-amber-100">{{ __('Create New') }}</a>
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
</div>
