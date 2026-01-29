<?php

namespace App\Livewire\Routines;

use App\Models\Routine;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class Index extends Component
{
    use WithPagination;

    public $search = '';

    public function delete($id)
    {
        Routine::find($id)->delete();
        session()->flash('message', 'Rutina eliminada correctamente.');
    }

    public function render()
    {
        $routines = Routine::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('goal', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.routines.index', [
            'routines' => $routines
        ]);
    }
}
