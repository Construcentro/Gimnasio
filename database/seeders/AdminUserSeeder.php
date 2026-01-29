<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@gimnasio.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'status' => 'active',
                'document' => '00000000',
                'phone' => '0000000000',
            ]
        );

        $this->command->info('Admin user created successfully!');
        $this->command->info('Email: admin@gimnasio.com');
        $this->command->info('Password: admin123');
    }
}
