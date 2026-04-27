<div>
    <flux:heading>Edit Shift</flux:heading>
    <flux:subheading>Update shift details and assignments</flux:subheading>
    <flux:separator />

    @if (!$canEdit && auth()->user()->id !== $shift->created_by)
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg dark:bg-red-900 dark:border-red-700 dark:text-red-200">
            This shift cannot be edited. It is either locked or in the past.
        </div>
    @endif

    <form wire:submit="save" class="space-y-6 max-w-4xl">
        <!-- Audit Trail -->
        <div class="bg-gray-50 dark:bg-zinc-800 p-4 rounded-lg text-sm">
            <p class="text-gray-600 dark:text-gray-400">
                <strong>Created by:</strong> {{ $shift->createdBy->name }} on {{ $shift->created_at->format('M d, Y H:i') }}
            </p>
            @if($shift->updated_at->ne($shift->created_at))
                <p class="text-gray-600 dark:text-gray-400 mt-1">
                    <strong>Last updated:</strong> {{ $shift->updated_at->format('M d, Y H:i') }}
                </p>
            @endif
        </div>

        <!-- Department Selection (Read-only if not draft) -->
        <div>
            <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                Department <span class="text-red-500">*</span>
            </label>
            <flux:input type="text" value="{{ $shift->department->name }}" disabled />
            <input type="hidden" wire:model="department_id" value="{{ $shift->department_id }}">
        </div>

        <!-- Shift Date (Read-only if locked) -->
        <div>
            <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                Shift Date <span class="text-red-500">*</span>
            </label>
            @if($canEdit)
                <flux:input type="date" wire:model="shift_date" />
            @else
                <flux:input type="date" wire:model="shift_date" disabled />
            @endif
            @error('shift_date')
                <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <!-- Time Selection -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                    Start Time <span class="text-red-500">*</span>
                </label>
                @if($canEdit)
                    <flux:input type="time" wire:model="start_time" />
                @else
                    <flux:input type="time" wire:model="start_time" disabled />
                @endif
                @error('start_time')
                    <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                    End Time <span class="text-red-500">*</span>
                </label>
                @if($canEdit)
                    <flux:input type="time" wire:model="end_time" />
                @else
                    <flux:input type="time" wire:model="end_time" disabled />
                @endif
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
            @if($canEdit)
                <flux:select wire:model="shift_type">
                    <option value="custom">Custom</option>
                    <option value="morning">Morning (8AM - 4PM)</option>
                    <option value="evening">Evening (4PM - 12AM)</option>
                    <option value="night">Night (12AM - 8AM)</option>
                </flux:select>
            @else
                <flux:select wire:model="shift_type" disabled>
                    <option value="custom">Custom</option>
                    <option value="morning">Morning (8AM - 4PM)</option>
                    <option value="evening">Evening (4PM - 12AM)</option>
                    <option value="night">Night (12AM - 8AM)</option>
                </flux:select>
            @endif
        </div>

        <!-- Employee Selection -->
        <div>
            <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                Assigned Employee <span class="text-red-500">*</span>
            </label>
            <flux:select wire:model="employee_id" {{ $shift->status === 'locked' ? 'disabled' : '' }}>
                <option value="">Select employee</option>
                @foreach($employees as $id => $name)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach
            </flux:select>
            @error('employee_id')
                <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <!-- Status -->
        <div>
            <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                Status
            </label>
            <flux:input type="text" value="{{ ucfirst($status) }}" disabled />
        </div>

        <!-- Notes -->
        <div>
            <label class="block text-sm font-medium text-gray-900 dark:text-white mb-2">
                Notes
            </label>
            <textarea wire:model="notes" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-zinc-600 rounded-lg dark:bg-zinc-700 dark:text-white" placeholder="Optional notes..."></textarea>
        </div>

        <!-- Actions -->
        <div class="flex gap-3 pt-6">
            @if($canEdit)
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Update Shift
                </button>
            @else
                <button type="button" disabled class="px-4 py-2 bg-gray-400 text-gray-700 rounded-lg cursor-not-allowed">
                    Cannot Edit (Locked/Past)
                </button>
            @endif
            <a href="{{ route('shifts.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-zinc-600 text-gray-900 dark:text-white rounded-lg hover:bg-gray-400 dark:hover:bg-zinc-500 transition">
                Cancel
            </a>
        </div>
    </form>
</div>
