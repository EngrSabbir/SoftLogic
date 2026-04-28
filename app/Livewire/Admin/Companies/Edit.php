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
    public $name = '';
    public $email = '';
    public $website = '';
    public $logo;
    public $is_active = true;

    public function rules()
    {
        return [
            'name' => 'required|string|max:255|unique:companies,name,' . $this->company->id,
            'email' => 'required|email|max:255|unique:companies,email,' . $this->company->id,
            'website' => 'nullable|url|max:255',
            'is_active' => 'required|boolean',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
        ];
    }

    public function mount($id): void
    {
        $this->company = Company::find($id);
        $this->name = $this->company->name;
        $this->email = $this->company->email;
        $this->website = $this->company->website;
        $this->is_active = $this->company->is_active;
    }

    public function save(): void
    {
        $this->validate();

        if($this->logo){
            if($this->company->logo){Storage::disk('public')->delete($this->company->logo);}
            $this->company->logo = $this->logo->store('logos', 'public');
        }

        $this->company->update([
            'name' => $this->name,
            'email' => $this->email,
            'website' => $this->website,
            'is_active' => $this->is_active,
        ]);

        session()->flash('success', 'Company edited successfully.');
        $this->redirectIntended(route('companies.index'));
    }

    public function render()
    {
        return view('livewire.admin.companies.edit');
    }
}
