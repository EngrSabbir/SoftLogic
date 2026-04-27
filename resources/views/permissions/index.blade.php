<x-layouts.app>
    <flux:heading size="xl" level="1">
        {{ __('Manage Permissions') }}
    </flux:heading>
    <flux:subheading size="lg" class="mb-6">
        {{ __('Manage your permission records here.') }}
    </flux:subheading>
    <flux:separator variant="subtle" />
    <div class="flex justify-between items-center mb-6">
        <span></span>
        <a href="{{ route('permissions.create') }}" style="background-color: #428bca;" class="inline-flex items-center justify-center gap-2 px-6 py-3 text-white font-semibold rounded-lg shadow-lg transition-all duration-200 transform hover:shadow-xl hover:-translate-y-0.5" onmouseover="this.style.backgroundColor='#3878b4';" onmouseout="this.style.backgroundColor='#428bca';">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            {{ __('Add Permission') }}
        </a>
    </div>
    <div class="container mx-auto px-4 py-8">


        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            {{ session('error') }}
        </div>
        @endif

        <div class="border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-lg overflow-hidden transition-colors duration-300">
            <table class="w-full divide-y divide-slate-200 dark:divide-slate-700">
                <thead class="bg-gradient-to-r from-slate-50 to-slate-100 dark:from-slate-700 dark:to-slate-600 transition-colors duration-300">
                    <tr>
                        <th class="px-6 py-4 text-left">
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">{{ __('SN') }}</span>
                        </th>
                        <th class="px-6 py-4 text-left">
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">{{ __('Permission Name') }}</span>
                        </th>
                        <th class="px-6 py-4 text-left">
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">{{ __('Description') }}</span>
                        </th>
                        <th class="px-6 py-4 text-center">
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">{{ __('Assigned Roles') }}</span>
                        </th>
                        <th class="px-6 py-4 text-left">
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">{{ __('Visibility') }}</span>
                        </th>
                        <th class="px-6 py-4 text-center">
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">{{ __('Bad') }}</span>
                        </th>
                        <th class="px-6 py-4 text-center">
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">{{ __('Actions') }}</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($permissions as $permission)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-slate-800">
                            <div class="flex items-center gap-3">
                                <div class="font-semibold text-slate-900">{{ $loop->iteration }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-800">
                            <div class="flex items-center gap-3">
                                <div class="font-semibold text-slate-900">{{ $permission->name }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-800">
                            <div class="flex items-center gap-3">
                                <div class="font-semibold text-slate-900">{{ $permission->description ?? 'N/A' }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-800">
                            @php
                            $assignedRoles = \DB::table('role_permission')->where('permission_id', $permission->id)->pluck('role')->toArray();
                            @endphp
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium text-slate-700 bg-slate-100 border border-slate-300 rounded-md hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                    <span>{{ count($assignedRoles) }} Roles</span>
                                    <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div x-show="open" @click.away="open = false" x-transition class="absolute z-10 mt-2 w-48 bg-white border border-slate-200 rounded-md shadow-lg">
                                    @if(!empty($assignedRoles))
                                    <ul class="py-1">
                                        @foreach($assignedRoles as $role)
                                        <li class="px-4 py-2 text-sm text-slate-700 hover:bg-slate-100">
                                            {{ str_replace('_', ' ', ucfirst($role)) }}
                                        </li>
                                        @endforeach
                                    </ul>
                                    @else
                                    <span class="block px-4 py-2 text-sm text-gray-500">No roles assigned</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-800">
                            @if($permission->is_visible)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300">
                                <svg class="w-3 h-3 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                Visible
                            </span>
                            @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300">
                                <svg class="w-3 h-3 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                </svg>
                                Hidden
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-800">
                            @if($permission->is_bad)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 dark:bg-rose-900/30 dark:text-rose-300">
                                <svg class="w-3 h-3 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                Bad
                            </span>
                            @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300">
                                <svg class="w-3 h-3 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                Good
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-800">
                            <!-- Modern Action Buttons Group -->
                            <div class="flex items-center gap-2">
                                <!-- Edit Button -->
                                <a href="{{ route('permissions.edit', $permission->id) }}"
                                   class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-blue-500 dark:bg-blue-600 text-white dark:from-blue-600 dark:to-blue-700 text-white shadow-lg hover:shadow-xl transform hover:scale-110 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                                   title="Edit Permission">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>

                                <!-- Toggle Visibility Button -->
                                <form action="{{ route('permissions.toggle', $permission->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class=" bg-yellow-500 dark:bg-yellow-600 text-white inline-flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-yellow-400 to-yellow-500 dark:from-yellow-500 dark:to-yellow-600 text-white shadow-lg hover:shadow-xl transform hover:scale-110 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2"
                                            title="{{ $permission->is_visible ? 'Hide Permission' : 'Show Permission' }}">
                                        @if($permission->is_visible)
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                                        </svg>
                                        @else
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                        @endif
                                    </button>
                                </form>

                                <!-- Toggle Good/Bad Button -->
                                <form action="{{ route('permissions.toggle-bad', $permission->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class=" bg-green-500 dark:bg-green-600 text-white inline-flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br {{ $permission->is_bad ? 'from-emerald-500 to-emerald-600 dark:from-emerald-600 dark:to-emerald-700' : 'from-rose-500 to-rose-600 dark:from-rose-600 dark:to-rose-700' }} text-white shadow-lg hover:shadow-xl transform hover:scale-110 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 {{ $permission->is_bad ? 'focus:ring-emerald-500' : 'focus:ring-rose-500' }}"
                                            title="{{ $permission->is_bad ? 'Mark as Good' : 'Mark as Bad' }}">
                                        @if($permission->is_bad)
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        @else
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                        </svg>
                                        @endif
                                    </button>
                                </form>

                                <!-- Delete Button -->
                                <form action="{{ route('permissions.destroy', $permission->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this permission? This action cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-500 dark:bg-red-600 text-white inline-flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-red-500 to-red-600 dark:from-red-600 dark:to-red-700 text-white shadow-lg hover:shadow-xl transform hover:scale-110 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                                            title="Delete Permission">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">No permissions found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
