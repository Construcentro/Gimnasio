<?php

namespace App\Livewire\Users;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Create extends Component
{
    public $name;
    public $email;
    public $document;
    public $phone;
    public $status = 'active';
    public $role = 'user';
    public $password;
    public $weight;
    public $height;
    public $birth_date;
    public $emergency_contact;
    public $emergency_phone;
    public $medical_conditions;
    public $gender;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'document' => 'nullable|string|unique:users,document',
        'phone' => 'nullable|string',
        'status' => 'required|in:active,inactive,overdue',
        'role' => 'required|in:admin,user,instructor',
        'password' => 'required|min:8',
        'weight' => 'nullable|numeric|min:0',
        'height' => 'nullable|numeric|min:0',
        'birth_date' => 'nullable|date',
        'emergency_contact' => 'nullable|string|max:255',
        'emergency_phone' => 'nullable|string|max:255',
        'medical_conditions' => 'nullable|string',
        'gender' => 'nullable|string|max:50',
    ];

    public function save()
    {
        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'document' => $this->document,
            'phone' => $this->phone,
            'status' => $this->status,
            'role' => $this->role,
            'password' => Hash::make($this->password),
            'weight' => $this->weight,
            'height' => $this->height,
            'birth_date' => $this->birth_date,
            'emergency_contact' => $this->emergency_contact,
            'emergency_phone' => $this->emergency_phone,
            'medical_conditions' => $this->medical_conditions,
            'gender' => $this->gender,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Usuario creado exitosamente.');
    }

    public function render()
    {
        return view('livewire.users.create');
    }
}
