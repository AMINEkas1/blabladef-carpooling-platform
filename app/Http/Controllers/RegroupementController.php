<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mission;
use Carbon\Carbon;

class RegroupementController extends Controller
{
    public function index(Request $request)
    {
        $rayon = (float) $request->input('rayon', 15);
        $margeHeure = (float) $request->input('marge_heure', 2);

        $opportunitesAller = [];
        $isolesAller = [];
        $opportunitesRetour = [];
        $isolesRetour = [];
        $totalAller = 0;
        $totalRetour = 0;

        if ($request->has('rayon')) {
            // --- 1. ANALYSE DES ALLERS ---
            $missionsAller = Mission::with('commune')
                ->whereNotNull('date_aller')
                ->where('date_aller', '>', '2000-01-01')
                ->whereNotNull('commune_id')
                ->orderBy('date_aller')
                ->get();

            $totalAller = $missionsAller->count();
            $groupesAller = $this->creerGrappes($missionsAller, 'date_aller', $rayon, $margeHeure);

            $opportunitesAller = array_filter($groupesAller, fn($g) => count($g) > 1);
            $isolesAller = array_filter($groupesAller, fn($g) => count($g) == 1);

            // --- 2. ANALYSE DES RETOURS ---
            $missionsRetour = Mission::with('commune')
                ->whereNotNull('date_retour')
                ->where('date_retour', '>', '2000-01-01')
                ->whereNotNull('commune_id')
                ->orderBy('date_retour')
                ->get();

            $totalRetour = $missionsRetour->count();
            $groupesRetour = $this->creerGrappes($missionsRetour, 'date_retour', $rayon, $margeHeure);

            $opportunitesRetour = array_filter($groupesRetour, fn($g) => count($g) > 1);
            $isolesRetour = array_filter($groupesRetour, fn($g) => count($g) == 1);
        }

        return view('missions.regroupements', compact(
            'opportunitesAller', 'isolesAller', 'opportunitesRetour', 'isolesRetour',
            'rayon', 'margeHeure', 'totalAller', 'totalRetour'
        ));
    }

    private function creerGrappes($missions, $champDate, $rayon, $margeHeure)
{
    $grappes = [];
    $dejaGroupe = [];

    // OPTIMISATION : On pré-calcule les coordonnées et les timestamps AVANT les boucles
    $data = [];
    foreach ($missions as $m) {
        $data[$m->id] = [
            'mission' => $m,
            'time' => strtotime($m->$champDate), // Beaucoup plus rapide que Carbon::parse
            'lat' => (float) str_replace(',', '.', $m->commune->latitude),
            'lon' => (float) str_replace(',', '.', $m->commune->longitude),
        ];
    }

    $ids = array_keys($data);
    $count = count($ids);

    for ($i = 0; $i < $count; $i++) {
        $id1 = $ids[$i];
        if (isset($dejaGroupe[$id1])) continue;

        $nouvelleGrappe = [$data[$id1]['mission']];
        $dejaGroupe[$id1] = true;

        for ($j = $i + 1; $j < $count; $j++) {
            $id2 = $ids[$j];
            if (isset($dejaGroupe[$id2])) continue;

            // 1. Check du temps (en secondes pour la vitesse)
            $diffSeconds = abs($data[$id1]['time'] - $data[$id2]['time']);
            if ($diffSeconds <= ($margeHeure * 3600)) {

                // 2. Check de la distance
                $distance = $this->calculerDistance(
                    $data[$id1]['lat'], $data[$id1]['lon'],
                    $data[$id2]['lat'], $data[$id2]['lon']
                );

                if ($distance <= $rayon) {
                    $nouvelleGrappe[] = $data[$id2]['mission'];
                    $dejaGroupe[$id2] = true;
                }
            }
        }
        $grappes[] = $nouvelleGrappe;
    }
    return $grappes;
}
    private function calculerDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return $earthRadius * $c;
    }
}
