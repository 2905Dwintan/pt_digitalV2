<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class CreateAdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin PT Digital',
            'email' => 'admin@digital.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);
    }
}
