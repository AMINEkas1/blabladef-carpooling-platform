<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mission;
use App\Models\Commune;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\SimpleExcel\SimpleExcelReader;

class MissionImportController extends Controller
{
    public function show()
    {
        return view('missions.import');
    }

    public function store(Request $request)
    {
        set_time_limit(300);
        $request->validate(['file' => 'required|mimes:csv,txt,xlsx,xls']);

        $file      = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());

        $count     = 0;
        $resultats = [];

        DB::beginTransaction();

        try {
            // -------------------------------------------------------
            // LECTURE DES LIGNES selon le format
            // -------------------------------------------------------
            if (in_array($extension, ['xlsx', 'xls'])) {
                $tmpPath = $file->getRealPath();
                $newPath = $tmpPath . '.' . $extension;
                copy($tmpPath, $newPath);

                $reader = SimpleExcelReader::create($newPath)->noHeaderRow();

                $rows = $reader->getRows()
                    ->skip(1)
                    ->map(fn($row) => array_values($row))
                    ->toArray();

                $reader->close();
                try { unlink($newPath); } catch (\Exception $e) { /* ignoré */ }

            } else {
                $path   = $file->getRealPath();
                $handle = fopen($path, "r");

                $separator   = ",";
                $raw_headers = fgetcsv($handle, 1000, ",");
                if (count($raw_headers) <= 1) {
                    rewind($handle);
                    $raw_headers = fgetcsv($handle, 1000, ";");
                    $separator   = ";";
                }

                $rows = [];
                while (($data = fgetcsv($handle, 1000, $separator)) !== FALSE) {
                    $rows[] = $data;
                }
                fclose($handle);
            }

            // -------------------------------------------------------
            // HELPER : parse une date quelle que soit sa forme
            // (string CSV  OU  DateTimeImmutable depuis Excel)
            // -------------------------------------------------------
            $parseDate = function ($val): ?string {
                if (empty($val)) return null;
                if ($val instanceof \DateTimeInterface) {
                    return $val->format('Y-m-d H:i:s');
                }
                $d  = str_replace('/', '-', trim((string) $val));
                $ts = strtotime($d);
                return $ts ? date('Y-m-d H:i:s', $ts) : null;
            };

            // -------------------------------------------------------
            // TRAITEMENT LIGNE PAR LIGNE
            // -------------------------------------------------------
            foreach ($rows as $data) {

                if (!isset($data[7]) || empty($data[1])) continue;

                $numero = trim((string) $data[1]);

                $decode = function ($val): ?string {
                    if ($val === null) return null;
                    $str = (string) $val;
                    return mb_detect_encoding($str, 'UTF-8', true)
                        ? $str
                        : mb_convert_encoding($str, 'UTF-8', 'ISO-8859-1');
                };

                $label       = isset($data[2]) ? $decode(trim((string) $data[2])) : null;
                $destination = isset($data[7]) ? $decode(trim((string) $data[7])) : null;

                // -------------------------------------------------------
                // GESTION DES DATES (CSV string + Excel DateTimeImmutable)
                // -------------------------------------------------------
                $dateAller  = $parseDate($data[4] ?? null);
                $dateRetour = $parseDate($data[5] ?? null);

                // -------------------------------------------------------
                // LIAISON COMMUNE — 4 stratégies en cascade
                // -------------------------------------------------------
                $codePostal = null;
                $communeId  = null;
                $commune    = null;

                if ($destination && preg_match('/\b(?:0[1-9]|[1-8]\d|9[0-8])\d{3}\b/', $destination, $matchesCP)) {
                    $codePostal = $matchesCP[0];

                    // Stratégie 1 : code postal exact + coords GPS
                    $commune = Commune::where('code_postal', $codePostal)
                        ->whereNotNull('latitude')
                        ->whereNotNull('longitude')
                        ->first();

                    // Stratégie 2 : nom de ville extrait après le code postal
                    if (!$commune) {
                        if (preg_match(
                            '/\b' . preg_quote($codePostal, '/') . '\s+([A-Z][A-Z\s\-]{2,}?)(?:\s*$|\s+\d)/u',
                            $destination,
                            $matchesVille
                        )) {
                            $nomVille = trim($matchesVille[1]);
                            $commune  = Commune::where('nom', $nomVille)
                                ->whereNotNull('latitude')
                                ->first();
                            if (!$commune) {
                                $commune = Commune::where('nom', 'like', $nomVille . '%')
                                    ->whereNotNull('latitude')
                                    ->first();
                            }
                        }
                    }

                    // Stratégie 3 : mots majuscules exacts (4+ lettres), triés par longueur
                    if (!$commune) {
                        preg_match_all('/\b([A-Z]{4,})\b/', $destination, $allMots);
                        $mots = array_unique($allMots[1]);
                        usort($mots, fn($a, $b) => strlen($b) - strlen($a));
                        $ignored = ['BASE', 'AERIENNE', 'CENTRE', 'ROUTE', 'CAMP', 'QUARTIER', 'ARMEE'];
                        foreach ($mots as $mot) {
                            if (in_array($mot, $ignored)) continue;
                            $commune = Commune::where('nom', $mot)
                                ->whereNotNull('latitude')
                                ->first();
                            if ($commune) break;
                        }
                    }

                    // Stratégie 4 : fallback sans coords
                    if (!$commune) {
                        $commune = Commune::where('code_postal', $codePostal)->first();
                    }

                    $communeId = $commune?->code_commune_insee;
                }

                // -------------------------------------------------------
                // SAUVEGARDE
                // -------------------------------------------------------
                Mission::updateOrCreate(
                    ['numero_mission' => $numero],
                    [
                        'label_mission'       => $label,
                        'date_aller'          => $dateAller,
                        'date_retour'         => $dateRetour,
                        'destination_brute'   => $destination,
                        'places_libres'       => (int) ($data[8] ?? 0),
                        'code_postal_extrait' => $codePostal,
                        'commune_id'          => $communeId,
                    ]
                );

                $resultats[] = [
                    'numero'        => $numero,
                    'destination'   => $destination,
                    'date_aller'    => $dateAller,
                    'date_retour'   => $dateRetour,
                    'lie_a_commune' => $communeId
                        ? ' ' . ($commune->nom ?? $communeId)
                        : ' Non lié',
                ];

                $count++;
            }

            DB::commit();

            return view('missions.resultats', [
                'resultats' => array_slice($resultats, 0, 100),
                'total'     => $count,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur import missions : " . $e->getMessage(), [
                'ligne'   => $e->getLine(),
                'fichier' => $e->getFile(),
            ]);
            return back()->withErrors(['file' => "Erreur : " . $e->getMessage()]);
        }
    }
}