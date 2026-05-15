<?php

namespace App\Livewire\Admin\Attendances;

use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use App\Models\CheckInOut;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $searchDate = '';
    public $searchEmployee = '';

    public function render()
    {
        $user = auth()->user();

        $query = CheckInOut::with('employee');

        // If employee, only show their attendance
        if ($user->role === 'employee') {
            $employee = $user->employee;
            if ($employee) {
                $query->where('employee_id', $employee->id);
            }
        }

        // Filter by date
        if ($this->searchDate) {
            $query->whereDate('work_date', $this->searchDate);
        }

        // Filter by employee name
        if ($this->searchEmployee) {
            $query->whereHas('employee', function ($q) {
                $q->where('name', 'like', '%' . $this->searchEmployee . '%');
            });
        }

        return view('livewire.admin.attendances.index', [
            'attendances' => $query->orderBy('work_date', 'desc')->paginate(15),
        ]);
    }
}
