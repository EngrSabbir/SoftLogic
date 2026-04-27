<?php

namespace App\Livewire\Admin\Employee;

use App\Models\Employee;
use App\Models\CheckInOut;
use Livewire\Component;
use Livewire\Attributes\Layout;

class Dashboard extends Component
{
    public $employee;
    public $todayCheckInOut;
    public $isCheckedIn = false;
    public $checkInTime;
    public $checkOutTime;
    public $hoursWorked;

    #[Layout('components.layouts.app')]
    public function mount()
    {
        $user = auth()->user();

        // Get employee record by email
        $this->employee = Employee::where('email', $user->email)->first();

        if (!$this->employee) {
            // Try alternative: find by user ID if we add user_id to employees
            // For now, return a message instead of 404
            $this->employee = null;
            return;
        }

        $this->loadTodayCheckInOut();
    }

    public function loadTodayCheckInOut()
    {
        $this->todayCheckInOut = CheckInOut::where('employee_id', $this->employee->id)
            ->whereDate('work_date', now())
            ->first();

        if ($this->todayCheckInOut) {
            $this->checkInTime = $this->todayCheckInOut->check_in_time;
            $this->checkOutTime = $this->todayCheckInOut->check_out_time;
            $this->hoursWorked = $this->todayCheckInOut->hours_worked;
            $this->isCheckedIn = $this->todayCheckInOut->status !== 'checked_out';
        }
    }

    public function checkIn()
    {
        if ($this->isCheckedIn) {
            $this->dispatch('notify', type: 'warning', message: 'Already checked in today!');
            return;
        }

        $this->todayCheckInOut = CheckInOut::firstOrCreate(
            [
                'employee_id' => $this->employee->id,
                'work_date' => now()->format('Y-m-d'),
            ],
            [
                'check_in_time' => now(),
                'status' => 'checked_in',
            ]
        );

        if ($this->todayCheckInOut->check_in_time === null) {
            $this->todayCheckInOut->update([
                'check_in_time' => now(),
                'status' => 'checked_in',
            ]);
        }

        $this->loadTodayCheckInOut();
        $this->dispatch('notify', type: 'success', message: 'Checked in successfully!');
    }

    public function checkOut()
    {
        if (!$this->isCheckedIn) {
            $this->dispatch('notify', type: 'warning', message: 'You have not checked in yet!');
            return;
        }

        if (!$this->todayCheckInOut) {
            $this->dispatch('notify', type: 'error', message: 'No check-in record found');
            return;
        }

        $this->todayCheckInOut->update([
            'check_out_time' => now(),
            'status' => 'checked_out',
        ]);

        // Calculate hours worked
        $this->todayCheckInOut->calculateHours();

        $this->loadTodayCheckInOut();
        $this->dispatch('notify', type: 'success', message: 'Checked out successfully!');
    }

    public function render()
    {
        return view('livewire.admin.employee.dashboard', [
            'employee' => $this->employee,
            'todayCheckInOut' => $this->todayCheckInOut,
            'isCheckedIn' => $this->isCheckedIn,
        ]);
    }
}

