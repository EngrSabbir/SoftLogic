<x-layouts.app>
    <div class="p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <h1 class="text-2xl sm:text-3xl font-bold bg dark:text-white">All Users</h1>
            <div class="flex gap-2">
                <a href="{{ route('users.create') }}" class="inline-flex items-center gap-2 px-3 py-2 bg-blue-500 hover:bg-blue-700 text-white rounded-md hover:bg-blue-700 text-sm">Add User</a>
            </div>
        </div>
        <!-- Table for md+ -->
        <div class=" md:block overflow-x-auto bg-white dark:bg-zinc-900 rounded-lg">
            <table class="w-full table-auto">
                <thead class="bg-gray-100 dark:bg-zinc-800">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Role</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Created</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-zinc-700">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50 dark:hover:bg-zinc-800">
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">{{ $user->id }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">{{ $user->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">{{ $user->email }}</td>
                            <td class="px-4 py-3 text-sm">
                                <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded text-xs font-semibold">
                                    {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($user->is_active)
                                    <span class="px-2 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded text-xs font-semibold">Active</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded text-xs font-semibold">Inactive</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="px-4 py-3 text-sm">
                                @php $current = auth()->user(); $companyId = session('company_id'); @endphp
                                @if($current->isSuperAdmin() || $user->belongsToCompanyId($companyId))
                                    <div class="flex gap-2">
                                        <a href="{{ route('users.edit', $user->id) }}" class="px-3 py-1 bg-blue-500 text-white rounded text-xs hover:bg-blue-700">Edit</a>
                                        <form action="{{ route('users.toggle', $user->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 rounded text-xs font-medium {{ $user->is_active ? 'bg-red-500 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }} text-white">
                                                {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                        @if($current->isSuperAdmin() || ($current->isAdmin() && $user->role !== 'admin' && $user->id !== $current->id))
                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-800">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-xs text-gray-500">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500 dark:text-gray-400">No users found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile cards -->
        <div class="md:hidden space-y-4">
            @forelse($users as $user)
                <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-4">
                    <div class="flex items-start justify-between">
                        <div class="truncate">
                            <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $user->name }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $user->email }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-gray-500 dark:text-gray-400">ID: {{ $user->id }}</div>
                            <div class="mt-1">
                                @if($user->is_active)
                                    <span class="px-2 py-0.5 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded text-xs">Active</span>
                                @else
                                    <span class="px-2 py-0.5 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded text-xs">Inactive</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 flex flex-wrap gap-2">
                        <a href="{{ route('users.edit', $user->id) }}" class="px-3 py-1 bg-blue-600 text-white rounded text-sm">Edit</a>
                        <form action="{{ route('users.toggle', $user->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-1 rounded text-sm font-medium {{ $user->is_active ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }} text-white">
                                {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                        @php $current = auth()->user(); @endphp
                        @if($current->isSuperAdmin() || ($current->isAdmin() && $user->role !== 'admin' && $user->id !== $current->id))
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 bg-red-700 text-white rounded text-sm hover:bg-red-900">Delete</button>
                            </form>
                        @endif
                    </div>

                    <div class="mt-3 text-xs text-gray-500 dark:text-gray-400">Role: {{ ucfirst(str_replace('_', ' ', $user->role)) }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">Joined: {{ $user->created_at->format('M d, Y') }}</div>
                </div>
            @empty
                <div class="text-center text-gray-500 dark:text-gray-400">No users found</div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $users->links() }}
        </div>
    </div>
</x-layouts.app>
