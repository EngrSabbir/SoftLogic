<?php

namespace App\Livewire\Admin\LeaveRequests;

use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use App\Models\LeaveRequest;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $filter = 'all'; // all, pending, approved, rejected

    public function render()
    {
        $query = LeaveRequest::inCompany()->with(['employee', 'leaveType']);

        if ($this->filter === 'pending') {
            $query->pending();
        } elseif ($this->filter === 'approved') {
            $query->approved();
        } elseif ($this->filter === 'rejected') {
            $query->rejected();
        }

        return view('livewire.admin.leave-requests.index', [
            'requests' => $query->orderBy('created_at', 'desc')->paginate(10),
        ]);
    }
}
