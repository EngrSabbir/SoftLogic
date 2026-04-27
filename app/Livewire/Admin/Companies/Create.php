<?php

namespace App\Livewire\Admin\Companies;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;

class Create extends Component
{
    use WithFileUploads;

    public $name = '';
    public $email = '';
    public $website = '';
    public $logo = null;
    public $is_active = true;

    public function rules()
    {
        return [
            'name' => 'required|string|max:255|unique:companies,name',
            'email' => 'required|email|max:255|unique:companies,email',
            'website' => 'nullable|url|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            'is_active' => 'required|boolean',
        ];
    }

    public function mount(): void
    {
        $this->is_active = true;

        if (! Auth::user()?->isSuperAdmin()) {
            abort(403, 'Only Super Admins can create companies.');
        }
    }

    public function save(): void
    {
        if (! Auth::user()?->isSuperAdmin()) {
            abort(403, 'Only Super Admins can create companies.');
        }

        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'website' => $this->website,
            'is_active' => $this->is_active,
        ];

        if ($this->logo) {
            $data['logo'] = $this->logo->store('logos', 'public');
        }

        Company::create($data);

        session()->flash('success', 'Company created successfully!');
        $this->redirectRoute('companies.index');
    }

    public function render()
    {
        return view('livewire.admin.companies.create');
    }
}
