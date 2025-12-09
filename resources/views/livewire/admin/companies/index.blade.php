<div>
    <flux:heading size="xl" level="1">
        {{ __('Companies') }}
    </flux:heading>
    <flux:subheading size="lg" class="mb-6">
        {{ __('Manage your company records here.') }}
    </flux:subheading>
    <flux:separator variant="subtle"/>

    <div class="mt-6 flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 text-sm text-slate-600">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                <span>{{ __('Active Companies') }}</span>
            </div>
            <flux:button size="sm" icon="plus" href="{{ route('companies.create') }}">
                {{ __('Create Company') }}
            </flux:button>
        </div>

        @if($companies->count())
            <div class="overflow-hidden rounded-xl border border-slate-200 shadow-sm">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gradient-to-r from-indigo-500 via-sky-500 to-cyan-500 text-white">
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('SN') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('Company Name') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('Status') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('Number of Employees') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($companies as $key => $company)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 text-sm font-semibold text-slate-800">
                                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-indigo-50 text-indigo-600">
                                        {{ $key + 1 }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-800">
                                    <div class="flex items-center gap-3">
                                        <div class="h-9 w-9 rounded-lg bg-gradient-to-br from-indigo-500/15 via-sky-500/15 to-cyan-500/15 text-indigo-600 flex items-center justify-center font-semibold uppercase">
                                            {{ \Illuminate\Support\Str::substr($company->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-slate-900">{{ $company->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <button
                                        type="button"
                                        class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-xs font-semibold border transition-colors {{ $company->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-100 hover:bg-emerald-100' : 'bg-amber-50 text-amber-700 border-amber-100 hover:bg-amber-100' }}"
                                        onclick="Livewire.dispatch('toggleCompanyStatus', { id: {{ $company->id }} })"
                                    >
                                        <span class="h-2 w-2 rounded-full {{ $company->is_active ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                        <span>{{ $company->is_active ? __('Active') : __('Inactive') }}</span>
                                        <span class="text-[10px] text-slate-500 font-normal">{{ __('Tap to toggle') }}</span>
                                    </button>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-800">
                                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-emerald-700 text-xs font-semibold border border-emerald-100">
                                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                        {{ $company->employees_count ?? 0 }} {{ __('employees') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex items-center gap-2">
                                        <flux:button variant="subtle" size="sm" icon="pencil" href="{{ route('companies.edit', $company->id) }}">
                                            {{ __('Edit') }}
                                        </flux:button>
                                        <flux:button
                                            variant="ghost"
                                            color="danger"
                                            size="sm"
                                            icon="trash"
                                            onclick="if (confirm('{{ __('Delete this company? This cannot be undone.') }}')) { Livewire.dispatch('deleteCompany', { id: {{ $company->id }} }) }"
                                        >
                                            {{ __('Delete') }}
                                        </flux:button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-slate-500">
                                    {{ __('No companies found.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $companies->links() }}
            </div>
        @else
            <div class="text-center py-12 px-6 border border-dashed border-slate-200 rounded-xl bg-gradient-to-br from-slate-50 to-white">
                <p class="text-slate-500 font-medium">{{ __('No companies found.') }}</p>
            </div>
        @endif
    </div>
</div>
