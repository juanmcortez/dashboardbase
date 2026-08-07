<?php

namespace Database\Seeders\Users;

use App\Models\Users\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $superadmin = User::factory()->create([
            'username' => 'superadmin',
            'email' => 'superadmin@example.com',
        ]);
        $superadmin->assignRole('superadmin');

        $admin = User::factory()->create([
            'username' => 'admin',
            'email' => 'test@example.com',
        ]);
        $admin->assignRole('admin');

        $user = User::factory()->create([
            'username' => 'testuser',
            'email' => 'user@example.com',
        ]);
        $user->assignRole('user');
    }
}
