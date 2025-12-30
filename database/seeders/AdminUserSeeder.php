<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminUserSeeder::class);
        User::updateOrCreate(
            ['email' => 'hidaya@example.com'],
            [
                'name' => 'hidaya',
                'password' => Hash::make('12345678'),
                'role' => 'hidaya',
            ]
        );
    }
}
