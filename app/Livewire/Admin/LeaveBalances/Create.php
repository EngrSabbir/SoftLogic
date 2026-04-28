<?php

namespace App\Livewire\Admin\LeaveBalances;

use Livewire\Component;
use App\Models\Employee;
use App\Models\LeaveType;
use App\Models\LeaveBalance;
use Illuminate\Support\Facades\Auth;

class Create extends Component
{
    public $employee_id;
    public $leave_type_id;
    public $year;
    public $total_entitlement;
    public $employees = [];
    public $leaveTypes = [];
    public $existingBalance = null;

    public function mount()
    {
        $user = Auth::user();
        if (!$user->isHrAdmin()) {
            session()->flash('error', 'Only HR Admin can create leave balances.');
            return redirect()->route('leave-balances.index');
        }

        $this->year = now()->year;
        $this->loadEmployeesAndLeaveTypes();
    }

    public function loadEmployeesAndLeaveTypes()
    {
        $this->employees = Employee::inCompany()->with('designation')->get();
        $this->leaveTypes = LeaveType::inCompany()->get();
    }

    public function updatedEmployeeId()
    {
        $this->checkExistingBalance();
    }

    public function updatedLeaveTypeId()
    {
        $this->checkExistingBalance();
    }

    public function updatedYear()
    {
        $this->checkExistingBalance();
    }

    public function checkExistingBalance()
    {
        if ($this->employee_id && $this->leave_type_id) {
            $this->existingBalance = LeaveBalance::where('employee_id', $this->employee_id)
                ->where('leave_type_id', $this->leave_type_id)
                ->where('year', $this->year)
                ->first();

            // Pre-fill entitlement if already exists
            if ($this->existingBalance) {
                $this->total_entitlement = $this->existingBalance->total_entitlement;
            }
        }
    }

    public function submit()
    {
        $this->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'year' => 'required|numeric|min:' . (now()->year - 5) . '|max:' . (now()->year + 5),
            'total_entitlement' => 'required|numeric|min:0|max:999',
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

        // Check if balance already exists
        $existingBalance = LeaveBalance::where('employee_id', $this->employee_id)
            ->where('leave_type_id', $this->leave_type_id)
            ->where('year', $this->year)
            ->first();

        if ($existingBalance) {
            // Update existing balance
            $existingBalance->update([
                'total_entitlement' => $this->total_entitlement,
                'remaining_days' => $this->total_entitlement - $existingBalance->used_days,
            ]);
            session()->flash('success', 'Leave balance updated successfully!');
        } else {
            // Create new balance
            LeaveBalance::create([
                'employee_id' => $this->employee_id,
                'leave_type_id' => $this->leave_type_id,
                'year' => $this->year,
                'total_entitlement' => $this->total_entitlement,
                'used_days' => 0,
                'remaining_days' => $this->total_entitlement,
            ]);
            session()->flash('success', 'Leave balance created successfully!');
        }

        return redirect()->route('leave-balances.index');
    }

    public function render()
    {
        return view('livewire.admin.leave-balances.create');
    }
}
