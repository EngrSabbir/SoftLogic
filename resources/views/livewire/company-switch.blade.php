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
        session(['company_id' => $id]);
        // Redirect to dashboard so the app refreshes with the new context
        $this->redirectRoute('dashboard', navigate: true);
    }

}; ?>

<div>
    <flux:menu.item
        wire:click="selectCompany({{ $company->id }})"
        :current="session('company_id') === $company->id">
        {{ $company->name }}
    </flux:menu.item>

</div>
