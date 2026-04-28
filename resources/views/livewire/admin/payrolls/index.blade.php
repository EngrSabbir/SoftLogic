<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-10">

    <div class="mx-auto max-w-7xl px-4">

        <!-- HEADER -->
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4 mb-6">

            <div>
                <h1 class="text-3xl font-bold text-slate-900">Payrolls</h1>
                <p class="text-slate-600 text-sm">Manage employee salary payments</p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('payrolls.download-pdf', ['search' => $search]) }}"
                   class="px-5 py-3 bg-green-600 text-white rounded-xl shadow hover:bg-green-700 transition">
                    📥 Download PDF
                </a>
                <a href="{{ route('payrolls.create') }}"
                   class="px-5 py-3 bg-blue-600 text-white rounded-xl shadow hover:bg-blue-700 transition">
                    + Add Payroll
                </a>
            </div>

        </div>

        <!-- SEARCH -->
        <div class="mb-6">
            <input type="text"
                   wire:model.live="search"
                   placeholder="Search employee payroll..."
                   class="w-full md:w-96 px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-2xl shadow border overflow-hidden">

            @if($payrolls->count())

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-slate-100 text-left">
                        <tr>
                            <th class="p-4">#</th>
                            <th class="p-4">Employee</th>
                            <th class="p-4">Month</th>
                            <th class="p-4">Basic Salary</th>
                            <th class="p-4">Bonus</th>
                            <th class="p-4">Net Salary</th>
                            <th class="p-4 text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($payrolls as $key => $payroll)

                        <tr class="border-t hover:bg-slate-50">

                            <td class="p-4 font-semibold">
                                {{ $payrolls->firstItem() + $key }}
                            </td>

                            <td class="p-4 flex items-center gap-3">

                                <div class="w-9 h-9 bg-indigo-500 text-white flex items-center justify-center rounded-full font-bold">
                                    {{ substr($payroll->employee->name ?? 'E', 0, 1) }}
                                </div>

                                <span>{{ $payroll->employee->name ?? 'N/A' }}</span>

                            </td>

                            <td class="p-4">{{ $payroll->month }}</td>
                            <td class="p-4">৳ {{ $payroll->basic_salary }}</td>
                            <td class="p-4">৳ {{ $payroll->bonus }}</td>

                            <td class="p-4 font-bold text-green-600">
                                ৳ {{ $payroll->net_salary }}
                            </td>

                            <td class="p-4 text-center flex justify-center gap-2">

                                <a href="{{ route('payrolls.edit', $payroll->id) }}"
                                   class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200">
                                    Edit
                                </a>

                                <button wire:click="delete({{ $payroll->id }})"
                                        onclick="return confirm('Delete payroll?')"
                                        class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded-lg hover:bg-red-200">
                                    Delete
                                </button>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <div class="p-4 border-t">
                {{ $payrolls->links() }}
            </div>

            @else

            <div class="text-center py-10 text-gray-500">
                No payrolls found
            </div>

            @endif

        </div>

    </div>

</div>
