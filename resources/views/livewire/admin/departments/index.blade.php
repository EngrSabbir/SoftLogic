<div>
        <flux:heading size="xl" level="1">
            {{ __('Departments') }}
        </flux:heading>
        <flux:subheading size="lg" class="mb-6">
            {{ __('Manage your department records here.') }}
        </flux:subheading>
        <flux:separator variant="subtle"/>
<div class="mt-6">
    <div class="mb-6 flex justify-between items-center">
        <h3 class="text-lg font-semibold">{{ __('Department List') }}</h3>
        
          <a href="{{ route('departments.create') }}" style="background-color: #428bca;" class="inline-flex items-center justify-center gap-2 px-6 py-3 text-white font-semibold rounded-lg shadow-lg transition-all duration-200 transform hover:shadow-xl hover:-translate-y-0.5" onmouseover="this.style.backgroundColor='#3878b4';" onmouseout="this.style.backgroundColor='#428bca';">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                {{ __('Add Department') }}
            </a>
    </div>

    @if ($departments->count())
    <div class="rounded-2xl border border-slate-200 bg-white shadow-lg overflow-hidden">
        <table class="w-full divide-y divide-slate-200">
            <thead class="bg-gradient-to-r from-slate-50 to-slate-100">
                <tr>
                    <th class="px-6 py-4 text-left">{{ __('Name') }}</th>
                    <th class="px-6 py-4 text-left">{{ __('Description') }}</th>
                    <th class="px-6 py-4 text-center">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-300">
                @foreach ($departments as $department)
                    <tr class="hover:bg-slate-50 transition-colors duration-150 group">
                        {{-- <td class="border border-gray-300 px-4 py-2">{{ $department->name }}</td> --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 truncate">{{ $department->name }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 truncate">{{ $department->description ?? 'N/A'  }}</p>
                                </div>
                            </div>
                        </td>
                        {{-- <td class="border border-gray-300 px-4 py-2">{{ $department->description ?? '-' }}</td> --}}

                        <td class="px-4 py-2 text-center">
                                <a href="{{ route('departments.edit', $department->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-500 text-white hover:bg-blue-600 transition-colors duration-150 shadow-sm" title="{{ __('Edit') }}">   
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </a>
                            <button wire:click="delete({{ $department->id }})" wire:confirm="{{ __('Are you sure you want to delete this department?') }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-500 text-white hover:bg-red-600 transition-colors duration-150 shadow-sm" title="{{ __('Delete') }}">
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
    @else
        <div class="text-center py-8 text-gray-500">
            {{ __('No departments found.') }}
        </div>
    @endif
</div>
