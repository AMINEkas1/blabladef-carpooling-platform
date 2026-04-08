<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Commune;

class ImportCommunes extends Command
{
    protected $signature   = 'import:communes';
    protected $description = 'Importe le référentiel des communes françaises';

    public function handle()
    {
        $path = storage_path('app/communes.csv');
        
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        array_shift($lines); // Supprime le header

        $count  = 0;
        $errors = 0;

        foreach ($lines as $line) {
            //  Virgule au lieu de point-virgule
            $row = str_getcsv($line, ',');
            
            if (empty($row[0]) || empty($row[1])) continue;

            try {
                Commune::updateOrCreate(
                    ['code_commune_insee' => trim($row[0])],
                    [
                        'nom'                    => trim($row[1]),  // nom_commune_postal
                        'code_postal'            => trim($row[2]),  // code_postal
                        'libelle_d_acheminement' => trim($row[3] ?? ''),
                        'latitude'               => trim($row[5] ?? ''),  // ✅ colonne 5
                        'longitude'              => trim($row[6] ?? ''),  // ✅ colonne 6
                    ]
                );
                $count++;
            } catch (\Exception $e) {
                $errors++;
                if ($errors <= 3) $this->warn("Erreur ligne : " . $e->getMessage());
            }
        }

        $this->info("✅ $count communes importées ! ($errors erreurs)");
    }
}