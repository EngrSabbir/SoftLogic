<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-50 py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-slate-900 mb-2">{{ __('Designations') }}</h1>
            <p class="text-slate-600">{{ __('Manage your designation records here.') }}</p>
        </div>

        <!-- Designations Table Card -->
        <div class="rounded-2xl border border-slate-200 bg-white shadow-lg overflow-hidden">
            @if ($designations->count())
                <div class="overflow-x-auto">
                    <table class="w-full divide-y divide-slate-200">
                        <thead class="bg-gradient-to-r from-slate-50 to-slate-100">
                            <tr>
                                <th class="px-6 py-4 text-left">
                                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">{{ __('Designation Name') }}</span>
                                </th>
                                <th class="px-6 py-4 text-left">
                                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">{{ __('Department') }}</span>
                                </th>
                                <th class="px-6 py-4 text-left">
                                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">{{ __('Description') }}</span>
                                </th>
                                <th class="px-6 py-4 text-center">
                                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">{{ __('Actions') }}</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($designations as $designation)
                                <tr class="hover:bg-slate-50 transition-colors duration-150 group">
                                    <!-- Designation Name -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center text-white font-bold text-sm flex-shrink-0 shadow-sm">
                                                {{ substr($designation->name, 0, 1) }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold text-slate-900 truncate">{{ $designation->name }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Department -->
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-3 py-1 text-xs bg-blue-50 rounded-full border border-blue-200">
                                            <p class="text-sm text-blue-700 truncate">{{ $designation->department->name ?? __('N/A') }}</p>
                                        </span>
                                    </td>

                                    <!-- Description -->
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-slate-600 max-w-xs truncate">{{ $designation->description ?? __('N/A') }}</p>
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('designations.edit', $designation->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-500 text-white hover:bg-blue-600 transition-colors duration-150 shadow-sm" title="{{ __('Edit') }}">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </a>
                                            <button wire:click="delete({{ $designation->id }})" wire:confirm="{{ __('Are you sure you want to delete this designation?') }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-500 text-white hover:bg-red-600 transition-colors duration-150 shadow-sm" title="{{ __('Delete') }}">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <svg class="h-12 w-12 text-slate-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                            </svg>
                                            <p class="text-slate-500 font-medium">{{ __('No designations found.') }}</p>
                                            <a href="{{ route('designations.create') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors duration-150">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                </svg>
                                                {{ __('Add Designation') }}
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Top Action Bar -->
                <div class="border-t border-slate-200 bg-slate-50 px-6 py-4 flex items-center justify-between">
                    <p class="text-sm text-slate-600">{{ __('Showing') }} <span class="font-semibold">{{ $designations->count() }}</span> {{ __('of') }} <span class="font-semibold">{{ $designations->total() }}</span> {{ __('designations') }}</p>
                    <a href="{{ route('designations.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors duration-150 shadow-sm">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        {{ __('Add Designation') }}
                    </a>
                </div>
            @else
                <div class="px-6 py-12 text-center">
                    <div class="flex flex-col items-center">
                        <svg class="h-16 w-16 text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                        <p class="text-slate-600 font-medium text-lg mb-2">{{ __('No designations found') }}</p>
                        <p class="text-slate-500 text-sm mb-6">{{ __('Start by creating your first designation.') }}</p>
                        <a href="{{ route('designations.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors duration-150 shadow-lg">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            {{ __('Create Designation') }}
                        </a>
                    </div>
                </div>
            @endif

            @if ($designations->hasPages())
                <div class="border-t border-slate-200 bg-slate-50 px-6 py-4">
                    {{ $designations->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
