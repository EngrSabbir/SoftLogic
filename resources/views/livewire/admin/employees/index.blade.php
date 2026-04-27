<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 dark:from-slate-950 dark:via-slate-900 dark:to-slate-950 py-10 transition-colors duration-300">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

            <div>
                <flux:heading size="xl" level="1">
                    {{ __('Employees') }}
                </flux:heading>

                <flux:subheading size="lg">
                    {{ __('Manage your employee records here.') }}
                </flux:subheading>
            </div>

            <a href="{{ route('employees.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-lg transition">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                {{ __('Add Employee') }}
            </a>

        </div>

        <!-- Search Bar -->
        <div class="mb-6">
            <div class="relative max-w-md">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>

               <input type="text"
                wire:model.live="search"
                placeholder="Type to search employees..."
                class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition"
                autocomplete="off" />
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden">

            <div class="overflow-x-auto">

                <table class="min-w-full w-full">

                    <!-- Header -->
                    <thead class="bg-slate-100 dark:bg-slate-700">
                        <tr>
                            <th class="px-4 sm:px-6 py-4 text-left text-xs font-bold uppercase">#</th>
                            <th class="px-4 sm:px-6 py-4 text-left text-xs font-bold uppercase">Name</th>
                            <th class="px-4 sm:px-6 py-4 text-left text-xs font-bold uppercase hidden sm:table-cell">Designation</th>
                            <th class="px-4 sm:px-6 py-4 text-left text-xs font-bold uppercase hidden md:table-cell">Email</th>
                            <th class="px-4 sm:px-6 py-4 text-left text-xs font-bold uppercase hidden md:table-cell">Phone</th>
                            <th class="px-4 sm:px-6 py-4 text-center text-xs font-bold uppercase">Actions</th>
                        </tr>
                    </thead>

                    <!-- Body -->
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">

                        @forelse($this->employees as $employee)

                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700 transition">

                            <!-- SN -->
                            <td class="px-4 sm:px-6 py-4 text-sm font-semibold">
                                {{ $this->employees->firstItem() + $loop->index }}
                            </td>

                            <!-- Name -->
                            <td class="px-4 sm:px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-9 w-9 rounded-full bg-gradient-to-br from-blue-500 to-indigo-500 text-white flex items-center justify-center font-bold">
                                        {{ substr($employee->name, 0, 1) }}
                                    </div>

                                    <div>
                                        <div class="font-semibold text-slate-900 dark:text-white text-sm">
                                            {{ $employee->name }}
                                        </div>

                                        <!-- Mobile only email -->
                                        <div class="text-xs text-slate-500 md:hidden">
                                            {{ $employee->email }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Designation -->
                            <td class="px-4 sm:px-6 py-4 hidden sm:table-cell">
                                <span class="px-3 py-1 text-xs rounded-full bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300">
                                    {{ $employee->designation->name ?? 'N/A' }}
                                </span>
                            </td>

                            <!-- Email -->
                            <td class="px-4 sm:px-6 py-4 text-sm text-slate-600 dark:text-slate-300 hidden md:table-cell">
                                {{ $employee->email ?? 'N/A' }}
                            </td>

                            <!-- Phone -->
                            <td class="px-4 sm:px-6 py-4 text-sm text-slate-600 dark:text-slate-300 hidden md:table-cell">
                                {{ $employee->phone ?? 'N/A' }}
                            </td>

                            <!-- Actions -->
                            <td class="px-4 sm:px-6 py-4">
                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('employees.edit', $employee->id) }}"
                                       class="px-3 py-2 text-xs rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 transition">
                                        Edit
                                    </a>

                                    <button wire:click="delete({{ $employee->id }})"
                                            onclick="return confirm('Are you sure?')"
                                            class="px-3 py-2 text-xs rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition">
                                        Delete
                                    </button>

                                </div>
                            </td>

                        </tr>

                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-10 text-slate-500">
                                No Employees Found
                            </td>
                        </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            <div class="px-4 sm:px-6 py-4 border-t border-slate-200 dark:border-slate-700">
                {{ $this->employees->links() }}
            </div>

        </div>

    </div>
</div>