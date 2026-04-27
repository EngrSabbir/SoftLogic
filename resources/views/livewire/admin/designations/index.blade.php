<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 dark:from-slate-950 dark:via-slate-900 dark:to-slate-950 py-10">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

            <div>
                <h1 class="text-3xl font-bold text-slate-900 dark:text-white">
                    {{ __('Designations') }}
                </h1>
                <p class="text-sm text-slate-600 dark:text-slate-300">
                    {{ __('Manage your designation records here.') }}
                </p>
            </div>

            <a href="{{ route('designations.create') }}"
               class="inline-flex items-center gap-2 px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-lg transition">
                + {{ __('Add Designation') }}
            </a>

        </div>

        <!-- Table Card -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden">

            @if ($designations->count())

            <div class="overflow-x-auto">

                <table class="min-w-full w-full">

                    <!-- Header -->
                    <thead class="bg-slate-100 dark:bg-slate-700">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase">Designation</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase">Department</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase">Description</th>
                            <th class="px-6 py-4 text-center text-xs font-bold uppercase">Actions</th>
                        </tr>
                    </thead>

                    <!-- Body -->
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">

                        @forelse ($designations as $designation)

                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700 transition">

                            <!-- Name -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">

                                    <div class="h-9 w-9 rounded-full bg-gradient-to-br from-blue-500 to-indigo-500 text-white flex items-center justify-center font-bold">
                                        {{ substr($designation->name, 0, 1) }}
                                    </div>

                                    <span class="font-semibold text-slate-900 dark:text-white">
                                        {{ $designation->name }}
                                    </span>

                                </div>
                            </td>

                            <!-- Department -->
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">
                                    {{ $designation->department->name ?? 'N/A' }}
                                </span>
                            </td>

                            <!-- Description -->
                            <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-300">
                                {{ $designation->description ?? 'N/A' }}
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('designations.edit', $designation->id) }}"
                                       class="px-3 py-2 text-xs rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 transition">
                                        Edit
                                    </a>

                                    <button wire:click="delete({{ $designation->id }})"
                                            onclick="return confirm('Are you sure?')"
                                            class="px-3 py-2 text-xs rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition">
                                        Delete
                                    </button>

                                </div>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="4" class="text-center py-12 text-slate-500">
                                No Designations Found
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-700">
                {{ $designations->links() }}
            </div>

            @else

            <!-- Empty State -->
            <div class="text-center py-12 text-slate-500">
                No Designations Found
            </div>

            @endif

        </div>

    </div>
</div>