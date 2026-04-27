<div>
    <flux:heading>Shift Template</flux:heading>
    <flux:subheading>Update recurring shift pattern</flux:subheading>
    <flux:separator />

    <form wire:submit="save" class="space-y-6 max-w-3xl">
        <!-- Template Name -->
        <div>
            <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                Template Name <span class="text-red-500">*</span>
            </label>
            <flux:input wire:model="name" placeholder="e.g., Standard Monday-Friday Morning Shift" />
            @error('name')
                <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <!-- Department Selection -->
        <div>
            <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                Department <span class="text-red-500">*</span>
            </label>
            <flux:input type="text" value="{{ $template->department->name }}" disabled />
            <input type="hidden" wire:model="department_id" />
        </div>

        <!-- Time Selection -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                    Start Time <span class="text-red-500">*</span>
                </label>
                <flux:input type="time" wire:model="start_time" />
                @error('start_time')
                    <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                    End Time <span class="text-red-500">*</span>
                </label>
                <flux:input type="time" wire:model="end_time" />
                @error('end_time')
                    <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Shift Type -->
        <div>
            <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                Shift Type <span class="text-red-500">*</span>
            </label>
            <flux:select wire:model="shift_type">
                <option value="custom">Custom</option>
                <option value="morning">Morning (8AM - 4PM)</option>
                <option value="evening">Evening (4PM - 12AM)</option>
                <option value="night">Night (12AM - 8AM)</option>
            </flux:select>
        </div>

        <!-- Pattern Type -->
        <div>
            <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                Recurrence Pattern <span class="text-red-500">*</span>
            </label>
            <flux:select wire:model="pattern_type">
                <option value="weekly">Weekly (Every 7 days)</option>
                <option value="bi_weekly">Bi-weekly (Every 14 days)</option>
            </flux:select>
        </div>

        <!-- Active Days -->
        <div>
            <label class="block text-sm font-medium text-gray-900 dark:text-white mb-3">
                Active Days <span class="text-red-500">*</span>
            </label>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                @foreach($dayLabels as $day => $label)
                    <div class="flex items-center">
                        <input type="checkbox"
                            {{ ($active_days[$day] ?? false) ? 'checked' : '' }}
                            wire:click="toggleDay({{ $day }})"
                            id="day-{{ $day }}"
                            class="w-4 h-4 rounded">
                        <label for="day-{{ $day }}" class="ml-2 text-sm text-gray-900 dark:text-white cursor-pointer">
                            {{ $label }}
                        </label>
                    </div>
                @endforeach
            </div>
            @error('active_days')
                <span class="text-red-600 text-sm mt-2">{{ $message }}</span>
            @enderror
        </div>

        <!-- Status -->
        <div>
            <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                Status
            </label>
            <div class="flex items-center">
                <input type="checkbox" wire:model="is_active" id="is_active" class="w-4 h-4 rounded">
                <label for="is_active" class="ml-2 text-sm text-gray-900 dark:text-white cursor-pointer">
                    Active
                </label>
            </div>
        </div>

        <!-- Description -->
        <div>
            <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                Description
            </label>
            <textarea wire:model="description" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-zinc-600 rounded-lg dark:bg-zinc-700 dark:text-white" placeholder="Optional description..."></textarea>
        </div>

        <!-- Actions -->
        <div class="flex gap-3 pt-6">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Update Template
            </button>
            <a href="{{ route('shifts.templates.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-zinc-600 text-gray-900 dark:text-white rounded-lg hover:bg-gray-400 dark:hover:bg-zinc-500 transition">
                Cancel
            </a>
        </div>
    </form>
</div>
