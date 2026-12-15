<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'sales1@email.com'],
            [
                'name' => 'Sales 1',
                'password' => 'password123',
                'role' => 'SALES',
            ]
        );

        User::updateOrCreate(
            ['email' => 'supervisor1@email.com'],
            [
                'name' => 'Supervisor 1',
                'password' => 'password123',
                'role' => 'SUPERVISOR',
            ]
        );
    }
}