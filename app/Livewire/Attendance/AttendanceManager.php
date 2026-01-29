<?php

namespace App\Livewire\Attendance;

use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Component;

class AttendanceManager extends Component
{
    public $search = '';
    public $selectedUser = null;
    public $message = '';
    public $messageType = 'success';

    public function updatedSearch()
    {
        $this->selectedUser = null;
    }

    public function selectUser($userId)
    {
        $this->selectedUser = User::find($userId);
        $this->search = $this->selectedUser->name;
    }

    public function markAttendance()
    {
        if (!$this->selectedUser)
            return;

        $today = Carbon::today()->format('Y-m-d');

        // Check if already marked
        $exists = Attendance::where('user_id', $this->selectedUser->id)
            ->where('day', $today)
            ->exists();

        if ($exists) {
            $this->message = 'La asistencia de este usuario ya fue registrada hoy.';
            $this->messageType = 'warning';
        } else {
            Attendance::create([
                'user_id' => $this->selectedUser->id,
                'day' => $today,
            ]);

            $this->message = 'Asistencia registrada con éxito para ' . $this->selectedUser->name;
            $this->messageType = 'success';

            // Dispatch event to refresh stats in dashboard if needed
            $this->dispatch('attendance-marked');
        }

        $this->selectedUser = null;
        $this->search = '';
    }

    public function render()
    {
        $users = [];
        if (strlen($this->search) > 0 && !$this->selectedUser) {
            $users = User::where('name', 'like', '%' . $this->search . '%')
                ->orWhere('document', 'like', '%' . $this->search . '%')
                ->limit(5)->get();
        }

        return view('livewire.attendance.attendance-manager', [
            'users' => $users
        ]);
    }
}
