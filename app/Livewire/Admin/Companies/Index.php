<?php

namespace App\Livewire\Admin\Companies;

use Livewire\Component;
use App\Models\Company;
use Illuminate\Support\Facades\Storage;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    #[On('deleteCompany')]
    public function delete($id): void
    {
        if (! Auth::user()?->isSuperAdmin()) {
            abort(403, 'Only Super Admins can delete companies.');
        }

        $company = Company::find($id);
        if($company->logo){
            Storage::disk('public')->delete($company->logo);
        }
        $company->delete();
        session()->flash('success', 'Company deleted successfully.');
    }

    #[On('toggleCompanyStatus')]
    public function toggleStatus($id): void
    {
        if (! Auth::user()?->isSuperAdmin()) {
            abort(403, 'Only Super Admins can change company status.');
        }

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
            'companies' => (
                Auth::user()?->isSuperAdmin()
                    ? Company::query()
                    : Company::whereHas('users', function ($q) { $q->where('users.id', Auth::id()); })
            )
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
