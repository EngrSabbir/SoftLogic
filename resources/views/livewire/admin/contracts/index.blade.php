<div>
    <flux:heading size="xl" level="1">
        {{ __('Contracts') }}
    </flux:heading>
    <flux:subheading size="lg" class="mb-6">
        {{ __('Manage employee contracts.') }}
    </flux:subheading>
    <flux:separator variant="subtle"/>

    <div class="mt-8 flex justify-between items-center mb-4 mt-4">
        <div class="w-full max-w-sm">
            <input 
                type="text" 
                wire:model.live="search" 
                placeholder="{{ __('Search by employee...') }}" 
                class="w-full px-4 py-2 rounded-lg border border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800"
            >
        </div>
         <a href="{{ route('contracts.create') }}" style="background-color: #428bca;" class="inline-flex items-center justify-center gap-2 px-6 py-3 text-white font-semibold rounded-lg shadow-lg transition-all duration-200 transform hover:shadow-xl hover:-translate-y-0.5" onmouseover="this.style.backgroundColor='#3878b4';" onmouseout="this.style.backgroundColor='#428bca';">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                {{ __('Create Contract') }}
            </a>
    </div>

    <div class="mt-8">
        @if($contacts->isEmpty())
            <div class="rounded-lg border border-zinc-200 bg-white p-8 text-center text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800">
                {{ __('No contracts found.') }}
            </div>
        @else
            <div class="overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-700" >
                <table class="w-full text-left text-sm">
                    <thead class="bg-gradient-to-r from-slate-50 to-slate-100 dark:from-slate-700 dark:to-slate-600 transition-colors duration-300">
                        <tr>
                            <th class="px-6 py-4 font-medium text-zinc-900 dark:text-white">{{ __('Employee') }}</th>
                            <th class="px-6 py-4 font-medium text-zinc-900 dark:text-white">{{ __('Designation') }}</th>
                            <th class="px-6 py-4 font-medium text-zinc-900 dark:text-white">{{ __('Duration') }}</th>
                            <th class="px-6 py-4 font-medium text-zinc-900 dark:text-white">{{ __('Rate') }}</th>
                            <th class="px-6 py-4 text-right font-medium text-zinc-900 dark:text-white">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 bg-white dark:divide-zinc-700 dark:bg-zinc-900">
                        @foreach($contacts as $contract)
                            <tr>
                                <td class="px-6 py-4 text-zinc-900 dark:text-white">
                                    {{ $contract->employee->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400">
                                    {{ $contract->designation->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400">
                                    {{ $contract->start_date }} - {{ $contract->end_date ?? 'Ongoing' }}
                                    <br>
                                    <span class="text-xs text-zinc-500">{{ $contract->duration }}</span>
                                </td>
                                <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400">
                                    {{ number_format($contract->rate, 2) }} 
                                    <span class="text-xs uppercase">({{ $contract->rate_type }})</span>
                                </td>
                                <td class="px-6 py-4 text-right">

                                <a href="{{ route('contracts.edit', $contract->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-500 dark:bg-blue-600 text-white hover:bg-blue-600 dark:hover:bg-blue-700 transition-colors duration-150 shadow-sm" title="{{ __('Edit') }}">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    </a>
                                    <button wire:click="delete({{ $contract->id }})" wire:confirm="{{ __('Are you sure you want to delete this contract?') }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-500 dark:bg-red-600 text-white hover:bg-red-600 dark:hover:bg-red-700 transition-colors duration-150 shadow-sm" title="{{ __('Delete') }}">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $contacts->links() }}
            </div>
        @endif
    </div>
</div>
