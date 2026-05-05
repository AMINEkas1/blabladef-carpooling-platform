<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Commune;
use Illuminate\Support\Facades\DB;

class CommuneSeeder extends Seeder
{
    public function run(): void
    {
        // On désactive les logs SQL pour ne pas saturer la RAM avec 36 000 lignes
        DB::disableQueryLog();

        // Le chemin vers le fichier que tu viens de placer
        $csvFile = database_path('data/communes.csv');

        // Sécurité : on vérifie que le fichier est bien là
        if (!file_exists($csvFile)) {
            $this->command->error("⚠️ Le fichier est introuvable à l'emplacement : " . $csvFile);
            return;
        }

        $this->command->info("Lecture du fichier CSV et importation des communes (cela peut prendre 1 à 2 minutes)...");

        $handle = fopen($csvFile, "r");

        // On lit la première ligne pour récupérer le nom des colonnes (les en-têtes)
        $header = fgetcsv($handle, 0, ",");

        $count = 0;

        // On parcourt le fichier ligne par ligne
        while (($data = fgetcsv($handle, 0, ",")) !== FALSE) {
            $row = array_combine($header, $data);

            // On filtre : on ne prend que les lignes qui ont des coordonnées GPS et un code postal
            if (empty($row['code_postal']) || empty($row['latitude']) || empty($row['longitude'])) {
                continue;
            }

            // On utilise le code INSEE comme critère de recherche unique pour respecter ta base de données
            Commune::updateOrCreate(
                [
                    'code_commune_insee' => $row['code_commune_INSEE']
                ],
                [
                    'code_postal' => $row['code_postal'],
                    'nom' => strtoupper(trim($row['nom_commune'])),
                    'libelle_d_acheminement' => $row['libelle_acheminement'] ?? null,
                    'latitude' => $row['latitude'],
                    'longitude' => $row['longitude'],
                ]
            );

            $count++;

            // Un petit affichage pour te montrer que ça tourne (toutes les 5000 communes)
            if ($count % 5000 == 0) {
                $this->command->info("$count communes importées...");
            }
        }

        fclose($handle);
        $this->command->info("✅ Importation terminée avec succès ! Nombre total : $count communes.");
    }
}
