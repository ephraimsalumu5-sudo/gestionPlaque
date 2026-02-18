<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Créer un Admin
        User::create([
            'name' => 'Admin Système',
            'email' => 'admin@fleetpro.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Créer un Agent
        User::create([
            'name' => 'Agent de Terrain',
            'email' => 'agent@fleetpro.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);
    }
}