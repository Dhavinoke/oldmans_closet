<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create regular test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create user with admin access
        $adminEmail = 'admin@example.com';
        
        User::create([
            'name' => 'Admin User',
            'email' => $adminEmail,
            'password' => Hash::make('admin1234'),
        ]);

        // Create corresponding admin record
        Admin::create([
            'name' => 'Admin User',
            'email' => $adminEmail,
            'password' => Hash::make('admin1234'),
        ]);
    }
}