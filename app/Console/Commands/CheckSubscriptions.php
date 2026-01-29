<?php

namespace App\Console\Commands;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CheckSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscription:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for expired subscriptions and update user status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking subscriptions...');

        $expiredUsers = User::where('status', 'active')
            ->whereDate('expiration_date', '<', Carbon::today())
            ->get();

        $count = 0;
        foreach ($expiredUsers as $user) {
            $user->update(['status' => 'inactive']); // Or 'overdue' based on preference, prompt says 'Inactivo'
            // Trigger notification logic here (Email)
            $this->info("User {$user->name} expired.");
            $count++;
        }

        $this->info("Processed {$count} expired users.");
    }
}
