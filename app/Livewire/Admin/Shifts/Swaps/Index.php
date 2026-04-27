<?php

namespace App\Livewire\Admin\Shifts\Swaps;

use App\Models\ShiftSwap;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    #[Validate('nullable|string')]
    public $status_filter = 'pending';

    #[Validate('nullable|string')]
    public $view_filter = 'all'; // all, my_requests, for_approval

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedViewFilter(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function swaps()
    {
        $query = ShiftSwap::query();

        // Apply company filter
        if (!auth()->user()->isSuperAdmin()) {
            $query->inCompany();
        }

        // Apply status filter
        if ($this->status_filter) {
            $query->where('status', $this->status_filter);
        }

        // Apply view filter
        if ($this->view_filter === 'my_requests') {
            $query->where('requester_id', auth()->user()->id);
        } elseif ($this->view_filter === 'for_approval') {
            // For approval means the user is a manager of the requester's department
            $query->whereHas('fromShift.department', function ($q) {
                $q->where('manager_id', auth()->user()->id);
            })->orWhereHas('fromShift.employee', function ($q) {
                // Also show if user is HR Admin
                if (auth()->user()->isHrAdmin() || auth()->user()->isAdmin()) {
                    return;
                }
            });
        }

        return $query->with(['fromShift.employee', 'toShift.employee', 'requester', 'approver'])
            ->orderBy('requested_at', 'desc')
            ->paginate(15);
    }

    public function approve($id, $comment = ''): void
    {
        $swap = ShiftSwap::findOrFail($id);

        // Authorization check
        if (!$this->canApproveSwap($swap)) {
            session()->flash('error', 'You are not authorized to approve this swap.');
            return;
        }

        if ($swap->approve($comment)) {
            session()->flash('success', 'Shift swap approved successfully.');
        } else {
            session()->flash('error', 'Cannot approve this shift swap. Please check if shifts are locked.');
        }
    }

    public function reject($id, $comment = ''): void
    {
        $swap = ShiftSwap::findOrFail($id);

        // Authorization check
        if (!$this->canApproveSwap($swap)) {
            session()->flash('error', 'You are not authorized to reject this swap.');
            return;
        }

        if ($swap->reject($comment)) {
            session()->flash('success', 'Shift swap rejected successfully.');
        } else {
            session()->flash('error', 'Cannot reject this shift swap.');
        }
    }

    private function canApproveSwap($swap): bool
    {
        if (auth()->user()->isSuperAdmin() || auth()->user()->isHrAdmin() || auth()->user()->isAdmin()) {
            return true;
        }

        // Department manager can approve
        return $swap->fromShift->department->manager_id === auth()->user()->id;
    }

    public function render()
    {
        return view('livewire.admin.shifts.swaps.index', [
            'swaps' => $this->swaps,
        ]);
    }
}
