<?php

namespace App\Livewire\Admin\Shifts\Swaps;

use App\Models\Shift;
use App\Models\ShiftSwap;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Request extends Component
{
    public $shift;
    public $targetShiftId;

    #[Validate('required|string|max:500')]
    public $reason = '';

    public function mount($shiftId): void
    {
        $this->shift = Shift::findOrFail($shiftId);

        // Authorization: only the assigned employee can request swap
        if ($this->shift->employee_id !== auth()->user()->id && !auth()->user()->isHrAdmin()) {
            abort(403, 'Unauthorized');
        }
    }

    public function getAvailableShifts()
    {
        // Get other employees' shifts with different times/employee
        // that the current employee could swap with
        return Shift::where('shift_date', $this->shift->shift_date)
            ->where('employee_id', '!=', $this->shift->employee_id)
            ->where('status', '!=', 'locked')
            ->with(['employee', 'department'])
            ->get();
    }

    public function submit(): void
    {
        $this->validate();

        if (!$this->targetShiftId) {
            $this->addError('targetShiftId', 'Please select a shift to swap with');
            return;
        }

        $targetShift = Shift::findOrFail($this->targetShiftId);

        // Validation
        if ($targetShift->status === 'locked') {
            $this->addError('targetShiftId', 'Target shift is locked');
            return;
        }

        // Check for existing pending swap
        $existingSwap = ShiftSwap::where('from_shift_id', $this->shift->id)
            ->where('status', 'pending')
            ->exists();

        if ($existingSwap) {
            $this->addError('targetShiftId', 'You already have a pending swap request for this shift');
            return;
        }

        // Create swap request
        ShiftSwap::create([
            'company_id' => $this->shift->company_id,
            'from_shift_id' => $this->shift->id,
            'to_shift_id' => $targetShift->id,
            'requester_id' => auth()->user()->id,
            'reason' => $this->reason,
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        session()->flash('success', 'Shift swap request submitted successfully! Awaiting manager approval.');
        $this->redirectIntended(route('shifts.my-shifts'));
    }

    public function render()
    {
        return view('livewire.admin.shifts.swaps.request', [
            'availableShifts' => $this->getAvailableShifts(),
        ]);
    }
}
