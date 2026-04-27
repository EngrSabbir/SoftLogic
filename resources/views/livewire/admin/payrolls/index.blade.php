<div>
    <flux:heading size="xl" level="1">
        {{ __('Payrolls') }}
    </flux:heading>
    <flux:subheading size="lg" class="mb-6">
        {{ $is_employee ? __('View your salary history.') : __('Manage company payrolls.') }}
    </flux:subheading>
    <flux:separator variant="subtle"/>

    @if($is_employee)
        <div class="mt-8">
            @if($salaries->isEmpty())
                <div class="rounded-lg border border-zinc-200 bg-white p-8 text-center text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800">
                    {{ __('No payroll records found.') }}
                </div>
            @else
                <div class="overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-700">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-zinc-50 dark:bg-zinc-800">
                            <tr>
                                <th class="px-6 py-4 font-medium text-zinc-900 dark:text-white">{{ __('Month/Year') }}</th>
                                <th class="px-6 py-4 font-medium text-zinc-900 dark:text-white">{{ __('Gross Salary') }}</th>
                                <th class="px-6 py-4 font-medium text-zinc-900 dark:text-white">{{ __('Date Processed') }}</th>
                                <th class="px-6 py-4 text-right font-medium text-zinc-900 dark:text-white">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 bg-white dark:divide-zinc-700 dark:bg-zinc-900">
                            @foreach($salaries as $salary)
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800">
                                    <td class="px-6 py-4 text-zinc-900 dark:text-white">
                                        {{ $salary->payroll->month_string ?? ($salary->payroll->month . '/' . $salary->payroll->year) }}
                                    </td>
                                    <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400 font-semibold">
                                        {{ number_format($salary->gross_salary, 2) }}
                                    </td>
                                    <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400">
                                        {{ $salary->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="#" class="font-medium text-blue-600 hover:underline dark:text-blue-400">
                                            {{ __('Download Slip') }}
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $salaries->links() }}
                </div>
            @endif
        </div>
    @else
        <!-- Admin View -->
        <div class="mt-8">
            <div class="mb-6 rounded-lg border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-800">
                <h2 class="mb-4 text-lg font-semibold text-zinc-900 dark:text-white">{{ __('Generate New Payroll') }}</h2>
                <form wire:submit="payrollGenerate" class="flex gap-3">
                    <div class="flex-1">
                        <label class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ __('Select Month & Year') }}</label>
                        <input
                            type="month"
                            wire:model="monthYear"
                            class="w-full rounded-lg border border-zinc-300 bg-white px-4 py-2 text-zinc-900 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white focus:ring-2 focus:ring-blue-500"
                            required
                        >
                    </div>
                    <div class="flex items-end">
                        <button
                            type="submit"
                            class="rounded-lg bg-blue-600 px-6 py-2 font-semibold text-white hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800"
                        >
                            {{ __('Generate') }}
                        </button>
                    </div>
                </form>
                @error('monthYear')
                    <span class="mt-2 text-sm text-red-500">{{ $message }}</span>
                @enderror
                @if(session('success'))
                    <div class="mt-4 rounded-lg bg-green-50 p-4 text-green-700 dark:bg-green-900/30 dark:text-green-300">
                        {{ session('success') }}
                    </div>
                @endif
            </div>

            <!-- Payrolls List -->
            <div>
                <h2 class="mb-4 text-lg font-semibold text-zinc-900 dark:text-white">{{ __('Existing Payrolls') }}</h2>
                @if($payrolls->isEmpty())
                    <div class="rounded-lg border border-zinc-200 bg-white p-8 text-center text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800">
                        {{ __('No payrolls found. Generate one to get started.') }}
                    </div>
                @else
                    <div class="overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-700">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-zinc-50 dark:bg-zinc-800">
                                <tr>
                                    <th class="px-6 py-4 font-medium text-zinc-900 dark:text-white">{{ __('Period') }}</th>
                                    <th class="px-6 py-4 font-medium text-zinc-900 dark:text-white">{{ __('Generated On') }}</th>
                                    <th class="px-6 py-4 font-medium text-zinc-900 dark:text-white">{{ __('Total Salaries') }}</th>
                                    <th class="px-6 py-4 text-right font-medium text-zinc-900 dark:text-white">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 bg-white dark:divide-zinc-700 dark:bg-zinc-900">
                                @foreach($payrolls as $payroll)
                                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800">
                                        <td class="px-6 py-4 text-zinc-900 dark:text-white font-medium">
                                            {{ $payroll->month_string ?? ($payroll->month . '/' . $payroll->year) }}
                                        </td>
                                        <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400">
                                            {{ $payroll->created_at->format('M d, Y h:i A') }}
                                        </td>
                                        <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400">
                                            {{ $payroll->salaries()->count() }} employees
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end gap-3">
                                                <a href="{{ route('payrolls.show', $payroll->id) }}" class="font-medium text-blue-600 hover:underline dark:text-blue-400">
                                                    {{ __('View Details') }}
                                                </a>
                                                <button
                                                    wire:click="updatePayrolls({{ $payroll->id }})"
                                                    wire:loading.attr="disabled"
                                                    class="font-medium text-amber-600 hover:underline dark:text-amber-400 disabled:opacity-50"
                                                >
                                                    {{ __('Regenerate') }}
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $payrolls->links() }}
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>

