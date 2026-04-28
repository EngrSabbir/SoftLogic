<?php

namespace App\Livewire\Admin\LeaveRequests;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\LeaveBalance;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\Layout;

class Create extends Component
{
    public $employee_id;
    public $leave_type_id;
    public $start_date;
    public $end_date;
    public $reason = '';
    public $days_requested = 0;

    public $employee;
    public $leaveTypes = [];
    public $leaveBalances = [];
    public $selectedLeaveType;

    #[Layout('components.layouts.app')]
    public function mount()
    {
        $user = auth()->user();

        // Get employee record by email
        $this->employee = Employee::where('email', $user->email)->first();

        if (!$this->employee) {
            return redirect()->route('employee.dashboard')->with('error', 'Employee record not found');
        }

        $this->employee_id = $this->employee->id;
        $this->loadLeaveTypes();
        $this->loadLeaveBalances();
    }

    public function loadLeaveTypes()
    {
        $this->leaveTypes = LeaveType::where('company_id', $this->employee->department->company_id)
            ->where('is_active', true)
            ->get();
    }

    public function loadLeaveBalances()
    {
        if (!$this->employee) {
            return;
        }

        $this->leaveBalances = LeaveBalance::where('employee_id', $this->employee->id)
            ->where('year', now()->year)
            ->with('leaveType')
            ->get()
            ->keyBy('leave_type_id');
    }

    public function updatedStartDate()
    {
        $this->calculateDays();
    }

    public function updatedEndDate()
    {
        $this->calculateDays();
    }

    public function calculateDays()
    {
        if ($this->start_date && $this->end_date) {
            $start = Carbon::parse($this->start_date);
            $end = Carbon::parse($this->end_date);

            if ($start <= $end) {
                // Count only business days (Monday to Friday)
                $days = 0;
                for ($date = $start; $date <= $end; $date->addDay()) {
                    if ($date->isWeekday()) {
                        $days++;
                    }
                }
                $this->days_requested = $days;
            }
        }
    }

    public function submit()
    {
        $this->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|min:10',
            'days_requested' => 'required|numeric|min:0.5',
        ]);

        // Check if leave balance is sufficient
        $balance = $this->leaveBalances[$this->leave_type_id] ?? null;

        if (!$balance || $balance->remaining_days < $this->days_requested) {
            $this->dispatch('notify', type: 'error', message: 'Insufficient leave balance');
            return;
        }

        // Check for overlapping leave requests
        $overlapping = LeaveRequest::where('employee_id', $this->employee_id)
            ->where('leave_type_id', $this->leave_type_id)
            ->whereIn('status', ['pending', 'approved'])
            ->where(function ($q) {
                $q->whereBetween('start_date', [$this->start_date, $this->end_date])
                  ->orWhereBetween('end_date', [$this->start_date, $this->end_date])
                  ->orWhere(function ($subQ) {
                      $subQ->where('start_date', '<=', $this->start_date)
                           ->where('end_date', '>=', $this->end_date);
                  });
            })
            ->first();

        if ($overlapping) {
            $this->dispatch('notify', type: 'error', message: 'You already have an overlapping leave request');
            return;
        }

        // Create the leave request
        LeaveRequest::create([
            'employee_id' => $this->employee_id,
            'leave_type_id' => $this->leave_type_id,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'reason' => $this->reason,
            'days_requested' => $this->days_requested,
            'status' => 'pending',
        ]);

        $this->dispatch('notify', type: 'success', message: 'Leave request submitted successfully');
        redirect()->route('leave-requests.index');
    }

    public function render()
    {
        return view('livewire.admin.leave-requests.create', [
            'employee' => $this->employee,
            'leaveTypes' => $this->leaveTypes,
            'leaveBalances' => $this->leaveBalances,
        ]);
    }
}
