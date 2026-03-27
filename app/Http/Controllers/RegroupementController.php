<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mission;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log; // Import indispensable pour les logs

class RegroupementController extends Controller
{
    public function index(Request $request)
    {
        // Initialisation des variables par défaut
        $opportunitesAller = [];
        $isolesAller = [];
        $opportunitesRetour = [];
        $isolesRetour = [];
        $totalAller = 0;
        $totalRetour = 0;
        $rayon = 15;
        $margeHeure = 2;

        // On n'exécute le calcul que si l'utilisateur a soumis le formulaire (présence de 'rayon')
        if ($request->has('rayon')) {

            // --- 1. SÉCURITÉ : Validation Backend des données ---
            // On s'assure que les valeurs reçues sont bien des nombres positifs
            $validated = $request->validate([
                'rayon' => 'required|numeric|min:1',
                'marge_heure' => 'required|numeric|min:0.5',
            ]);

            $rayon = (float) $validated['rayon'];
            $margeHeure = (float) $validated['marge_heure'];

            // --- 2. GESTION DES ERREURS : Bloc Try/Catch ---
            try {
                // LOG : Début de l'opération
                Log::info("Début du calcul des regroupements de covoiturage.", [
                    'rayon' => $rayon,
                    'marge_heure' => $margeHeure,
                    'user_id' => auth()->id() ?? 'Anonyme' // Pratique pour savoir qui a lancé la requête
                ]);

                // --- ANALYSE DES ALLERS ---
                $missionsAller = Mission::with('commune')
                    ->whereNotNull('date_aller')
                    ->where('date_aller', '>', '2000-01-01')
                    ->whereNotNull('commune_id')
                    ->orderBy('date_aller')
                    ->get();

                $totalAller = $missionsAller->count();
                $groupesAller = $this->creerGrappes($missionsAller, 'date_aller', $rayon, $margeHeure);

                // Filtrage : Opportunités (>1) et Isolés (==1)
                $opportunitesAller = array_filter($groupesAller, fn($g) => count($g) > 1);
                $isolesAller = array_filter($groupesAller, fn($g) => count($g) == 1);

                // --- ANALYSE DES RETOURS ---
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

                // --- TRI PAR CODE POSTAL (Uniquement si des opportunités existent) ---
                if (!empty($opportunitesAller)) {
                    usort($opportunitesAller, function($a, $b) {
                        $cpA = $a[0]->commune->code_postal ?? '99999';
                        $cpB = $b[0]->commune->code_postal ?? '99999';
                        return strcmp($cpA, $cpB);
                    });
                }

                if (!empty($opportunitesRetour)) {
                    usort($opportunitesRetour, function($a, $b) {
                        $cpA = $a[0]->commune->code_postal ?? '99999';
                        $cpB = $b[0]->commune->code_postal ?? '99999';
                        return strcmp($cpA, $cpB);
                    });
                }

                // LOG : Succès de l'opération
                Log::info("Calcul terminé avec succès.", [
                    'nb_opportunites_aller' => count($opportunitesAller),
                    'nb_opportunites_retour' => count($opportunitesRetour)
                ]);

            } catch (\Exception $e) {
                // LOG : Capture de l'erreur
                Log::error("Erreur critique lors du calcul des regroupements.", [
                    'erreur' => $e->getMessage(),
                    'ligne' => $e->getLine(),
                    'fichier' => $e->getFile()
                ]);

                // On redirige l'utilisateur vers la page précédente avec un message d'erreur
                return redirect()->back()->withErrors("Une erreur inattendue s'est produite lors du calcul des itinéraires. Les administrateurs ont été notifiés.");
            }
        }

        return view('missions.regroupements', compact(
            'opportunitesAller', 'isolesAller', 'opportunitesRetour', 'isolesRetour',
            'rayon', 'margeHeure', 'totalAller', 'totalRetour'
        ));
    }

    /**
     * Algorithme d'optimisation de regroupement
     */
    private function creerGrappes($missions, $champDate, $rayon, $margeHeure)
    {
        $grappes = [];
        $dejaGroupe = [];

        // OPTIMISATION : Pré-calcul pour éviter les appels répétitifs en boucle
        $data = [];
        foreach ($missions as $m) {
            // SÉCURITÉ : Vérification de la validité des coordonnées GPS
            $lat = (float) str_replace(',', '.', $m->commune->latitude);
            $lon = (float) str_replace(',', '.', $m->commune->longitude);

            if (empty($lat) || empty($lon)) {
                // Si la commune n'a pas de coordonnées valides, on la logge mais on ne fait pas crasher l'appli
                Log::warning("Mission isolée car coordonnées GPS invalides.", ['mission_id' => $m->id]);
                continue;
            }

            $data[$m->id] = [
                'mission' => $m,
                'time'    => strtotime($m->$champDate),
                'lat'     => $lat,
                'lon'     => $lon,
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

                // 1. Vérification temporelle
                $diffSeconds = abs($data[$id1]['time'] - $data[$id2]['time']);
                if ($diffSeconds <= ($margeHeure * 3600)) {

                    // 2. Vérification spatiale (Distance)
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

    /**
     * Formule de Haversine pour le calcul de distance
     */
    private function calculerDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return $earthRadius * $c;
    }
}
