<?php

namespace App\Livewire\Dashboard;

use App\Models\Attendance;
use Livewire\Attributes\On;
use Livewire\Component;

class AttendanceStats extends Component
{
    #[On('attendance-marked')]
    public function refreshStats()
    {
        // Simply triggers a re-render
    }

    public function render()
    {
        return view('livewire.dashboard.attendance-stats', [
            'count' => Attendance::where('day', today())->count()
        ]);
    }
}
