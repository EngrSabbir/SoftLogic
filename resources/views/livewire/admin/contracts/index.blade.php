<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-10">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- HEADER -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

            <div>
                <h1 class="text-3xl font-bold text-slate-900">Contracts</h1>
                <p class="text-slate-600 text-sm">Manage all employee contracts</p>
            </div>

            <a href="{{ route('contracts.create') }}"
               class="px-5 py-3 bg-blue-600 text-white rounded-xl shadow hover:bg-blue-700 transition">
                + Create Contract
            </a>

        </div>

        <!-- SEARCH -->
        <div class="mb-6">
            <input type="text"
                   wire:model.live="search"
                   placeholder="Type to search contracts..."
                   class="w-full md:w-96 px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-2xl shadow border overflow-hidden">

            @if($contracts->count())

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-slate-100 text-left">
                        <tr>
                            <th class="p-4">#</th>
                            <th class="p-4">Employee</th>
                            <th class="p-4">Type</th>
                            <th class="p-4">Start</th>
                            <th class="p-4">End</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($contracts as $key => $contract)

                        <tr class="border-t hover:bg-slate-50">

                            <td class="p-4 font-semibold">
                                {{ $contracts->firstItem() + $key }}
                            </td>

                            <td class="p-4 flex items-center gap-3">

                                <div class="w-9 h-9 bg-blue-500 text-white flex items-center justify-center rounded-full font-bold">
                                    {{ substr($contract->employee->name ?? 'E', 0, 1) }}
                                </div>

                                <span>{{ $contract->employee->name ?? 'N/A' }}</span>

                            </td>

                            <td class="p-4">
                                <span class="px-3 py-1 text-xs bg-purple-100 text-purple-700 rounded-full">
                                    {{ $contract->type }}
                                </span>
                            </td>

                            <td class="p-4">{{ $contract->start_date }}</td>
                            <td class="p-4">{{ $contract->end_date }}</td>

                            <td class="p-4 text-center">
                                <span class="px-3 py-1 text-xs rounded-full
                                    {{ $contract->status == 'active'
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-red-100 text-red-700' }}">
                                    {{ ucfirst($contract->status) }}
                                </span>
                            </td>

                            <td class="p-4 text-center flex justify-center gap-2">

                                <a href="{{ route('contracts.edit', $contract->id) }}"
                                   class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200">
                                    Edit
                                </a>

                                <button wire:click="delete({{ $contract->id }})"
                                        onclick="return confirm('Delete this contract?')"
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
                {{ $contracts->links() }}
            </div>

            @else

            <!-- EMPTY -->
            <div class="text-center py-10 text-gray-500">
                No contracts found
            </div>

            @endif

        </div>

    </div>
</div>