<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-10">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- HEADER -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

            <div>
                <h1 class="text-3xl font-bold text-slate-900">Shift Assignments</h1>
                <p class="text-slate-600 text-sm">Manage employee shift assignments</p>
            </div>

            <a href="{{ route('shift-assignments.create') }}"
               class="px-5 py-3 bg-blue-600 text-white rounded-xl shadow hover:bg-blue-700 transition">
                + Assign Shift
            </a>

        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-2xl shadow border overflow-hidden">

            @if($assignments->count())

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-slate-100 text-left">
                        <tr>
                            <th class="p-4">#</th>
                            <th class="p-4">Employee</th>
                            <th class="p-4">Shift</th>
                            <th class="p-4">Assigned Date</th>
                            <th class="p-4">Type</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($assignments as $key => $assignment)

                        <tr class="border-t hover:bg-slate-50">

                            <td class="p-4 font-semibold">{{ $assignments->firstItem() + $key }}</td>

                            <td class="p-4">{{ $assignment->employee->name ?? 'N/A' }}</td>

                            <td class="p-4">
                                <span class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">
                                    {{ $assignment->shift->name ?? 'N/A' }}
                                </span>
                            </td>

                            <td class="p-4">{{ $assignment->assigned_date->format('d M Y') }}</td>

                            <td class="p-4">
                                <span class="px-3 py-1 text-xs bg-purple-100 text-purple-700 rounded-full">
                                    {{ ucfirst($assignment->rotation_type) }}
                                </span>
                            </td>

                            <td class="p-4 text-center">
                                <span class="px-3 py-1 text-xs rounded-full
                                    {{ $assignment->is_active
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-red-100 text-red-700' }}">
                                    {{ $assignment->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td class="p-4 text-center flex justify-center gap-2">

                                <a href="{{ route('shift-assignments.edit', $assignment->id) }}"
                                   class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200">
                                    Edit
                                </a>

                                <button wire:click="delete({{ $assignment->id }})"
                                        onclick="return confirm('Delete this assignment?')"
                                        class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded-lg hover:bg-red-200">
                                    Delete
                                </button>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            <div class="p-4 border-t">
                {{ $assignments->links() }}
            </div>

            @else

            <!-- EMPTY -->
            <div class="text-center py-10 text-gray-500">
                No assignments found
            </div>

            @endif

        </div>

    </div>
</div>
