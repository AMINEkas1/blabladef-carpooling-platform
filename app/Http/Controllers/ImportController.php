<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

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
     * Traite le fichier uploadé
     */
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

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
        }
        
        return back()->withErrors(['file' => 'Aucun fichier détecté']);
    }
}