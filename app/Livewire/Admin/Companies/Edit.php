<?php

namespace App\Livewire\Admin\Companies;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Company;
use Illuminate\Support\Facades\Storage;

class Edit extends Component
{
    use WithFileUploads;
    public $company;
    public $logo;
    public function rules()
    {
        return [
            'company.name' => 'required|string|max:255|unique:companies,name,' . $this->company->id,
            'company.email' => 'required|email|max:255|unique:companies,email,' . $this->company->id,
            'company.website' => 'nullable|url|max:255',
            'company.is_active' => 'boolean',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
        ];
    }
    public function mount($id): void
    {
        $this->company = Company::find($id);
    }
    public function save(): void
    {
        $this->validate();
        if($this->logo){
            if($this->company->logo){Storage::disk('public')->delete($this->company->logo);}
            $this->company->logo = $this->logo->store('logos', 'public');
        }
        $this->company->save();
        session()->flash('success', 'Company edited successfully.');
        $this->redirectIntended(route('companies.index'));
    }

    public function render()
    {
        return view('livewire.admin.companies.edit');
    }
}
