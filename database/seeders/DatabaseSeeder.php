<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Call the AdminUserSeeder
        $this->call(AdminUserSeeder::class);

        // Sample Active Users
        User::factory()->create([
            'name' => 'Juan Active',
            'email' => 'juan@gimnasio.com',
            'status' => 'active',
            'document' => '1001',
            'expiration_date' => Carbon::now()->addDays(15),
        ]);

        User::factory()->create([
            'name' => 'Maria Vencida',
            'email' => 'maria@gimnasio.com',
            'status' => 'overdue',
            'document' => '1002',
            'expiration_date' => Carbon::now()->subDays(5),
        ]);

        User::factory(10)->create();
    }
}
