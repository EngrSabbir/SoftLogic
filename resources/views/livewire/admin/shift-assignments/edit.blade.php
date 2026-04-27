<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-10">

    <div class="mx-auto max-w-3xl px-4">

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-slate-900">Edit Assignment</h1>
            <p class="text-slate-600 text-sm">Update shift assignment</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-lg border p-6">

            <form wire:submit.prevent="update" class="space-y-5">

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

                <!-- Shift -->
                <div>
                    <label class="text-sm font-semibold text-slate-700">Shift</label>
                    <select wire:model="shift_id"
                            class="w-full mt-1 px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">Select Shift</option>
                        @foreach($shifts as $shift)
                            <option value="{{ $shift->id }}">{{ $shift->name }} ({{ $shift->start_time }} - {{ $shift->end_time }})</option>
                        @endforeach
                    </select>
                    @error('shift_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Assigned Date -->
                <div>
                    <label class="text-sm font-semibold text-slate-700">Assigned Date</label>
                    <input type="date"
                           wire:model="assigned_date"
                           class="w-full mt-1 px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                    @error('assigned_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Rotation Type -->
                <div>
                    <label class="text-sm font-semibold text-slate-700">Rotation Type</label>
                    <select wire:model="rotation_type"
                            class="w-full mt-1 px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="fixed">Fixed</option>
                        <option value="rotating">Rotating</option>
                    </select>
                    @error('rotation_type') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Active -->
                <div class="flex items-center gap-3">
                    <input type="checkbox"
                           wire:model="is_active"
                           class="w-4 h-4">
                    <label class="text-sm font-semibold text-slate-700">Active</label>
                </div>

                <!-- Buttons -->
                <div class="flex justify-between items-center pt-4">

                    <a href="{{ route('shift-assignments.index') }}"
                       class="px-5 py-2 bg-slate-200 rounded-xl hover:bg-slate-300 transition">
                        Cancel
                    </a>

                    <button type="submit"
                            class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 shadow">
                        Update Assignment
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
