<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 dark:from-slate-950 dark:via-slate-900 dark:to-slate-950 py-10">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

            <div>
                <flux:heading size="xl" level="1">
                    {{ __('Departments') }}
                </flux:heading>

                <flux:subheading size="lg">
                    {{ __('Manage your department records here.') }}
                </flux:subheading>
            </div>

            <a href="{{ route('departments.create') }}"
               class="inline-flex items-center gap-2 px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-lg transition">
                + {{ __('Add Department') }}
            </a>

        </div>

        <!-- Table Card -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 overflow-hidden">

            @if ($departments->count())

            <div class="overflow-x-auto">

                <table class="min-w-full w-full">

                    <!-- Header -->
                    <thead class="bg-slate-100 dark:bg-slate-700">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase">Name</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase">Description</th>
                            <th class="px-6 py-4 text-center text-xs font-bold uppercase">Actions</th>
                        </tr>
                    </thead>

                    <!-- Body -->
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">

                        @foreach ($departments as $department)

                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700 transition">

                            <!-- Name -->
                            <td class="px-6 py-4 font-semibold text-slate-900 dark:text-white">
                                {{ $department->name }}
                            </td>

                            <!-- Description -->
                            <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-300">
                                {{ $department->description ?? '-' }}
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('departments.edit', $department->id) }}"
                                       class="px-3 py-2 text-xs rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 transition">
                                        Edit
                                    </a>

                                    <button wire:click="delete({{ $department->id }})"
                                            onclick="return confirm('Are you sure?')"
                                            class="px-3 py-2 text-xs rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition">
                                        Delete
                                    </button>

                                </div>
                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            @else

            <!-- Empty State -->
            <div class="text-center py-12 text-slate-500">
                No Departments Found
            </div>

            @endif

        </div>

    </div>
</div>