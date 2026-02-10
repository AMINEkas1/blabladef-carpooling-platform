<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Spatie\SimpleExcel\SimpleExcelReader;
use Carbon\Carbon;
use App\Services\Demandes\DemandeAnalysisService;

class ImportController extends Controller
{
    /**
     * Affiche la page d'import.
     */
    public function show()
    {
        return view('import.index');
    }

    /**
     * Traite le fichier uploadé.
     */
    public function store(Request $request, DemandeAnalysisService $analysisService)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv|max:10240',
        ]);

        if (!$request->hasFile('file')) {
            return back()->withErrors(['file' => 'Aucun fichier détecté']);
        }

        $file = $request->file('file');
        Log::info("Fichier importé : " . $file->getClientOriginalName());

        // Lecture du fichier Excel avec Spatie
        $rows = SimpleExcelReader::create(
            $file->getRealPath(),
            $file->getClientOriginalExtension()
        )->getRows();

        $resultats = [];
        $index = 0;

        foreach ($rows as $row) {

            // Ignorer la ligne d'en-tête
            if ($index === 0) {
                $index++;
                continue;
            }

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
    }
}
