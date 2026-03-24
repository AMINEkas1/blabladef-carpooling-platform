<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mission;
use App\Models\Commune;
use Illuminate\Support\Facades\DB;

class MissionImportController extends Controller
{
    // Affiche le formulaire (tu devras créer la vue)
    public function show()
    {
        return view('missions.import');
    }

    // Traite le fichier Excel (CSV)
    public function store(Request $request)
    {
        set_time_limit(300);
        $request->validate(['file' => 'required|mimes:csv,txt']);

        $file = $request->file('file');
        $path = $file->getRealPath();

        if (($handle = fopen($path, "r")) !== FALSE) {

            $separator = ",";
            $raw_headers = fgetcsv($handle, 1000, ",");
            if (count($raw_headers) <= 1) {
                rewind($handle);
                $raw_headers = fgetcsv($handle, 1000, ";");
                $separator = ";";
            }

            $count = 0;
            \Illuminate\Support\Facades\DB::beginTransaction();

            while (($data = fgetcsv($handle, 1000, $separator)) !== FALSE) {
                if (!isset($data[7]) || !isset($data[1])) continue;

                $numero = trim($data[1]);
                if (empty($numero) || str_contains(strtolower(mb_convert_encoding($numero, 'UTF-8', 'ISO-8859-1')), 'n')) continue;

                $label = isset($data[2]) ? mb_convert_encoding(trim($data[2]), 'UTF-8', 'ISO-8859-1') : null;
                $destination = isset($data[7]) ? mb_convert_encoding(trim($data[7]), 'UTF-8', 'ISO-8859-1') : null;

                // --- LE FIX DES DATES EST ICI ---
                $dateAllerBrute = trim($data[4] ?? '');
                $dateAllerBrute = str_replace('/', '-', $dateAllerBrute);
                $dateAller = !empty($dateAllerBrute) ? date('Y-m-d H:i:s', strtotime($dateAllerBrute)) : null;

                $dateRetourBrute = trim($data[5] ?? '');
                $dateRetourBrute = str_replace('/', '-', $dateRetourBrute);
                $dateRetour = !empty($dateRetourBrute) ? date('Y-m-d H:i:s', strtotime($dateRetourBrute)) : null;

                $places = (int) ($data[8] ?? 0);

                $codePostal = null;
                $communeId = null;

                if (preg_match('/\b(?:0[1-9]|[1-8]\d|9[0-8])\d{3}\b/', $destination, $matches)) {
                    $codePostal = $matches[0];
                    $commune = \App\Models\Commune::where('code_postal', $codePostal)->first();
                    if ($commune) {
                        $communeId = $commune->id;
                    }
                }

                // --- ENREGISTREMENT ---
                \App\Models\Mission::updateOrCreate(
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

            \Illuminate\Support\Facades\DB::commit();
            fclose($handle);

            return back()->with('success', "$count missions importées et corrigées avec succès !");
        }
        return back()->withErrors(['file' => "Erreur de lecture du fichier."]);
    }
}
