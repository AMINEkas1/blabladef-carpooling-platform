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
        // Augmentation du temps limite pour les fichiers volumineux (+2000 lignes)
        set_time_limit(300);

        $request->validate(['file' => 'required|mimes:csv,txt']);

        $file = $request->file('file');
        $path = $file->getRealPath();

        if (($handle = fopen($path, "r")) !== FALSE) {

            // --- DÉTECTION DU SÉPARATEUR ---
            $separator = ",";
            $raw_headers = fgetcsv($handle, 1000, ",");
            if (count($raw_headers) <= 1) {
                rewind($handle);
                $raw_headers = fgetcsv($handle, 1000, ";");
                $separator = ";";
            }

            $count = 0;

            // Utilisation d'une transaction pour garantir l'intégrité des données
            DB::beginTransaction();

            try {
                while (($data = fgetcsv($handle, 1000, $separator)) !== FALSE) {
                    // Skip si les colonnes essentielles sont absentes (Destination et Numéro)
                    if (!isset($data[7]) || !isset($data[1])) continue;

                    $numero = trim($data[1]);

                    // Nettoyage : Ignorer les lignes d'en-tête résiduelles ou vides
                    if (empty($numero) || str_contains(strtolower(mb_convert_encoding($numero, 'UTF-8', 'ISO-8859-1')), 'n')) continue;

                    // Conversion de l'encodage pour supporter les accents issus des exports Excel Windows
                    $label = isset($data[2]) ? mb_convert_encoding(trim($data[2]), 'UTF-8', 'ISO-8859-1') : null;
                    $destination = isset($data[7]) ? mb_convert_encoding(trim($data[7]), 'UTF-8', 'ISO-8859-1') : null;

                    // --- NORMALISATION DES DATES ---
                    // Transformation du format français (DD/MM/YYYY) en format SQL (YYYY-MM-DD)
                    $dateAllerBrute = trim($data[4] ?? '');
                    $dateAllerBrute = str_replace('/', '-', $dateAllerBrute);
                    $dateAller = !empty($dateAllerBrute) ? date('Y-m-d H:i:s', strtotime($dateAllerBrute)) : null;

                    $dateRetourBrute = trim($data[5] ?? '');
                    $dateRetourBrute = str_replace('/', '-', $dateRetourBrute);
                    $dateRetour = !empty($dateRetourBrute) ? date('Y-m-d H:i:s', strtotime($dateRetourBrute)) : null;

                    $places = (int) ($data[8] ?? 0);

                    // --- EXTRACTION DU CODE POSTAL VIA REGEX ---
                    $codePostal = null;
                    $communeId = null;

                    // Recherche d'une séquence de 5 chiffres (format code postal FR) dans le libellé destination
                    if (preg_match('/\b(?:0[1-9]|[1-8]\d|9[0-8])\d{3}\b/', $destination, $matches)) {
                        $codePostal = $matches[0];
                        $commune = Commune::where('code_postal', $codePostal)->first();
                        if ($commune) {
                            $communeId = $commune->id;
                        }
                    }

                    // --- PERSISTENCE ---
                    // Synchronisation par numéro de mission unique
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
                    $count++;
                }

                DB::commit();
                fclose($handle);
                return back()->with('success', "$count missions importées et corrigées avec succès !");

            } catch (\Exception $e) {
                DB::rollBack();
                fclose($handle);
                Log::error("Erreur lors de l'import CSV : " . $e->getMessage());
                return back()->withErrors(['file' => "Erreur lors du traitement des données : " . $e->getMessage()]);
            }
        }

        return back()->withErrors(['file' => "Erreur de lecture du fichier."]);
    }
}
