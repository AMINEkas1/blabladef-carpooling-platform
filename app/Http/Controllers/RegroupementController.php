<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mission;
use Carbon\Carbon;

class RegroupementController extends Controller
{
    public function index(Request $request)
    {
        // On force des valeurs larges pour être sûr de voir des résultats
        // Valeurs par défaut : 15 km de rayon, et 24h de marge
        $rayon = (float) $request->get('rayon', 15); 
        $margeHeure = (float) $request->get('marge_heure', 72); 
        $margeSecondes = $margeHeure * 3600;

        // On récupère TOUTES les missions avec retour, même si le lien commune est bancal
        $missions = Mission::with('commune')
            ->whereNotNull('date_aller')
            ->whereNotNull('date_retour')
            ->get();

        $data = [];
        foreach ($missions as $m) {
        // On skip les missions sans coords réelles (plus de fallback Orléans)
        if (!$m->commune || empty($m->commune->latitude) || empty($m->commune->longitude)) {
            continue;
        }

        $lat = (float) str_replace(',', '.', $m->commune->latitude);
        $lng = (float) str_replace(',', '.', $m->commune->longitude);

        if ($lat == 0.0 || $lng == 0.0) continue;

        $data[] = [
            'mission'   => $m,
            'ts_aller'  => strtotime($m->date_aller),
            'ts_retour' => strtotime($m->date_retour),
            'lat'       => $lat,
            'lng'       => $lng,
        ];
    }

        $n = count($data);
        $visited = array_fill(0, $n, false);
        $propositions = [];

        for ($i = 0; $i < $n; $i++) {
            if ($visited[$i]) continue;
            $grappe = [$data[$i]['mission']];

            for ($j = $i + 1; $j < $n; $j++) {
                if ($visited[$j]) continue;

                $diffAller = abs($data[$i]['ts_aller'] - $data[$j]['ts_aller']);
                $diffRetour = abs($data[$i]['ts_retour'] - $data[$j]['ts_retour']);

                if ($diffAller <= $margeSecondes && $diffRetour <= $margeSecondes) {
                    $dist = $this->haversine($data[$i]['lat'], $data[$i]['lng'], $data[$j]['lat'], $data[$j]['lng']);
                    if ($dist <= $rayon) {
                        $grappe[] = $data[$j]['mission'];
                        $visited[$j] = true;
                    }
                }
            }

            if (count($grappe) >= 2) {
                $visited[$i] = true;
                $propositions[] = $grappe;
            }
        }

        return view('missions.regroupements', compact('propositions', 'rayon', 'margeHeure'));
    }

    /**
     * Calcule la distance en km entre deux points GPS (formule de Haversine).
     */
    private function haversine(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $R = 6371; // Rayon moyen de la Terre en km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);
             
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        return $R * $c;
    }
}