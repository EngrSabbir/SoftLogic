<?php

namespace App\Livewire\Admin\Companies;

use Livewire\Component;
use App\Models\Company;
use App\Models\Employee;

class Show extends Component
{
    public $company_id;
    public $company_name;
    public $company_email;
    public $company_website;
    public $company_logo;
    public $company_is_active;
    public $company_created_at;
    public $departments_count;
    public $users_count;
    public $employees_count;

    public function mount(): void
    {
        $companyId = session('company_id');
        $company = Company::find($companyId);

        if (!$company) {
            abort(404, 'Company not found');
        }

        $this->company_id = $company->id;
        $this->company_name = $company->name;
        $this->company_email = $company->email;
        $this->company_website = $company->website;
        $this->company_logo = $company->logo_url;
        $this->company_is_active = $company->is_active;
        $this->company_created_at = $company->created_at;
        $this->departments_count = $company->departments()->count();
        $this->users_count = $company->users()->count();
        $this->employees_count = Employee::whereHas('department', function($q) use ($companyId) {
            $q->where('company_id', $companyId);
        })->count();
    }

    public function render()
    {
        return view('livewire.admin.companies.show');
    }
}


