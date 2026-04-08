<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
<<<<<<< HEAD
use Illuminate\Support\Facades\Log;
use Spatie\SimpleExcel\SimpleExcelReader;
use Carbon\Carbon;
use App\Services\Demandes\DemandeAnalysisService;
=======
use App\Models\Commune;
>>>>>>> 415dec7d6bd92492d427d3cdbe6a60618e126b26

class ImportController extends Controller
{
    public function show() { return view('import.index'); }

<<<<<<< HEAD
    /**
     * Traite le fichier uploadé.
     */
    public function store(Request $request, DemandeAnalysisService $analysisService)
=======
    public function store(Request $request)
>>>>>>> 415dec7d6bd92492d427d3cdbe6a60618e126b26
    {
        // On met 20 minutes car le fichier fait 39 000 lignes
        set_time_limit(1200);

        $request->validate(['file' => 'required']);
        $file = $request->file('file');
        $path = $file->getRealPath();

        if (($handle = fopen($path, "r")) !== FALSE) {
            // 1. Lire les en-têtes et nettoyer les guillemets
            $headers = fgetcsv($handle, 1000, ",");
            $headers = array_map(fn($h) => strtolower(trim(str_replace('"', '', $h))), $headers);

            $count = 0;
            // On utilise DB::beginTransaction pour aller beaucoup plus vite
            \DB::beginTransaction();

            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                if (count($headers) !== count($data)) continue;
                $row = array_combine($headers, $data);

                $nom = strtoupper(trim(str_replace('"', '', $row['nom_de_la_commune'] ?? '')));
                $cp  = str_pad(preg_replace('/[^0-9]/', '', str_replace('"', '', $row['code_postal'] ?? '')), 5, '0', STR_PAD_LEFT);

                // PERFORMANCE : On saute la ligne si elle existe déjà pour gagner du temps et de la mémoire
                // On ne fait l'insertion QUE si la commune n'existe pas encore
                $exists = Commune::where('nom_de_la_commune', $nom)
                                ->where('code_postal', $cp)
                                ->exists();

                if (!$exists && $nom && $cp) {
                    $lat = trim(str_replace('"', '', $row['latitude'] ?? ''));
                    $lon = trim(str_replace('"', '', $row['longitude'] ?? ''));

                    Commune::create([
                        'nom_de_la_commune' => $nom,
                        'code_postal'       => $cp,
                        'latitude'          => is_numeric($lat) ? (float)$lat : null,
                        'longitude'         => is_numeric($lon) ? (float)$lon : null,
                    ]);
                    $count++;

                    if ($count % 500 == 0) {
                        \DB::commit();
                        \DB::beginTransaction();
                    }
                }
            }
            \DB::commit(); // Validation finale
            fclose($handle);

<<<<<<< HEAD
            // Extraction colonnes par NOM
            $label       = $row['Label mission'] ?? null;
            $categorie   = $row['Catégorisation'] ?? null;
            $dateAller   = $this->parseExcelDate($row['Date effet à obtenir aller'] ?? null);
            $dateRetour  = $this->parseExcelDate($row['Date effet à obtenir retour'] ?? null);
            $destination = strtoupper(trim($row['Destination'] ?? ''));
            $statut      = $row['Statut'] ?? null;
            $antenne     = $row['Antenne'] ?? null;

            // Calcul durée (⚠️ mieux en minutes)
            $dureeHeures = null;
            if ($dateAller && $dateRetour) {
                $dureeHeures = $dateAller->diffInMinutes($dateRetour) / 60;
            }

            // slug categorie
            $categorieSlug = $categorie
                ? strtolower(str_replace(' ', '_', $categorie))
                : null;

            $resultats[] = [
                'label'          => $label,
                'categorie'      => $categorie,
                'categorie_slug' => $categorieSlug,
                'destination'    => $destination,
                'date_aller'     => $dateAller?->format('d/m/Y H:i'),
                'date_retour'    => $dateRetour?->format('d/m/Y H:i'),
                'duree_heures'   => $dureeHeures,
                'statut'         => $statut,
                'antenne'        => $antenne
            ];

            $index++;
        }

        // 🔥 ICI : analyse + tri + check
        $analysis = $analysisService->analyze($resultats);

        return response()->json($analysis);
    }

    /**
     * Convertit une date texte en Carbon.
     */
    private function parseExcelDate($value)
    {
        if (!$value) return null;

        try {
            return Carbon::parse($value);
        } catch (\Exception $e) {
            return null;
        }
=======
            return back()->with('success', "Importation réussie : $count communes traitées et synchronisées !");
        }
        return back()->withErrors(['file' => "Erreur lors de la lecture du fichier."]);
>>>>>>> 415dec7d6bd92492d427d3cdbe6a60618e126b26
    }
}
