<div class="min-h-screen bg-gradient-to-b from-slate-50 to-slate-100/50 py-6 sm:py-8 lg:py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
         
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="h-12 w-12 sm:h-14 sm:w-14 rounded-lg bg-gradient-to-br from-blue-600 to-blue-700 flex items-center justify-center shadow-md">
                        <svg class="h-7 w-7 sm:h-8 sm:w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM6 20a6 6 0 1112 0v-2a6 6 0 00-12 0v2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ __('User Management') }}</h1>
                        <p class="text-sm text-slate-600 mt-1">{{ __('Manage system users and permissions') }}</p>
                    </div>
                </div>
                <div>
                    <a href="{{ route('users.create')}}"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-semibold transition duration-300 shadow-lg p-5">
                        ADD USERS
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-6 flex flex-col gap-6">
            <div class="bg-white rounded-lg p-4 sm:p-5 shadow-sm border border-slate-200">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input
                        type="text"
                        wire:model.live="search"
                        placeholder="{{ __('Search by name or email...') }}"
                        class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-slate-300 bg-white text-slate-900 placeholder-slate-500 text-sm transition-all duration-200 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/10 hover:border-slate-400" />
                </div>
            </div>


            @if($users->count())
            <div class="overflow-x-auto rounded-lg border border-slate-200 shadow-sm bg-white">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-slate-100 border-b border-slate-200">
                            <th class="px-4 sm:px-6 py-4 text-left text-xs font-bold text-slate-700 uppercase tracking-wider">{{ __('SN') }}</th>
                            <th class="px-4 sm:px-6 py-4 text-left text-xs font-bold text-slate-700 uppercase tracking-wider">{{ __('Name') }}</th>
                            <th class="hidden md:table-cell px-4 sm:px-6 py-4 text-left text-xs font-bold text-slate-700 uppercase tracking-wider">{{ __('Email') }}</th>
                            <th class="px-4 sm:px-6 py-4 text-left text-xs font-bold text-slate-700 uppercase tracking-wider">{{ __('Role') }}</th>
                            <th class="px-4 sm:px-6 py-4 text-left text-xs font-bold text-slate-700 uppercase tracking-wider">{{ __('Status') }}</th>
                            <th class="hidden sm:table-cell px-4 sm:px-6 py-4 text-left text-xs font-bold text-slate-700 uppercase tracking-wider">{{ __('Created') }}</th>
                            <th class="px-4 sm:px-6 py-4 text-center text-xs font-bold text-slate-700 uppercase tracking-wider">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($users as $key => $user)
                        <tr class="hover:bg-slate-50 transition-colors duration-150 border-b border-slate-100">
                            <td class="px-4 sm:px-6 py-4 text-sm font-semibold text-slate-800">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-blue-700 font-bold text-xs">
                                    {{ $key + 1 }}
                                </span>
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-sm text-slate-800">
                                <div class="flex items-center gap-2 sm:gap-3">
                                    <div class="h-9 w-9 sm:h-10 sm:w-10 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center font-semibold uppercase text-xs sm:text-sm">
                                        {{ $user->initials() }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900 text-sm">{{ $user->name }}</div>
                                        <div class="text-xs text-slate-500 md:hidden">{{ substr($user->email, 0, 20) }}...</div>
                                    </div>
                                </div>
                            </td>
                            <td class="hidden md:table-cell px-4 sm:px-6 py-4 text-sm text-slate-600">
                                {{ $user->email }}
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-sm">
                                <span class="inline-flex items-center rounded-full px-2.5 sm:px-3 py-1 text-xs font-semibold {{ $user->role === 'super_admin' ? 'bg-red-100 text-red-800' : ($user->role === 'admin' ? 'bg-orange-100 text-orange-800' : ($user->role === 'manager' ? 'bg-blue-100 text-blue-800' : 'bg-slate-100 text-slate-700')) }}">
                                    {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                </span>
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-sm">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-full px-2.5 sm:px-3 py-1 text-xs font-semibold transition-colors {{ $user->is_active ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-red-100 text-red-800 hover:bg-red-200' }}"
                                    onclick="Livewire.dispatch('toggleUserStatus', { id: {{ $user->id }} })">
                                    <span class="h-2 w-2 rounded-full {{ $user->is_active ? 'bg-green-600' : 'bg-red-600' }}"></span>
                                    <span>{{ $user->is_active ? __('Active') : __('Inactive') }}</span>
                                </button>
                            </td>
                            <td class="hidden sm:table-cell px-4 sm:px-6 py-4 text-sm text-slate-600">
                                {{ $user->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-sm">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('users.edit', $user->id) }}" class="inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-2 bg-blue-100 text-blue-700 font-semibold text-xs rounded-lg hover:bg-blue-200 transition-colors">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                        {{ __('Edit') }}
                                    </a>
                                    <button
                                        type="button"
                                        onclick="if (confirm('{{ __('Delete this user? This cannot be undone.') }}')) { Livewire.dispatch('deleteUser', { id: {{ $user->id }} }) }"
                                        class="inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-2 bg-red-100 text-red-700 font-semibold text-xs rounded-lg hover:bg-red-200 transition-colors">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                        {{ __('Delete') }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                <div class="flex flex-col items-center gap-2">
                                    <svg class="h-12 w-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM6 20a6 6 0 1112 0v-2a6 6 0 00-12 0v2z"></path>
                                    </svg>
                                    <span>{{ __('No users found.') }}</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $users->links() }}
            </div>
            @else
            <div class="text-center py-12 px-6 border border-dashed border-slate-200 rounded-xl bg-gradient-to-br from-slate-50 to-white">
                <p class="text-slate-500 font-medium">{{ __('No users found.') }}</p>
            </div>
            @endif
        </div>
    </div>