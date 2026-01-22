<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
<<<<<<< HEAD
use Illuminate\Support\Facades\Storage;
=======
use Spatie\SimpleExcel\SimpleExcelReader;
use Carbon\Carbon;
>>>>>>> feature/import-excel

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
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv|max:10240',
        ]);

<<<<<<< HEAD
        if ($request->hasFile('file')) {
            try {
                $file = $request->file('file');
                $filename = 'artemis_import_' . now()->format('Ymd_His') . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('imports', $filename);

                Log::info("Fichier importé et stocké : " . $path);

                return back()->with('success', 'Le fichier a été téléchargé et est en attente de traitement.');

            } catch (\Exception $e) {
                Log::error("Erreur lors de l'upload : " . $e->getMessage());
                return back()->withErrors(['file' => "Erreur lors de l'enregistrement du fichier."]);
            }
=======
        if (!$request->hasFile('file')) {
            return back()->withErrors(['file' => 'Aucun fichier détecté']);
>>>>>>> feature/import-excel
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

            // Calcul durée
            $dureeHeures = null;
            if ($dateAller && $dateRetour) {
                $dureeHeures = $dateAller->diffInHours($dateRetour);
            }

            // Exemple opération string
            $categorieSlug = strtolower(str_replace(' ', '_', $categorie));

            // Stockage résultat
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

        return response()->json($resultats);
    }

    /**
     * Convertit une date texte en Carbon.
     */
    private function parseExcelDate($value)
    {
        if (!$value) return null;

        
        return Carbon::parse($value);
    }
}