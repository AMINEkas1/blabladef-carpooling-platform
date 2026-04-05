<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trajet;
use App\Models\Commune;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $trajets = collect(); // Liste vide par défaut avant la recherche

        // On récupère toutes les communes pour le menu déroulant du formulaire
        // (Note: En production avec 35000 villes, il vaudra mieux utiliser une autocomplétion Select2 ou Ajax)
        $communes = Commune::orderBy('nom_de_la_commune')->get();

        // Si l'utilisateur a lancé une recherche (il a choisi une ville et un rayon)
        if ($request->has('commune_id') && $request->has('rayon')) {

            $communeId = $request->input('commune_id');
            $rayon = $request->input('rayon');

            // 1. On trouve la ville de départ choisie par l'utilisateur pour avoir son GPS
            $villeRef = Commune::find($communeId);

            if ($villeRef && $villeRef->latitude && $villeRef->longitude) {
                $latRef = $villeRef->latitude;
                $lonRef = $villeRef->longitude;

                // 2. La fameuse requête de calcul de distance (Haversine)
                $trajets = Trajet::select('trajets.*')
                    // On joint la table communes pour récupérer les GPS de chaque trajet existant
                    ->join('communes', 'trajets.id_commune', '=', 'communes.id')
                    // On calcule la distance en kilomètres
                    ->selectRaw("( 6371 * acos( cos( radians(?) ) * cos( radians( communes.latitude ) ) * cos( radians( communes.longitude ) - radians(?) ) + sin( radians(?) ) * sin( radians( communes.latitude ) ) ) ) AS distance", [$latRef, $lonRef, $latRef])
                    // On ne garde que les trajets dans le rayon demandé
                    ->having('distance', '<=', $rayon)
                    // On trie du plus proche au plus éloigné
                    ->orderBy('distance')
                    ->with('commune', 'user') // On charge les relations pour l'affichage
                    ->get();
            }
        }

        // On renvoie la vue avec le formulaire et les résultats
        return view('search.index', compact('trajets', 'communes'));
    }
}
