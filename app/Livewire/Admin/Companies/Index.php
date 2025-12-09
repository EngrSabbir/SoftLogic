<?php

namespace App\Livewire\Admin\Companies;

use Livewire\Component;
use App\Models\Company;
use Illuminate\Support\Facades\Storage;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    protected $listeners = [
        'deleteCompany' => 'delete',
        'toggleCompanyStatus' => 'toggleStatus',
    ];
    public function delete($id): void
    {
        $company = Company::find($id);
        if($company->logo){
            Storage::disk('public')->delete($company->logo);
        }
        $company->delete();
        session()->flash('success', 'Company deleted successfully.');
    }

    public function toggleStatus($id): void
    {
        $company = Company::find($id);
        if (! $company) {
            return;
        }

        $company->is_active = ! $company->is_active;
        $company->save();

        session()->flash('success', 'Company status updated.');
    }
    public function render()
    {
        return view('livewire.admin.companies.index', [
            'companies' => Company::query()
                ->withCount([
                    'departments as employees_count' => function ($query) {
                        $query->join('designations', 'designations.department_id', '=', 'departments.id')
                            ->join('employees', 'employees.designation_id', '=', 'designations.id');
                    },
                ])
                ->latest()
                ->paginate(10),
        ]);
    }
}
