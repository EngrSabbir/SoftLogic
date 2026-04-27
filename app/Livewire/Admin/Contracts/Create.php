<?php

namespace App\Livewire\Admin\Contracts;

use App\Models\Contract;
use App\Models\Employee;
use Livewire\Component;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class Create extends Component
{
    #[Validate('required|exists:employees,id')]
    public $employee_id = '';

    #[Validate('nullable|exists:designations,id')]
    public $designation_id = '';

    #[Validate('required|date')]
    public $start_date = '';

    #[Validate('nullable|date|after:start_date')]
    public $end_date = '';

    #[Validate('required|in:monthly,daily')]
    public $rate_type = 'monthly';

    #[Validate('required|numeric|min:0')]
    public $rate = '';

    public function updatedEmployeeId(): void
    {
        // Auto-populate designation_id from employee's designation
        if ($this->employee_id) {
            $employee = Employee::find($this->employee_id);
            if ($employee && $employee->designation_id) {
                $this->designation_id = $employee->designation_id;
            }
        }
    }

    public function save(): void
    {
        $user = Auth::user();
        if (!($user?->isSuperAdmin() || $user?->isAdmin() || $user?->isHrAdmin())) {
            abort(403);
        }

        $this->validate();

        $employee = Employee::find($this->employee_id);
        $companyId = $employee?->designation?->department?->company_id;

        if (!$user->isSuperAdmin() && !$user->belongsToCompanyId($companyId)) {
            abort(403);
        }

        // Ensure designation_id is set from employee if not explicitly set
        $designationId = $this->designation_id ?: Employee::find($this->employee_id)?->designation_id;

        Contract::create([
            'employee_id' => $this->employee_id,
            'designation_id' => $designationId,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'rate_type' => $this->rate_type,
            'rate' => $this->rate,
        ]);

        session()->flash('success', 'Contract created successfully.');
        $this->redirectIntended(route('contracts.index'));
    }

    public function render()
    {
        $employees = Employee::inCompany()->get();
        return view('livewire.admin.contracts.create', [
            'employees' => $employees,
        ]);
    }
}
