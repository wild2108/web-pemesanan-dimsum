<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'kasir@dimsum.test'],
            [
                'name' => 'Kasir Dimsum',
                'password' => Hash::make('Kasir123!'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'direktur@dimsum.test'],
            [
                'name' => 'Direktur Dimsum',
                'password' => Hash::make('Direktur123!'),
                'role' => 'director',
            ]
        );
    }
}
