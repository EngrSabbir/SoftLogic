<?php

namespace App\Livewire\Admin\Shifts;

use App\Models\Shift;
use App\Models\Department;
use Illuminate\Support\Collection;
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

    #[Validate('nullable|integer')]
    public $department_id = '';

    #[Validate('nullable|date')]
    public $date_from = '';

    #[Validate('nullable|date')]
    public $date_to = '';

    #[Validate('nullable|string')]
    public $status = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedDepartmentId(): void
    {
        $this->resetPage();
    }

    public function updatedDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatedDateTo(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function shifts()
    {
        $query = Shift::query();

        // Apply company filter
        if (!auth()->user()->isSuperAdmin()) {
            $query->inCompany();
        }

        // Search by employee name
        if ($this->search) {
            $query->whereHas('employee', function ($q) {
                $q->where('name', 'like', "%{$this->search}%");
            });
        }

        // Filter by department
        if ($this->department_id) {
            $query->where('department_id', $this->department_id);
        }

        // Filter by date range
        if ($this->date_from) {
            $query->where('shift_date', '>=', $this->date_from);
        }

        if ($this->date_to) {
            $query->where('shift_date', '<=', $this->date_to);
        }

        // Filter by status
        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query->with(['employee', 'department', 'createdBy'])
            ->orderBy('shift_date', 'desc')
            ->paginate(15);
    }

    #[Computed]
    public function departments()
    {
        $query = Department::query();

        if (!auth()->user()->isSuperAdmin()) {
            $query->inCompany();
        }

        return $query->pluck('name', 'id');
    }

    public function delete($id): void
    {
        $shift = Shift::findOrFail($id);

        // Authorization check
        if (!auth()->user()->isSuperAdmin() && auth()->user()->id !== $shift->created_by) {
            abort(403, 'Unauthorized');
        }

        // Cannot delete locked or past shifts (HR Admin only)
        if ($shift->status === 'locked' || $shift->isPastAttribute) {
            session()->flash('error', 'Cannot delete locked or past shifts');
            return;
        }

        $shift->delete();
        session()->flash('success', 'Shift deleted successfully.');
    }

    public function publish($id): void
    {
        $shift = Shift::findOrFail($id);

        // Authorization check
        if (!$this->canManageShift($shift)) {
            abort(403, 'Unauthorized');
        }

        if ($shift->status === 'draft') {
            $shift->update(['status' => 'published']);
            session()->flash('success', 'Shift published successfully.');
        }
    }

    public function duplicate($id): void
    {
        $shift = Shift::findOrFail($id);

        // Authorization check
        if (!$this->canManageShift($shift)) {
            abort(403, 'Unauthorized');
        }

        $newShift = $shift->replicate();
        $newShift->status = 'draft';
        $newShift->created_by = auth()->id();
        $newShift->save();

        session()->flash('success', 'Shift duplicated successfully.');
    }

    private function canManageShift($shift): bool
    {
        if (auth()->user()->isSuperAdmin() || auth()->user()->isHrAdmin() || auth()->user()->isAdmin()) {
            return !auth()->user()->isSuperAdmin()
                ? auth()->user()->belongsToCompanyId($shift->company_id)
                : true;
        }

        // Department manager check
        if ($shift->department->manager_id === auth()->user()->id) {
            return true;
        }

        return false;
    }

    public function render()
    {
        return view('livewire.admin.shifts.index', [
            'shifts' => $this->shifts,
            'departments' => $this->departments,
        ]);
    }
}
