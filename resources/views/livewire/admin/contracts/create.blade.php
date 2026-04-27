<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-50 py-12">
    <div class="mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl">
        <h1 class="text-4xl font-bold text-slate-900 mb-2">Create New Contract</h1>
        <p class="text-lg text-slate-600 mb-8">Add a new employment contract to the system</p>

        <div class="rounded-2xl border border-slate-200 bg-white shadow-lg overflow-hidden">
            <form wire:submit.prevent="save" class="space-y-8 p-8">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Employee <span class="text-red-500">*</span></label>
                    <select wire:model.live="employee_id" class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500">
                        <option value="">Select Employee</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                        @endforeach
                    </select>
                    @error('employee_id')<span class="mt-2 text-xs text-red-600">{{ $message }}</span>@enderror
                </div>

                <div class="border-t border-slate-200"></div>

                <div>
                    <h3 class="text-lg font-bold text-slate-900 mb-6">Contract Duration</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Start Date <span class="text-red-500">*</span></label>
                            <input type="date" wire:model.live="start_date" class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500" />
                            @error('start_date')<span class="mt-2 text-xs text-red-600">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">End Date <span class="text-slate-400 text-xs">(Optional)</span></label>
                            <input type="date" wire:model.live="end_date" class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500" />
                            @error('end_date')<span class="mt-2 text-xs text-red-600">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-200"></div>

                <div>
                    <h3 class="text-lg font-bold text-slate-900 mb-6">Compensation</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Rate Type <span class="text-red-500">*</span></label>
                            <select wire:model.live="rate_type" class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500">
                                <option value="monthly">Monthly</option>
                                <option value="daily">Daily</option>
                            </select>
                            @error('rate_type')<span class="mt-2 text-xs text-red-600">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Rate <span class="text-red-500">*</span></label>
                            <input type="number" wire:model.live="rate" step="0.01" min="0" class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500" placeholder="0.00" />
                            @error('rate')<span class="mt-2 text-xs text-red-600">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-200"></div>

                <div class="flex items-center gap-3 pt-6 border-t border-slate-200">
                    <button type="submit" style="background-color: #428bca;" class="inline-flex items-center gap-2 px-6 py-3 text-white font-semibold rounded-lg shadow-md hover:shadow-lg">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Create Contract
                    </button>
                    <a href="{{ route('contracts.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-slate-200 hover:bg-slate-300 text-slate-800 font-semibold rounded-lg">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
