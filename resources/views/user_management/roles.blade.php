<x-layouts.app>
    <div class="p-6 max-w-4xl mx-auto">
        <h1 class="text-2xl sm:text-3xl font-bold mb-6 dark:text-white">Roles & Permissions</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($roles as $role)
                <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ ucfirst(str_replace('_', ' ', $role)) }}</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4 leading-relaxed">
                        @switch($role)
                            @case('super_admin')
                                Full access to all features and settings.
                                @break
                            @case('admin')
                                Controls own company and core operations.
                                @break
                            @case('hr_admin')
                                Manages HR and employee information.
                                @break
                            @case('account_admin')
                                Manages accounting sections and employee account data.
                                @break
                            @case('employee')
                                Can view and update own profile and personal info.
                                @break
                        @endswitch
                    </p>
                    <span class="inline-block px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded text-xs font-semibold">
                        {{ $role }}
                    </span>
                </div>
            @endforeach
        </div>

        <div class="mt-8 bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg p-6">
            <p class="text-blue-900 dark:text-blue-200">
                <strong>Note:</strong> Permissions are defined by role here. Add granular permissions via policies or a permissions table when needed.
            </p>
        </div>
    </div>
</x-layouts.app>
