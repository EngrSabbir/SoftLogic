<?php

namespace App\Livewire\Admin\LeaveRequests;

use Livewire\Component;
use App\Models\LeaveRequest;
use App\Models\Employee;
use App\Models\LeaveType;
use App\Models\LeaveBalance;
use Carbon\Carbon;

class Create extends Component
{
    public $employee_id;
    public $leave_type_id;
    public $start_date;
    public $end_date;
    public $reason;
    public $days_requested;

    public function mount()
    {
        // Initialize empty properties
        $this->days_requested = 0;
    }

    public function updated($propertyName)
    {
        // Calculate days when dates change
        if (in_array($propertyName, ['start_date', 'end_date'])) {
            $this->calculateDays();
        }
    }

    public function calculateDays()
    {
        if ($this->start_date && $this->end_date) {
            $start = Carbon::parse($this->start_date);
            $end = Carbon::parse($this->end_date);

            if ($end->greaterThanOrEqualTo($start)) {
                // Calculate business days (excluding weekends)
                $this->days_requested = $start->diffInDaysUsingTimestamps($end) + 1;
            }
        }
    }

    public function store()
    {
        $this->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string|max:1000',
            'days_requested' => 'required|numeric|min:0.5',
        ]);

        // Check if employee has sufficient leave balance
        $balance = LeaveBalance::where('employee_id', $this->employee_id)
            ->where('leave_type_id', $this->leave_type_id)
            ->where('year', now()->year)
            ->first();

        if (!$balance) {
            session()->flash('error', 'No leave balance record found for this employee and leave type.');
            return;
        }

        if ($balance->remaining_days < $this->days_requested) {
            session()->flash('error', 'Employee does not have sufficient leave balance. Available: ' . $balance->remaining_days . ' days.');
            return;
        }

        // Create leave request
        LeaveRequest::create([
            'employee_id' => $this->employee_id,
            'leave_type_id' => $this->leave_type_id,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'reason' => $this->reason,
            'days_requested' => $this->days_requested,
            'status' => 'pending',
        ]);

        session()->flash('success', 'Leave request created successfully.');
        return redirect()->route('leave-requests.index');
    }

    public function render()
    {
        return view('livewire.admin.leave-requests.create', [
            'employees' => Employee::inCompany()->orderBy('name')->get(),
            'leaveTypes' => LeaveType::inCompany()->where('is_active', true)->get(),
        ]);
    }
}
