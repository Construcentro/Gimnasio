<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $selectedUser = null;
    public $showPreviewModal = false;

    public function selectUser($userId)
    {
        $this->selectedUser = User::find($userId);
        $this->showPreviewModal = true;
    }

    public function closePreview()
    {
        $this->showPreviewModal = false;
        $this->selectedUser = null;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedStatusFilter()
    {
        $this->resetPage();
    }

    public $showAttendanceModal = false;
    public $attendanceUser = null;
    public $attendanceMessage = '';
    public $canMarkAttendance = true;

    public function confirmAttendance($id)
    {
        $this->attendanceUser = User::find($id);

        $today = \Carbon\Carbon::today()->format('Y-m-d');
        $exists = \App\Models\Attendance::where('user_id', $id)
            ->where('day', $today)
            ->exists();

        if ($exists) {
            $this->attendanceMessage = 'Este usuario ya registró su asistencia el día de hoy.';
            $this->canMarkAttendance = false;
        } else {
            $this->attendanceMessage = '¿Deseas registrar la entrada de este usuario?';
            $this->canMarkAttendance = true;
        }

        $this->showAttendanceModal = true;
    }

    public function markAttendance()
    {
        if ($this->attendanceUser && $this->canMarkAttendance) {
            \App\Models\Attendance::create([
                'user_id' => $this->attendanceUser->id,
                'day' => \Carbon\Carbon::today(),
            ]);

            session()->flash('success', 'Asistencia registrada para ' . $this->attendanceUser->name);
        }

        $this->closeAttendanceModal();
    }

    public function closeAttendanceModal()
    {
        $this->showAttendanceModal = false;
        $this->attendanceUser = null;
    }

    public function delete($id)
    {
        // Add authorization check here
        User::find($id)->delete();
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhere('document', 'like', '%' . $this->search . '%');
            })
            ->when($this->statusFilter, function ($query) {
                if ($this->statusFilter === 'overdue') {
                    $query->where('status', 'active')
                        ->whereNotNull('expiration_date')
                        ->where('expiration_date', '<', now());
                } elseif ($this->statusFilter === 'active') {
                    $query->where('status', 'active')
                        ->where(function ($q) {
                            $q->whereNull('expiration_date')
                                ->orWhere('expiration_date', '>=', now());
                        });
                } else {
                    $query->where('status', $this->statusFilter);
                }
            })
            ->latest()
            ->paginate(10);

        return view('livewire.users.index', [
            'users' => $users
        ]);
    }
}
