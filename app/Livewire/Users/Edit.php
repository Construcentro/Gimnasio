<?php

namespace App\Livewire\Users;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Edit extends Component
{
    public User $user;
    public $name, $email, $document, $phone, $status, $role, $password;
    public $weight, $height, $birth_date, $emergency_contact, $emergency_phone, $medical_conditions, $gender;
    public $isRestricted = false;

    public function mount(User $user)
    {
        $this->user = $user;
        $this->isRestricted = in_array(auth()->user()->role, ['admin', 'instructor']);

        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->document = $this->user->document;
        $this->phone = $this->user->phone;
        $this->status = $this->user->status;
        $this->role = $this->user->role;
        $this->weight = $this->user->weight;
        $this->height = $this->user->height;
        $this->birth_date = $this->user->birth_date?->format('Y-m-d');
        $this->emergency_contact = $this->user->emergency_contact;
        $this->emergency_phone = $this->user->emergency_phone;
        $this->medical_conditions = $this->user->medical_conditions;
        $this->gender = $this->user->gender;
    }

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($this->user->id)],
            'document' => ['nullable', 'string', Rule::unique('users', 'document')->ignore($this->user->id)],
            'phone' => 'nullable|string',
            'status' => 'required|in:active,inactive,overdue',
            'role' => 'required|in:admin,user,instructor',
            'password' => 'nullable|min:8',
            'weight' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'birth_date' => 'nullable|date',
            'emergency_contact' => 'nullable|string|max:255',
            'emergency_phone' => 'nullable|string|max:255',
            'medical_conditions' => 'nullable|string',
            'gender' => 'nullable|string|max:50',
        ];
    }

    public function save()
    {
        $this->validate();

        if ($this->isRestricted) {
            $data = [
                'weight' => $this->weight,
                'height' => $this->height,
                'role' => $this->role,
            ];
        } else {
            $data = [
                'name' => $this->name,
                'email' => $this->email,
                'document' => $this->document,
                'phone' => $this->phone,
                'status' => $this->status,
                'role' => $this->role,
                'weight' => $this->weight,
                'height' => $this->height,
                'birth_date' => $this->birth_date,
                'emergency_contact' => $this->emergency_contact,
                'emergency_phone' => $this->emergency_phone,
                'medical_conditions' => $this->medical_conditions,
                'gender' => $this->gender,
            ];

            if ($this->password) {
                $data['password'] = Hash::make($this->password);
            }
        }

        $this->user->update($data);

        if(Auth()->user()->role === 'admin') {
            return redirect()->route('admin.users.edit', $this->user->slug)->with('success', 'Usuario actualizado exitosamente.');
        }
        return redirect()->route('profile.edit')->with('success','Usuario actualizado exitosamente.');
    }

    public function render()
    {
        return view('livewire.users.edit');
    }
}
