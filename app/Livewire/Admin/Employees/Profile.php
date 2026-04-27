<?php

namespace App\Livewire\Admin\Employees;

use App\Models\Employee;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Profile extends Component
{
    public $employee;
    public $name;
    public $email;
    public $phone;
    public $address;

    public function mount(): void
    {
        $user = Auth::user();

        // Get the employee record for the current user
        $this->employee = Employee::where('email', $user->email)->first();

        if (!$this->employee) {
            session()->flash('error', 'Employee record not found.');
            return;
        }

        // Pre-fill form with employee data
        $this->name = $this->employee->name;
        $this->email = $this->employee->email;
        $this->phone = $this->employee->phone;
        $this->address = $this->employee->address;
    }

    public function updateProfile(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        if (!$this->employee) {
            session()->flash('error', 'Employee record not found.');
            return;
        }

        // Update only allowed fields for employee
        $this->employee->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
        ]);

        session()->flash('success', 'Profile updated successfully.');
    }

    public function render()
    {
        return view('livewire.admin.employees.profile');
    }
}
