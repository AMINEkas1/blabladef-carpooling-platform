<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Création d'un utilisateur Administrateur par défaut pour le jury/client
        User::updateOrCreate(
            ['email' => 'admin@blabladef.fr'],
            [
                'name' => 'Admin',
                'firstname' => 'Jean',
                'password' => Hash::make('password123'), // Mot de passe facile pour les tests
            ]
        );

        // (Optionnel) Tu peux rajouter d'autres faux utilisateurs ici si besoin
    }
}
