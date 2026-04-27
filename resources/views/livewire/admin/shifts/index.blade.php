<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-10">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- HEADER -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

            <div>
                <h1 class="text-3xl font-bold text-slate-900">Shifts</h1>
                <p class="text-slate-600 text-sm">Manage all work shifts</p>
            </div>

            <a href="{{ route('shifts.create') }}"
               class="px-5 py-3 bg-blue-600 text-white rounded-xl shadow hover:bg-blue-700 transition">
                + Create Shift
            </a>

        </div>

        <!-- SEARCH -->
        <div class="mb-6">
            <input type="text"
                   wire:model.live="search"
                   placeholder="Type to search shifts..."
                   class="w-full md:w-96 px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-2xl shadow border overflow-hidden">

            @if($shifts->count())

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-slate-100 text-left">
                        <tr>
                            <th class="p-4">#</th>
                            <th class="p-4">Name</th>
                            <th class="p-4">Start Time</th>
                            <th class="p-4">End Time</th>
                            <th class="p-4">Description</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($shifts as $key => $shift)

                        <tr class="border-t hover:bg-slate-50">

                            <td class="p-4 font-semibold">
                                {{ $shifts->firstItem() + $key }}
                            </td>

                            <td class="p-4">{{ $shift->name }}</td>

                            <td class="p-4">
                                <span class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">
                                    {{ $shift->start_time }}
                                </span>
                            </td>

                            <td class="p-4">
                                <span class="px-3 py-1 text-xs bg-purple-100 text-purple-700 rounded-full">
                                    {{ $shift->end_time }}
                                </span>
                            </td>

                            <td class="p-4">{{ substr($shift->description ?? 'N/A', 0, 30) }}</td>

                            <td class="p-4 text-center">
                                <span class="px-3 py-1 text-xs rounded-full
                                    {{ $shift->is_active
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-red-100 text-red-700' }}">
                                    {{ $shift->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td class="p-4 text-center flex justify-center gap-2">

                                <a href="{{ route('shifts.edit', $shift->id) }}"
                                   class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200">
                                    Edit
                                </a>

                                <button wire:click="delete({{ $shift->id }})"
                                        onclick="return confirm('Delete this shift?')"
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
                {{ $shifts->links() }}
            </div>

            @else

            <!-- EMPTY -->
            <div class="text-center py-10 text-gray-500">
                No shifts found
            </div>

            @endif

        </div>

    </div>
</div>
