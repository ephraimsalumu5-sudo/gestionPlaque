<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Créer un Administrateur
        User::create([
            'name' => 'Admin Système',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Créer un Agent
        User::create([
            'name' => 'Agent Police',
            'email' => 'agent@test.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);

        // 3. Créer un Chauffeur avec un véhicule
        $chauffeur = User::create([
            'name' => 'Jean Chauffeur',
            'email' => 'chauffeur@test.com',
            'password' => Hash::make('password'),
            'role' => 'chauffeur',
        ]);

        Vehicule::create([
            'plaque' => 'ABC-1234',
            'marque' => 'Toyota',
            'modele' => 'Hilux',
            'couleur' => 'Blanc',
            'user_id' => $chauffeur->id,
        ]);
    }
}