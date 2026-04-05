<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mission;
use App\Models\Commune;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class MissionImportController
 *
 * Gère l'importation massive des ordres de mission à partir de fichiers CSV.
 * Inclut des processus de nettoyage de données, d'extraction de codes postaux
 * par expressions régulières et de géolocalisation indirecte via la table Communes.
 */
class MissionImportController extends Controller
{
    /**
     * Affiche l'interface utilisateur pour l'importation de fichiers.
     *
     * @return \Illuminate\View\View
     */
    public function show()
    {
        return view('missions.import');
    }

    /**
     * Traite le fichier CSV téléchargé et synchronise les données avec la base de données.
     *
     * Processus :
     * 1. Détection automatique du séparateur (virgule ou point-virgule).
     * 2. Conversion de l'encodage ISO-8859-1 vers UTF-8 pour la compatibilité Excel.
     * 3. Normalisation des formats de date (remplacement de / par -).
     * 4. Extraction du code postal via Regex et association à la table communes.
     * 5. Utilisation de updateOrCreate pour éviter les doublons basés sur le numéro de mission.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
    set_time_limit(300);

    $request->validate(['file' => 'required|mimes:csv,txt']);

    $file = $request->file('file');
    $path = $file->getRealPath();

    if (($handle = fopen($path, "r")) !== FALSE) {

        // Détection séparateur
        $separator = ",";
        $raw_headers = fgetcsv($handle, 1000, ",");
        if (count($raw_headers) <= 1) {
            rewind($handle);
            $raw_headers = fgetcsv($handle, 1000, ";");
            $separator = ";";
        }

        $count = 0;
        $resultats = [];

        DB::beginTransaction();

        try {
            while (($data = fgetcsv($handle, 1000, $separator)) !== FALSE) {

                if (!isset($data[7]) || !isset($data[1])) continue;

                $numero = trim($data[1]);

                if (empty($numero) || str_contains(strtolower(mb_convert_encoding($numero, 'UTF-8', 'ISO-8859-1')), 'n')) continue;

                $label = isset($data[2]) ? mb_convert_encoding(trim($data[2]), 'UTF-8', 'ISO-8859-1') : null;
                $destination = isset($data[7]) ? mb_convert_encoding(trim($data[7]), 'UTF-8', 'ISO-8859-1') : null;

                // Dates
                $dateAllerBrute = str_replace('/', '-', trim($data[4] ?? ''));
                $dateAller = !empty($dateAllerBrute) ? date('Y-m-d H:i:s', strtotime($dateAllerBrute)) : null;

                $dateRetourBrute = str_replace('/', '-', trim($data[5] ?? ''));
                $dateRetour = !empty($dateRetourBrute) ? date('Y-m-d H:i:s', strtotime($dateRetourBrute)) : null;

                $places = (int) ($data[8] ?? 0);

                // Code postal
                $codePostal = null;
                $communeId = null;

                if (preg_match('/\b(?:0[1-9]|[1-8]\d|9[0-8])\d{3}\b/', $destination, $matches)) {
                    $codePostal = $matches[0];
                    $commune = Commune::where('code_postal', $codePostal)->first();
                    $communeId = $commune?->id;
                }

                // Insert / Update
                Mission::updateOrCreate(
                    ['numero_mission' => $numero],
                    [
                        'label_mission'       => $label,
                        'date_aller'          => $dateAller,
                        'date_retour'         => $dateRetour,
                        'destination_brute'   => $destination,
                        'places_libres'       => $places,
                        'code_postal_extrait' => $codePostal,
                        'commune_id'          => $communeId
                    ]
                );

                // Stockage résultat
                $resultats[] = [
                    'numero' => $numero,
                    'destination' => $destination,
                    'date_aller' => $dateAller,
                    'statut' => 'Importée'
                ];

                $count++;
            }

            DB::commit();
            fclose($handle);

            // limiter affichage
            $resultats = array_slice($resultats, 0, 100);

            return view('missions.resultats', [
                'resultats' => $resultats,
                'total' => $count
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            fclose($handle);

            Log::error("Erreur import : " . $e->getMessage());

            return back()->withErrors([
                'file' => "Erreur lors du traitement : " . $e->getMessage()
            ]);
        }
    }

    return back()->withErrors(['file' => "Erreur lecture fichier"]);
    }
}