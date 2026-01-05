<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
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
        // Validation du fichier (Excel ou Csv)
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        if($request->hasFile('file')) {
            $file = $request->file('file');

            Log::info("Fichier importé");



            return back()->with('success', 'Le fichier a été importé avec succès.');
        }
        
        return back()->withErrors(['file' => 'Aucun fichier détecté']);
    }
}
