<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mission;
use App\Models\Commune;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MissionMassiveSeeder extends Seeder
{
    public function run()
    {
        // On récupère les IDs des communes pour que ce soit réaliste
        $communeIds = Commune::pluck('id')->toArray();

        if (empty($communeIds)) {
            $this->command->error("Ta table communes est vide !");
            return;
        }

        $this->command->info("Génération de 2000 missions...");

        $missions = [];
        for ($i = 1; $i <= 2000; $i++) {
            // On génère une date aléatoire entre aujourd'hui et dans 30 jours
            $dateAller = Carbon::now()->addDays(rand(0, 30))->setHour(rand(7, 19))->setMinute(0);

            $missions[] = [
                'numero_mission' => 9000000 + $i,
                'destination_brute' => 'Mission Test Massif #' . $i,
                'commune_id' => $communeIds[array_rand($communeIds)],
                'date_aller' => $dateAller,
                'date_retour' => (clone $dateAller)->addDays(rand(1, 4)),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // On insère par paquets pour la performance
            if (count($missions) >= 500) {
                DB::table('missions')->insert($missions);
                $missions = [];
            }
        }

        $this->command->info("C'est bon ! 2000 missions ajoutées pour le benchmark.");
    }
}
