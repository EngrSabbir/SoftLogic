<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-10">

    <div class="mx-auto max-w-3x px-4">

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-slate-900">Create Contract</h1>
            <p class="text-slate-600 text-sm">Add new employee contract</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-lg border p-6">

            <form wire:submit.prevent="store" class="space-y-5">

                <!-- Employee -->
                <div>
                    <label class="text-sm font-semibold text-slate-700">Employee</label>
                    <select wire:model="employee_id"
                            class="w-full mt-1 px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">Select Employee</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                        @endforeach
                    </select>
                    @error('employee_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Type -->
                <div>
                    <label class="text-sm font-semibold text-slate-700">Contract Type</label>
                    <input type="text"
                           wire:model="type"
                           placeholder="e.g. Full Time, Part Time"
                           class="w-full mt-1 px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                    @error('type') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Start Date -->
                <div>
                    <label class="text-sm font-semibold text-slate-700">Start Date</label>
                    <input type="date"
                           wire:model="start_date"
                           class="w-full mt-1 px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                    @error('start_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- End Date -->
                <div>
                    <label class="text-sm font-semibold text-slate-700">End Date</label>
                    <input type="date"
                           wire:model="end_date"
                           class="w-full mt-1 px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                    @error('end_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="text-sm font-semibold text-slate-700">Status</label>
                    <select wire:model="status"
                            class="w-full mt-1 px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                    @error('status') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Buttons -->
                <div class="flex justify-between items-center pt-4">

                    <a href="{{ route('contracts.index') }}"
                       class="px-5 py-2 bg-slate-200 rounded-xl hover:bg-slate-300 transition">
                        Cancel
                    </a>

                    <button type="submit"
                            class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 shadow">
                        Save Contract
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>