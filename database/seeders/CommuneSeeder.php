<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Commune;

class CommuneSeeder extends Seeder
{
    public function run(): void
    {
        Commune::updateOrCreate(
    ['code_commune_insee' => '37000'],
    [
        'nom_de_la_commune' => 'Tours',
        'code_postal' => '37000',
        'libelle_d_acheminement' => 'TOURS',
    ]
);

Commune::updateOrCreate(
    ['code_commune_insee' => '44109'],
    [
        'nom_de_la_commune' => 'Nantes',
        'code_postal' => '44000',
        'libelle_d_acheminement' => 'NANTES',
    ]
);

Commune::updateOrCreate(
    ['code_commune_insee' => '06088'],
    [
        'nom_de_la_commune' => 'Nice',
        'code_postal' => '06000',
        'libelle_d_acheminement' => 'NICE',
    ]
);

    }
}
