<?php

namespace App\Livewire\Admin\Shifts\Templates;

use App\Models\ShiftTemplate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    #[Validate('nullable|string')]
    public $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function templates()
    {
        $query = ShiftTemplate::query();

        if (!auth()->user()->isSuperAdmin()) {
            $query->inCompany();
        }

        if ($this->search) {
            $query->where('name', 'like', "%{$this->search}%");
        }

        return $query->with(['department', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
    }

    public function delete($id): void
    {
        $template = ShiftTemplate::findOrFail($id);

        // Authorization check
        if (!auth()->user()->isSuperAdmin() && !auth()->user()->belongsToCompanyId($template->company_id)) {
            abort(403, 'Unauthorized');
        }

        $template->delete();
        session()->flash('success', 'Template deleted successfully.');
    }

    public function render()
    {
        return view('livewire.admin.shifts.templates.index', [
            'templates' => $this->templates,
        ]);
    }
}
