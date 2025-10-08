<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BaseMilitaire;

class BaseMilitaireSeeder extends Seeder
{
    public function run(): void
    {
        BaseMilitaire::updateOrCreate(
    ['nom_de_la_base' => 'Base aérienne 705 de Tours'],
    [
        'nom_de_la_commune' => 'Tours',
        'acronyme' => 'BA705',
        'code_postal' => '37000',
    ]
);

BaseMilitaire::updateOrCreate(
    ['nom_de_la_base' => 'Base navale de Toulon'],
    [
        'nom_de_la_commune' => 'Toulon',
        'acronyme' => 'BN Toulon',
        'code_postal' => '83000',
    ]
);

    }
}
