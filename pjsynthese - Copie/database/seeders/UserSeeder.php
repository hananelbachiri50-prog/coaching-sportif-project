<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Manager Principal
        User::create([
            'nom' => 'Admin Manager',
            'email' => 'manager@test.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
        ]);

        // Coach 1 - Homme
        User::create([
            'nom' => 'Coach Ahmed',
            'email' => 'coach@test.com',
            'password' => Hash::make('password'),
            'role' => 'coach',
        ]);

        // Coach 2 - Femme (Fatima)
        User::create([
            'nom' => 'Coach Fatima',
            'email' => 'coach.fatima@test.com',
            'password' => Hash::make('password'),
            'role' => 'coach',
        ]);

        // Client 1
        User::create([
            'nom' => 'Ali Client',
            'email' => 'client@test.com',
            'password' => Hash::make('password'),
            'role' => 'client',
        ]);

        // Client 2
        User::create([
            'nom' => 'Sara Client',
            'email' => 'sara@test.com',
            'password' => Hash::make('password'),
            'role' => 'client',
        ]);
    }
}
