<?php

use Illuminate\Support\Facades\URL;
use Livewire\Volt\Component;

new class extends Component {
    public $company;

    public function mount($company): void
    {
        $this->company = $company;
    }

    public function selectCompany($id): void
    {
        // Only allow Super Admin to switch companies
        if (auth()->user()->role !== 'super_admin') {
            session()->flash('error', 'Only Super Admin can switch companies.');
            return;
        }

        session(['company_id' => $id]);
        // Redirect to dashboard so the app refreshes with the new context
        $this->redirectRoute('dashboard', navigate: true);
    }

}; ?>

<div>
    @if(auth()->user()->role === 'super_admin')
    <flux:menu.item
        wire:click="selectCompany({{ $company->id }})"
        :current="session('company_id') === $company->id">
        {{ $company->name }}
    </flux:menu.item>
    @endif
</div>
