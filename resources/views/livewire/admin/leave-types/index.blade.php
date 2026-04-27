<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-10">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- HEADER -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

            <div>
                <h1 class="text-3xl font-bold text-slate-900">Leave Types</h1>
                <p class="text-slate-600 text-sm">Manage leave types and entitlements</p>
            </div>

            <a href="{{ route('leave-types.create') }}"
               class="px-5 py-3 bg-blue-600 text-white rounded-xl shadow hover:bg-blue-700 transition">
                + Create Leave Type
            </a>

        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-2xl shadow border overflow-hidden">

            @if($leaveTypes->count())

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-slate-100 text-left">
                        <tr>
                            <th class="p-4">#</th>
                            <th class="p-4">Name</th>
                            <th class="p-4">Days Per Year</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($leaveTypes as $key => $type)

                        <tr class="border-t hover:bg-slate-50">

                            <td class="p-4 font-semibold">{{ $leaveTypes->firstItem() + $key }}</td>

                            <td class="p-4">{{ $type->name }}</td>

                            <td class="p-4">
                                <span class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">
                                    {{ $type->allowed_days_per_year }} days
                                </span>
                            </td>

                            <td class="p-4 text-center">
                                <span class="px-3 py-1 text-xs rounded-full
                                    {{ $type->is_active
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-red-100 text-red-700' }}">
                                    {{ $type->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td class="p-4 text-center flex justify-center gap-2">

                                <a href="{{ route('leave-types.edit', $type->id) }}"
                                   class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200">
                                    Edit
                                </a>

                                <button wire:click="delete({{ $type->id }})"
                                        onclick="return confirm('Delete this leave type?')"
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
                {{ $leaveTypes->links() }}
            </div>

            @else

            <!-- EMPTY -->
            <div class="text-center py-10 text-gray-500">
                No leave types found
            </div>

            @endif

        </div>

    </div>
</div>
