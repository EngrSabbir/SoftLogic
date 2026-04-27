<div class="space-y-8">
    <div>
        <flux:heading size="xl" level="1">{{ __('Leave Management') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ __('Manage leave requests, balance, calendar, and exports.') }}</flux:subheading>
        <flux:separator variant="subtle"/>
    </div>

    @if (session()->has('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-900 shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-[1.5fr_0.9fr]">
        <div class="space-y-4">
            <div class="inline-flex overflow-hidden rounded-full border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800">
                <button wire:click="$set('activeTab','requests')" class="px-4 py-3 text-sm font-semibold {{ $activeTab === 'requests' ? 'bg-slate-900 text-white' : 'text-slate-700 dark:text-slate-300' }}">{{ __('Requests') }}</button>
                <button wire:click="$set('activeTab','calendar')" class="px-4 py-3 text-sm font-semibold {{ $activeTab === 'calendar' ? 'bg-slate-900 text-white' : 'text-slate-700 dark:text-slate-300' }}">{{ __('Calendar') }}</button>
                <button wire:click="$set('activeTab','reports')" class="px-4 py-3 text-sm font-semibold {{ $activeTab === 'reports' ? 'bg-slate-900 text-white' : 'text-slate-700 dark:text-slate-300' }}">{{ __('Reports') }}</button>
            </div>

            @if ($activeTab === 'requests')
                @if (auth()->user()->isEmployee())
                    <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
                        <div class="flex items-center justify-between gap-4 mb-6">
                            <div>
                                <h2 class="text-lg font-semibold text-slate-900 dark:text-white">{{ __('Request Leave') }}</h2>
                                <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Submit a new leave request for approval.') }}</p>
                            </div>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">{{ __('Leave Type') }}</label>
                                <select wire:model.defer="type" class="w-full rounded-lg border border-zinc-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white">
                                    <option value="annual">{{ __('Annual Leave') }}</option>
                                    <option value="sick">{{ __('Sick Leave') }}</option>
                                    <option value="casual">{{ __('Casual Leave') }}</option>
                                    <option value="other">{{ __('Other') }}</option>
                                </select>
                                @error('type') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">{{ __('Start Date') }}</label>
                                <input wire:model.defer="start_date" type="date" class="w-full rounded-lg border border-zinc-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white">
                                @error('start_date') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">{{ __('End Date') }}</label>
                                <input wire:model.defer="end_date" type="date" class="w-full rounded-lg border border-zinc-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white">
                                @error('end_date') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">{{ __('Reason') }}</label>
                                <textarea wire:model.defer="reason" rows="4" class="w-full rounded-lg border border-zinc-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white"></textarea>
                                @error('reason') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="mt-6">
                            <button wire:click.prevent="requestLeave" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">{{ __('Submit Request') }}</button>
                        </div>
                    </div>
                @endif

                <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">{{ __('Leave Requests') }}</h2>
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Review submitted leave requests and update status.') }}</p>
                        </div>
                        <div class="w-full max-w-sm">
                            <input type="text" wire:model.live="search" placeholder="{{ __('Search by employee or email...') }}" class="w-full rounded-lg border border-zinc-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-blue-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white" />
                        </div>
                    </div>

                    @if ($leaveRequests->isEmpty())
                        <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-8 text-center text-slate-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-slate-400">
                            {{ __('No leave requests found.') }}
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full divide-y divide-slate-200 dark:divide-slate-700">
                                <thead class="bg-slate-100 text-left text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-700 dark:text-slate-300">
                                    <tr>
                                        <th class="px-4 py-3">#</th>
                                        <th class="px-4 py-3">{{ __('Employee') }}</th>
                                        <th class="px-4 py-3">{{ __('Type') }}</th>
                                        <th class="px-4 py-3">{{ __('Period') }}</th>
                                        <th class="px-4 py-3">{{ __('Status') }}</th>
                                        <th class="px-4 py-3">{{ __('Comments') }}</th>
                                        <th class="px-4 py-3 text-center">{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                                    @foreach ($leaveRequests as $leave)
                                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700">
                                            <td class="px-4 py-4 text-sm text-slate-600 dark:text-slate-300">{{ $loop->iteration + ($leaveRequests->currentPage() - 1) * $leaveRequests->perPage() }}</td>
                                            <td class="px-4 py-4 text-sm text-slate-900 dark:text-slate-100">
                                                {{ $leave->employee->name ?? __('Unknown') }}
                                                <div class="text-xs text-slate-500 dark:text-slate-400">{{ $leave->employee->email ?? '' }}</div>
                                            </td>
                                            <td class="px-4 py-4 text-sm text-slate-700 dark:text-slate-300">{{ ucfirst($leave->type) }}</td>
                                            <td class="px-4 py-4 text-sm text-slate-700 dark:text-slate-300">{{ $leave->start_date }} &rarr; {{ $leave->end_date }}<br>{{ $leave->requested_days }} {{ __('days') }}</td>
                                            <td class="px-4 py-4">
                                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $leave->status === 'approved' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-200' : ($leave->status === 'rejected' ? 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-200' : 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-200') }}">
                                                    {{ ucfirst($leave->status) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-4 text-sm text-slate-700 dark:text-slate-300">
                                                <div><strong>{{ __('Reason') }}:</strong> {{ $leave->reason }}</div>
                                                @if($leave->admin_comment)
                                                    <div class="mt-2 text-xs text-slate-500 dark:text-slate-400"><strong>{{ __('Admin note') }}:</strong> {{ $leave->admin_comment }}</div>
                                                @endif
                                            </td>
                                            <td class="px-4 py-4 text-sm text-slate-700 dark:text-slate-300 text-center">
                                                @if ($leave->status === 'pending' && $this->canManageLeaveRequests())
                                                    <div class="space-y-2">
                                                        <input wire:model.defer="actionComments.{{ $leave->id }}" type="text" placeholder="{{ __('Add comment...') }}" class="w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm outline-none focus:border-blue-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white" />
                                                        <button wire:click="approve({{ $leave->id }})" class="inline-flex w-full justify-center rounded-lg bg-emerald-600 px-3 py-2 text-white text-xs font-semibold hover:bg-emerald-700">{{ __('Approve') }}</button>
                                                        <button wire:click="reject({{ $leave->id }})" class="inline-flex w-full justify-center rounded-lg bg-rose-600 px-3 py-2 text-white text-xs font-semibold hover:bg-rose-700">{{ __('Reject') }}</button>
                                                    </div>
                                                @else
                                                    <span class="text-xs text-slate-500 dark:text-slate-400">{{ __('No actions') }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $leaveRequests->links() }}
                        </div>
                    @endif
                </div>
            @endif

            @if ($activeTab === 'calendar')
                <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">{{ __('Leave Calendar') }}</h2>
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Approved leaves for the current month.') }}</p>
                        </div>
                        <div class="text-sm text-slate-500 dark:text-slate-400">{{ now()->format('F Y') }}</div>
                    </div>

                    @if ($calendarEvents->isEmpty())
                        <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-8 text-center text-slate-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-slate-400">
                            {{ __('No approved leaves this month.') }}
                        </div>
                    @else
                        <div class="grid gap-4 md:grid-cols-2">
                            @foreach ($calendarEvents as $event)
                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-900">
                                    <div class="text-sm font-semibold text-slate-900 dark:text-white">{{ $event->employee->name ?? __('Unknown') }}</div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400">{{ ucfirst($event->type) }} • {{ $event->start_date }} &rarr; {{ $event->end_date }}</div>
                                    <p class="mt-2 text-sm text-slate-700 dark:text-slate-300">{{ $event->reason }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            @if ($activeTab === 'reports')
                <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">{{ __('Reports & Export') }}</h2>
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Download leave reports as CSV or PDF.') }}</p>
                        </div>
                        <div class="flex flex-col gap-2 sm:flex-row">
                            <button wire:click="exportCsv" class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">{{ __('Export CSV') }}</button>
                            <button wire:click="exportPdf" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">{{ __('Export PDF') }}</button>
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-900">
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Total leave requests') }}</p>
                            <p class="mt-2 text-3xl font-bold text-slate-900 dark:text-white">{{ $leaveRequests->total() }}</p>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-900">
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Pending requests') }}</p>
                            <p class="mt-2 text-3xl font-bold text-slate-900 dark:text-white">{{ $leaveRequests->where('status', 'pending')->count() }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <aside class="space-y-4">
            <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
                <h3 class="text-base font-semibold text-slate-900 dark:text-white">{{ __('Leave Balance') }}</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Current year balance by leave type.') }}</p>
                <div class="mt-4 space-y-3">
                    @forelse($leaveBalances as $balance)
                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 dark:border-slate-700 dark:bg-slate-900">
                            <div class="text-sm text-slate-500 dark:text-slate-400">{{ ucfirst($balance->policy->leave_type ?? __('Unknown')) }}</div>
                            <div class="mt-1 flex items-baseline justify-between gap-4">
                                <span class="text-xl font-semibold text-slate-900 dark:text-white">{{ $balance->remaining_days }}</span>
                                <span class="text-xs text-slate-500 dark:text-slate-400">{{ __('of') }} {{ $balance->total_days }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-xl border border-zinc-200 bg-slate-50 p-4 text-sm text-slate-500 dark:border-zinc-700 dark:bg-slate-900 dark:text-slate-400">
                            {{ __('No leave balance records available yet.') }}
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
                <h3 class="text-base font-semibold text-slate-900 dark:text-white">{{ __('Leave Audit') }}</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Approval history is kept for every status change.') }}</p>
                <div class="mt-4 text-sm text-slate-600 dark:text-slate-300">
                    {{ __('Every approved or rejected request is stored with comments and approver info.') }}
                </div>
            </div>
        </aside>
    </div>
</div>
