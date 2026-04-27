<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-10">

    <div class="mx-auto max-w-3xl px-4">

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-slate-900">Edit Shift</h1>
            <p class="text-slate-600 text-sm">Update shift details</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-lg border p-6">

            <form wire:submit.prevent="update" class="space-y-5">

                <!-- Name -->
                <div>
                    <label class="text-sm font-semibold text-slate-700">Shift Name</label>
                    <input type="text"
                           wire:model="name"
                           placeholder="e.g. Morning Shift, Evening Shift"
                           class="w-full mt-1 px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Start Time -->
                <div>
                    <label class="text-sm font-semibold text-slate-700">Start Time</label>
                    <input type="time"
                           wire:model="start_time"
                           class="w-full mt-1 px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                    @error('start_time') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- End Time -->
                <div>
                    <label class="text-sm font-semibold text-slate-700">End Time</label>
                    <input type="time"
                           wire:model="end_time"
                           class="w-full mt-1 px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                    @error('end_time') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Description -->
                <div>
                    <label class="text-sm font-semibold text-slate-700">Description</label>
                    <textarea wire:model="description"
                              placeholder="Enter shift description"
                              rows="3"
                              class="w-full mt-1 px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
                    @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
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

                    <a href="{{ route('shifts.index') }}"
                       class="px-5 py-2 bg-slate-200 rounded-xl hover:bg-slate-300 transition">
                        Cancel
                    </a>

                    <button type="submit"
                            class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 shadow">
                        Update Shift
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
