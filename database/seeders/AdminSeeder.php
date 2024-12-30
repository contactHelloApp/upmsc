<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AdminSeeder extends Seeder
{
    public function run()
    {
        try {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@upmsc.com',
                'password' => Hash::make('admin123456'),
                'is_admin' => true,
            ]);

            $this->command->info('Admin user created successfully');
        } catch (\Exception $e) {
            $this->command->error('Error creating admin user: ' . $e->getMessage());
            Log::error('AdminSeeder failed: ' . $e->getMessage());
        }
    }
}
