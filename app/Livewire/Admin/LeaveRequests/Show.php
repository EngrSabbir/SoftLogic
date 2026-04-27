<?php

namespace App\Livewire\Admin\LeaveRequests;

use Livewire\Component;
use App\Models\LeaveRequest;
use App\Models\LeaveBalance;
use Illuminate\Support\Facades\Auth;

class Show extends Component
{
    public LeaveRequest $request;

    public function approve()
    {
        if ($this->request->status !== 'pending') {
            session()->flash('error', 'Only pending requests can be approved.');
            return;
        }

        // Check if employee has enough balance
        $balance = LeaveBalance::where('employee_id', $this->request->employee_id)
            ->where('leave_type_id', $this->request->leave_type_id)
            ->where('year', now()->year)
            ->first();

        if (!$balance || $balance->remaining_days < $this->request->days_requested) {
            session()->flash('error', 'Employee does not have enough leave balance.');
            return;
        }

        // Update request status
        $this->request->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approval_date' => now()->date(),
        ]);

        // Update leave balance
        $balance->update([
            'used_days' => $balance->used_days + $this->request->days_requested,
            'remaining_days' => $balance->remaining_days - $this->request->days_requested,
        ]);

        session()->flash('success', 'Leave request approved successfully.');
        return redirect()->route('leave-requests.index');
    }

    public function reject()
    {
        if ($this->request->status !== 'pending') {
            session()->flash('error', 'Only pending requests can be rejected.');
            return;
        }

        $this->request->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approval_date' => now()->date(),
        ]);

        session()->flash('success', 'Leave request rejected successfully.');
        return redirect()->route('leave-requests.index');
    }

    public function render()
    {
        return view('livewire.admin.leave-requests.show');
    }
}
