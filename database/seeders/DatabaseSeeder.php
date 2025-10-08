<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Appelle les autres seeders
        $this->call([
            UserSeeder::class,
            CommuneSeeder::class,
            BaseMilitaireSeeder::class,
        ]);
    }
}
