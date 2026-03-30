<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mission;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

/**
 * Class RegroupementController
 *
 * Ce contrôleur gère la logique métier de regroupement des missions militaires.
 * Il permet d'identifier des opportunités de covoiturage basées sur la proximité
 * géographique (coordonnées GPS) et temporelle (fenêtre horaire).
 */
class RegroupementController extends Controller
{
    /**
     * Point d'entrée principal pour l'affichage et le calcul des regroupements.
     *
     * @param Request $request Contient les paramètres 'rayon' (km) et 'marge_heure' (h).
     * @return \Illuminate\View\View Retourne la vue des regroupements avec les grappes calculées.
     */
    public function index(Request $request)
    {
        // Initialisation des variables par défaut pour la vue
        $opportunitesAller = [];
        $isolesAller = [];
        $opportunitesRetour = [];
        $isolesRetour = [];
        $totalAller = 0;
        $totalRetour = 0;
        $rayon = 15;
        $margeHeure = 2;

        // On n'exécute le calcul que si l'utilisateur a soumis le formulaire
        if ($request->has('rayon')) {

            // --- 1. SÉCURITÉ : Validation Backend des données ---
            $validated = $request->validate([
                'rayon' => 'required|numeric|min:1',
                'marge_heure' => 'required|numeric|min:0.5',
            ]);

            $rayon = (float) $validated['rayon'];
            $margeHeure = (float) $validated['marge_heure'];

            // --- 2. GESTION DES ERREURS : Bloc Try/Catch pour la robustesse ---
            try {
                Log::info("Début du calcul des regroupements de covoiturage.", [
                    'rayon' => $rayon,
                    'marge_heure' => $margeHeure,
                    'user_id' => auth()->id() ?? 'Anonyme'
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

                // --- TRI PAR CODE POSTAL (Optimisation de l'affichage) ---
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

                Log::info("Calcul terminé avec succès.", [
                    'nb_opportunites_aller' => count($opportunitesAller),
                    'nb_opportunites_retour' => count($opportunitesRetour)
                ]);

            } catch (\Exception $e) {
                // LOG : Capture de l'erreur pour le debug sans interrompre le service
                Log::error("Erreur critique lors du calcul des regroupements.", [
                    'erreur' => $e->getMessage(),
                    'ligne' => $e->getLine(),
                    'fichier' => $e->getFile()
                ]);

                return redirect()->back()->withErrors("Une erreur inattendue s'est produite lors du calcul. Les administrateurs ont été notifiés.");
            }
        }

        return view('missions.regroupements', compact(
            'opportunitesAller', 'isolesAller', 'opportunitesRetour', 'isolesRetour',
            'rayon', 'margeHeure', 'totalAller', 'totalRetour'
        ));
    }

    /**
     * Algorithme de regroupement optimisé (Clustering).
     *
     * Cette méthode parcourt les missions et crée des grappes en fonction
     * de la distance spatiale et du delta temporel.
     *
     * @param \Illuminate\Support\Collection $missions Collection d'objets Mission.
     * @param string $champDate Le nom du champ de date à comparer (date_aller|date_retour).
     * @param float $rayon Rayon maximal de distance (km).
     * @param float $margeHeure Fenêtre de temps maximale (h).
     * @return array Tableau de grappes (chaque grappe est un tableau de Missions).
     */
    private function creerGrappes($missions, $champDate, $rayon, $margeHeure): array
    {
        $grappes = [];
        $dejaGroupe = [];

        // OPTIMISATION : Pré-calcul des données de comparaison (strtotime et float GPS)
        // Évite l'instanciation de milliers d'objets Carbon et le parsing de strings en boucle.
        $data = [];
        foreach ($missions as $m) {
            $lat = (float) str_replace(',', '.', $m->commune->latitude);
            $lon = (float) str_replace(',', '.', $m->commune->longitude);

            if (empty($lat) || empty($lon)) {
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

        // Boucle imbriquée O(n²) pour comparer chaque mission avec les autres
        for ($i = 0; $i < $count; $i++) {
            $id1 = $ids[$i];
            if (isset($dejaGroupe[$id1])) continue;

            $nouvelleGrappe = [$data[$id1]['mission']];
            $dejaGroupe[$id1] = true;

            for ($j = $i + 1; $j < $count; $j++) {
                $id2 = $ids[$j];
                if (isset($dejaGroupe[$id2])) continue;

                // 1. Vérification de la fenêtre temporelle
                $diffSeconds = abs($data[$id1]['time'] - $data[$id2]['time']);
                if ($diffSeconds <= ($margeHeure * 3600)) {

                    // 2. Vérification de la proximité spatiale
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
     * Calcule la distance de grand cercle entre deux points GPS (Formule de Haversine).
     *
     * @param float $lat1 Latitude du premier point.
     * @param float $lon1 Longitude du premier point.
     * @param float $lat2 Latitude du deuxième point.
     * @param float $lon2 Longitude du deuxième point.
     * @return float Distance en kilomètres.
     */
    private function calculerDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371; // Rayon moyen de la Terre en km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);

        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return $earthRadius * $c;
    }
}
