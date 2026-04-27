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
            <a href="{{ route('companies.create') }}" style="background-color: #428bca;" class="inline-flex items-center justify-center gap-2 px-6 py-3 text-white font-semibold rounded-lg shadow-lg transition-all duration-200 transform hover:shadow-xl hover:-translate-y-0.5" onmouseover="this.style.backgroundColor='#3878b4';" onmouseout="this.style.backgroundColor='#428bca';">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                {{ __('Add Company') }}
            </a>
        </div>

        @if($companies->count())
            <div class="rounded-2xl border border-slate-200 bg-white shadow-lg overflow-hidden">
                <table class="w-full divide-y divide-slate-200">
                    <thead class="bg-gradient-to-r from-slate-50 to-slate-100">
                        <tr>
                            <th class="px-6 py-4 text-left">
                                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">{{ __('SN') }}</span></th>
                            <th class="px-6 py-4 text-left">
                                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">{{ __('Company Name') }}</span></th>
                            <th class="px-6 py-4 text-left">
                                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">{{ __('Status') }}</span></th>
                            <th class="px-6 py-4 text-left">
                                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">{{ __('Number of Employees') }}</span></th>
                            <th class="px-6 py-4 text-center">
                                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">{{ __('Actions') }}</span></th>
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
                                    <div class="flex items-center justify-center gap-2">
                                           <a href="{{ route('companies.edit', $company->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-500 text-white hover:bg-blue-600 transition-colors duration-150 shadow-sm" title="{{ __('Edit') }}">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </a>  
                                        <button wire:click="delete({{ $company->id }})" wire:confirm="{{ __('Are you sure you want to delete this company?') }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-500 text-white hover:bg-red-600 transition-colors duration-150 shadow-sm" title="{{ __('Delete') }}">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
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
