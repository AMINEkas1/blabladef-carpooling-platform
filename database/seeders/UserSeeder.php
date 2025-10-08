<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::updateOrCreate(
    ['email' => 'test@example.com'], // critère unique (email)
    [
        'name' => 'Test User',
        'password' => bcrypt('password'), // important pour pouvoir te connecter
    ]
        );

         User::updateOrCreate(
    ['email' => 'test2@example.com'], // critère unique (email)
    [
        'name' => 'Test User 2',
        'password' => bcrypt('password'), // important pour pouvoir te connecter
    ]
        );
    }
}


