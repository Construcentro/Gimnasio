<?php

namespace App\Livewire\Routines;

use App\Models\Routine;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Show extends Component
{
    public Routine $routine;

    public function mount(Routine $routine)
    {
        $this->routine = $routine;
    }

    public function render()
    {
        return view('livewire.routines.show')
            ->layout(auth()->check() ? 'layouts.app' : 'layouts.guest');
    }
}
