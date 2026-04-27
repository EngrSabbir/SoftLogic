<?php

namespace App\Livewire\Admin\Shifts;

use App\Models\Shift;
use App\Models\ShiftSwap;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

class MyShifts extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $filter = 'upcoming'; // upcoming, completed, all

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function shifts()
    {
        $user = auth()->user();
        $employee = \App\Models\Employee::where('email', $user->email)->first();

        if (!$employee) {
            return collect();
        }

        $query = Shift::where('employee_id', $employee->id)
            ->where('company_id', session('company_id'));

        if ($this->filter === 'upcoming') {
            $query->where('shift_date', '>=', now()->toDateString());
        } elseif ($this->filter === 'completed') {
            $query->where('shift_date', '<', now()->toDateString());
        }

        return $query->with(['department', 'employee', 'swapsFrom', 'swapsTo'])
            ->orderBy('shift_date', 'desc')
            ->paginate(10);
    }

    /**
     * Check if employee can request swap for a shift
     */
    public function canRequestSwap($shiftId): bool
    {
        $shift = Shift::where('company_id', session('company_id'))->find($shiftId);

        if (!$shift || $shift->status === 'locked') {
            return false;
        }

        // Check if already has pending swap request
        $pendingSwap = ShiftSwap::inCompany()
            ->where('from_shift_id', $shiftId)
            ->where('status', 'pending')
            ->exists();

        return !$pendingSwap;
    }

    public function render()
    {
        return view('livewire.admin.shifts.my-shifts', [
            'shifts' => $this->shifts,
        ]);
    }
}
