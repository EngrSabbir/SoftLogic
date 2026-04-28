<?php

namespace App\Livewire\Admin\LeaveRequests;

use Livewire\Component;
use App\Models\Employee;
use App\Models\LeaveType;
use App\Models\LeaveRequest;
use App\Models\LeaveBalance;
use Illuminate\Support\Facades\Auth;

class Create extends Component
{
    public $employee_id;
    public $leave_type_id;
    public $start_date;
    public $end_date;
    public $reason;
    public $days_requested;
    public $employee;
    public $availableBalance;
    public $isAdmin = false;
    public $employees = [];

    public function mount()
    {
        $user = Auth::user();
        $this->isAdmin = $user->isHrAdmin();

        if ($this->isAdmin) {
            // Admins can select any employee from their company
            $this->employees = Employee::inCompany()->get();
        } else {
            // Regular employees: Show all employees but they can only select themselves
            $this->employees = Employee::inCompany()->get();

            // Try to auto-select their own employee record by email
            $employeeByEmail = Employee::where('email', $user->email)
                ->inCompany()
                ->first();

            if ($employeeByEmail) {
                $this->employee_id = $employeeByEmail->id;
                $this->employee = $employeeByEmail;
            }
        }
    }

    public function updatedLeaveTypeId()
    {
        $this->calculateBalance();
    }

    public function updatedStartDate()
    {
        $this->calculateDays();
    }

    public function updatedEndDate()
    {
        $this->calculateDays();
    }

    public function updatedEmployeeId()
    {
        $this->calculateBalance();
        // Load employee info if changed
        if ($this->employee_id) {
            $this->employee = Employee::find($this->employee_id);
        }
    }

    public function calculateDays()
    {
        if ($this->start_date && $this->end_date) {
            $start = \Carbon\Carbon::parse($this->start_date);
            $end = \Carbon\Carbon::parse($this->end_date);

            if ($start <= $end) {
                $this->days_requested = $end->diffInDays($start) + 1;
            } else {
                $this->days_requested = 0;
            }
        }
    }

    public function calculateBalance()
    {
        if ($this->employee_id && $this->leave_type_id) {
            $balance = LeaveBalance::where('employee_id', $this->employee_id)
                ->where('leave_type_id', $this->leave_type_id)
                ->where('year', now()->year)
                ->first();

            $this->availableBalance = $balance ? $balance->remaining_days : 0;
        }
    }

    public function submit()
    {
        $user = Auth::user();

        // Security: Non-admins can only submit for themselves
        if (!$user->isHrAdmin()) {
            // Get current user's employee record
            $userEmployee = Employee::where('email', $user->email)
                ->inCompany()
                ->first();

            // If email lookup fails, try to find any employee associated with this user
            if (!$userEmployee && count($this->employees) == 1) {
                $userEmployee = $this->employees[0];
            }

            // Verify the selected employee matches the user's employee record
            if (!$userEmployee || $this->employee_id != $userEmployee->id) {
                session()->flash('error', 'You can only submit leave requests for yourself.');
                return;
            }
        }

        $this->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|min:10',
            'days_requested' => 'required|numeric|min:1',
        ]);

        // Verify employee belongs to current company
        $employee = Employee::where('id', $this->employee_id)->inCompany()->first();
        if (!$employee) {
            session()->flash('error', 'Invalid employee for this company.');
            return;
        }

        // Verify leave type belongs to current company
        $leaveType = LeaveType::where('id', $this->leave_type_id)->inCompany()->first();
        if (!$leaveType) {
            session()->flash('error', 'Invalid leave type for this company.');
            return;
        }

        // Check if employee has enough balance
        $balance = LeaveBalance::where('employee_id', $this->employee_id)
            ->where('leave_type_id', $this->leave_type_id)
            ->where('year', now()->year)
            ->first();

        if (!$balance || $balance->remaining_days < $this->days_requested) {
            session()->flash('error', 'Employee does not have enough leave balance.');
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

        session()->flash('success', 'Leave request submitted successfully!');
        return redirect()->route('leave-requests.index');
    }

    public function render()
    {
        return view('livewire.admin.leave-requests.create', [
            'leaveTypes' => LeaveType::inCompany()->get(),
        ]);
    }
}
