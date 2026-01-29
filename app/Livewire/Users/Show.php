<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Show extends Component
{
    public User $user;
    public $payments;

    public function mount(User $user)
    {
        $this->user = $user;
        $this->payments = $this->user->payments()->latest()->get();
    }

    public function toggleStatus()
    {
        // Manual override for status
        if ($this->user->status === 'active') {
            $this->user->update(['status' => 'inactive']);
        } else {
            $this->user->update(['status' => 'active']);
        }
        $this->user->refresh();
    }

    public function render()
    {
        return view('livewire.users.show');
    }
}
