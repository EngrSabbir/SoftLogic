<div class="p-6">
    <div class="mb-6">
        <a href="{{ route('payrolls.index') }}" class="text-blue-600 hover:underline">← Back to Payrolls</a>
    </div>

    <flux:heading size="xl" level="1">
        {{ __('Payroll Details') }}
    </flux:heading>
    <flux:subheading size="lg" class="mb-6">
        {{ __('Period: ') }} {{ $payroll->month_string ?? $payroll->month . '/' . $payroll->year }}
    </flux:subheading>
    <flux:separator variant="subtle" class="mb-6"/>

    <!-- Payroll Summary -->
    <div class="mb-8 grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800">
            <p class="text-sm text-zinc-600 dark:text-zinc-400">{{ __('Month/Year') }}</p>
            <p class="text-2xl font-semibold text-zinc-900 dark:text-white">
                {{ $payroll->month_string ?? $payroll->month . '/' . $payroll->year }}
            </p>
        </div>
        <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800">
            <p class="text-sm text-zinc-600 dark:text-zinc-400">{{ __('Total Employees') }}</p>
            <p class="text-2xl font-semibold text-zinc-900 dark:text-white">{{ $salaries->count() }}</p>
        </div>
        <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800">
            <p class="text-sm text-zinc-600 dark:text-zinc-400">{{ __('Total Payroll') }}</p>
            <p class="text-2xl font-semibold text-zinc-900 dark:text-white">
                {{ number_format($salaries->sum('gross_salary'), 2) }}
            </p>
        </div>
    </div>

    <!-- Salary Details Table -->
    <div class="overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-700">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-50 dark:bg-zinc-800">
                <tr>
                    <th class="px-6 py-4 font-medium text-zinc-900 dark:text-white">{{ __('Employee') }}</th>
                    <th class="px-6 py-4 font-medium text-zinc-900 dark:text-white">{{ __('Email') }}</th>
                    <th class="px-6 py-4 font-medium text-zinc-900 dark:text-white">{{ __('Gross Salary') }}</th>
                    <th class="px-6 py-4 text-right font-medium text-zinc-900 dark:text-white">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 bg-white dark:divide-zinc-700 dark:bg-zinc-900">
                @forelse($salaries as $salary)
                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800">
                        <td class="px-6 py-4 text-zinc-900 dark:text-white">
                            {{ $salary->employee->name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400">
                            {{ $salary->employee->email ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 text-zinc-900 dark:text-white font-semibold">
                            {{ number_format($salary->gross_salary, 2) }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button wire:click="generatePayslip({{ $salary->id }})" class="font-medium text-blue-600 hover:underline dark:text-blue-400">
                                {{ __('Download Slip') }}
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-zinc-500 dark:text-zinc-400">
                            {{ __('No salary records found for this payroll.') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

