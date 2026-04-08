<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mission;
use App\Models\Commune;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class MissionImportController extends Controller
{
    public function show()
    {
        return view('missions.import');
    }

    public function store(Request $request)
    {
        set_time_limit(300);

        $request->validate([
            'file' => 'required|mimes:csv,txt,xlsx,xls'
        ]);

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();

        $count = 0;
        $resultats = [];

        DB::beginTransaction();

        try {

            if (in_array($extension, ['xlsx', 'xls'])) {

                $rows = Excel::toArray([], $file)[0];

                foreach ($rows as $index => $data) {

                    if ($index === 0) continue;

                    if (!isset($data[7]) || !isset($data[1])) continue;

                    $numero = trim($data[1]);
                    if (empty($numero)) continue;

                    $destination = trim($data[7]);

                    $dateAller = !empty($data[4])
                        ? date('Y-m-d H:i:s', strtotime($data[4]))
                        : null;

                    $dateRetour = !empty($data[5])
                        ? date('Y-m-d H:i:s', strtotime($data[5]))
                        : null;

                    $codePostal = null;
                    $communeId = null;

                    if (preg_match('/\b\d{5}\b/', $destination, $matches)) {
                        $codePostal = $matches[0];
                        $commune = Commune::where('code_postal', $codePostal)->first();
                        $communeId = $commune?->id;
                    }

                    Mission::updateOrCreate(
                        ['numero_mission' => $numero],
                        [
                            'date_aller' => $dateAller,
                            'date_retour' => $dateRetour,
                            'destination_brute' => $destination,
                            'commune_id' => $communeId
                        ]
                    );

                    $resultats[] = [
                        'numero' => $numero,
                        'destination' => $destination,
                        'date_aller' => $dateAller,
                        'date_retour' => $dateRetour
                    ];

                    $count++;
                }
            }

            else {

                $handle = fopen($file->getRealPath(), "r");

                $separator = ",";
                $headers = fgetcsv($handle, 1000, ",");

                if (count($headers) <= 1) {
                    rewind($handle);
                    $headers = fgetcsv($handle, 1000, ";");
                    $separator = ";";
                }

                while (($data = fgetcsv($handle, 1000, $separator)) !== FALSE) {

                    if (!isset($data[7]) || !isset($data[1])) continue;

                    $numero = trim($data[1]);
                    if (empty($numero)) continue;

                    $destination = trim($data[7]);

                    $dateAller = !empty($data[4])
                        ? date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $data[4])))
                        : null;

                    $dateRetour = !empty($data[5])
                        ? date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $data[5])))
                        : null;

                    $codePostal = null;
                    $communeId = null;

                    if (preg_match('/\b\d{5}\b/', $destination, $matches)) {
                        $codePostal = $matches[0];
                        $commune = Commune::where('code_postal', $codePostal)->first();
                        $communeId = $commune?->id;
                    }

                    Mission::updateOrCreate(
                        ['numero_mission' => $numero],
                        [
                            'date_aller' => $dateAller,
                            'date_retour' => $dateRetour,
                            'destination_brute' => $destination,
                            'commune_id' => $communeId
                        ]
                    );

                    $resultats[] = [
                        'numero' => $numero,
                        'destination' => $destination,
                        'date_aller' => $dateAller,
                        'date_retour' => $dateRetour
                    ];

                    $count++;
                }

                fclose($handle);
            }

            DB::commit();

            return view('missions.resultats', [
                'resultats' => array_slice($resultats, 0, 100),
                'total' => $count
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error("Erreur import : " . $e->getMessage());

            return back()->withErrors([
                'file' => "Erreur : " . $e->getMessage()
            ]);
        }
    }
}