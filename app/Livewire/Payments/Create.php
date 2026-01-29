<?php

namespace App\Livewire\Payments;

use App\Models\Payment;
use App\Models\User;
use App\Services\PaymentService;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
class Create extends Component
{
    use WithFileUploads;

    public $searchUser = '';
    public $selectedUserId, $amount;
    public $paymentMethod = 'cash'; // cash, transfer
    public $planType = 'monthly'; // daily, weekly, biweekly, monthly
    public $customDays, $startDate, $endDate;
    public $proofFile, $notes;

    public function mount()
    {
        $this->startDate = Carbon::today()->format('Y-m-d');
        $this->calculate();
    }

    public function updatedPlanType()
    {
        $this->calculate();
    }
    public function updatedCustomDays()
    {
        $this->calculate();
    }
    public function updatedStartDate()
    {
        $this->calculate();
    }

    public function calculate(PaymentService $service = null)
    {
        $service = $service ?? new PaymentService();

        $this->amount = $service->calculateCost($this->planType, $this->customDays);

        $start = Carbon::parse($this->startDate);
        $this->endDate = $service->calculateEndDate($start, $this->planType, $this->customDays)->format('Y-m-d');
    }

    public function selectUser($id)
    {
        $this->selectedUserId = $id;
        $this->searchUser = User::find($id)->name;
    }

    public function save(PaymentService $service)
    {
        $this->validate([
            'selectedUserId' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'startDate' => 'required|date',
            'endDate' => 'required|date|after_or_equal:startDate',
            'paymentMethod' => 'required',
        ]);

        $filePath = $this->proofFile ? $this->proofFile->store('payments', 'public') : null;

        $days = $service->getDaysCount($this->planType, $this->customDays);

        Payment::create([
            'user_id' => $this->selectedUserId,
            'amount' => $this->amount,
            'payment_method' => $this->paymentMethod,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'days_purchased' => $days,
            'proof_file' => $filePath,
            'notes' => $this->notes,
        ]);

        // Update User
        $user = User::find($this->selectedUserId);

        // Logic: If user is already active and not expired, extend? 
        // Or just set new expiration from start date?
        // Prompt implies "Al renovar... se suman nuevos días".
        // Let's assume we extend from current expiration if it's in the future, else from today.

        $currentExpiration = $user->expiration_date ? Carbon::parse($user->expiration_date) : Carbon::today()->subDay();

        if ($currentExpiration->isFuture()) {
            $newExpiration = $currentExpiration->addDays($days);
        } else {
            $newExpiration = Carbon::parse($this->startDate)->addDays($days);
        }

        $user->update([
            'status' => 'active',
            'last_payment_date' => Carbon::today(),
            'expiration_date' => $newExpiration,
        ]);

        session()->flash('message', 'Pago registrado y suscripción renovada.');
        return redirect()->route('admin.payments.index');
    }

    public function render()
    {
        $users = [];
        if (strlen($this->searchUser) > 0) {
            $users = User::where('name', 'like', '%' . $this->searchUser . '%')
                ->orWhere('document', 'like', '%' . $this->searchUser . '%')
                ->limit(5)->get();
        }

        return view('livewire.payments.create', [
            'users' => $users
        ]);
    }
}
