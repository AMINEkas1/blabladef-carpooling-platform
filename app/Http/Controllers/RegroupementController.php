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

        foreach ($missions as $mission) {
            if (!$mission->commune || !$mission->commune->latitude) continue;

            $placeTrouvee = false;

            foreach ($grappes as $key => $grappe) {
                // On compare la mission avec la première mission de la grappe
                $missionRef = $grappe[0];

                if (!$missionRef->commune || !$missionRef->commune->latitude) continue;

                $date1 = Carbon::parse($mission->$champDate);
                $date2 = Carbon::parse($missionRef->$champDate);
                $diffHeures = abs($date1->diffInMinutes($date2)) / 60;

                if ($diffHeures <= $margeHeure) {
                    $lat1 = (float) str_replace(',', '.', $missionRef->commune->latitude);
                    $lon1 = (float) str_replace(',', '.', $missionRef->commune->longitude);
                    $lat2 = (float) str_replace(',', '.', $mission->commune->latitude);
                    $lon2 = (float) str_replace(',', '.', $mission->commune->longitude);

                    $distance = $this->calculerDistance($lat1, $lon1, $lat2, $lon2);

                    if ($distance <= $rayon) {
                        $grappes[$key][] = $mission;
                        $placeTrouvee = true;
                        break;
                    }
                }
            }

            if (!$placeTrouvee) {
                $grappes[] = [$mission];
            }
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
