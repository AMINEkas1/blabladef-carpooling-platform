<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mission;
use App\Models\Commune;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class MissionImportController extends Controller
{
    private $communesCache = null;

    public function show()
    {
        return view('missions.import');
    }

    private function getCommunes()
    {
        if ($this->communesCache === null) {
            $this->communesCache = Commune::all()->map(function($c) {
                return (object)[
                    'id' => $c->code_commune_insee,
                    'nom' => Str::ascii(mb_strtoupper($c->nom, 'UTF-8')),
                    'cp' => $c->code_postal
                ];
            });
        }
        return $this->communesCache;
    }

    public function store(Request $request)
    {
        set_time_limit(600);

        $request->validate([
            'file' => 'required|mimes:csv,txt,xlsx,xls,bin'
        ]);

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();

        $count = 0;
        $resultats = [];

        DB::beginTransaction();

        try {
            Mission::query()->delete();

            if (in_array($extension, ['xlsx', 'xls', 'bin'])) {
                $sheets = Excel::toArray([], $file);
                foreach ($sheets as $rows) {
                    if (empty($rows)) continue;

                    $mapping = $this->detectColumns($rows[0]);
                    
                    foreach ($rows as $index => $data) {
                        if ($index === 0 && $mapping['detected']) continue; 
                        
                        $numero = isset($data[$mapping['numero']]) ? trim($data[$mapping['numero']]) : null;
                        if (empty($numero)) continue;

                        $destination = isset($data[$mapping['destination']]) ? trim($data[$mapping['destination']]) : '';
                        $label = isset($data[$mapping['label']]) ? trim($data[$mapping['label']]) : null;
                        
                        $dateAller = $this->parseDate($data[$mapping['date_aller']] ?? null);
                        $dateRetour = $this->parseDate($data[$mapping['date_retour']] ?? null);

                        $communeId = $this->findCommuneId($destination);

                        Mission::updateOrCreate(
                            ['numero_mission' => $numero],
                            [
                                'label_mission' => $label,
                                'date_aller' => $dateAller,
                                'date_retour' => $dateRetour,
                                'destination_brute' => $destination,
                                'commune_id' => $communeId,
                                'places_libres' => 3
                            ]
                        );

                        $resultats[] = [
                            'numero' => $numero,
                            'destination' => $destination,
                            'date_aller' => $dateAller,
                            'date_retour' => $dateRetour,
                            'commune_trouvee' => !empty($communeId)
                        ];
                        $count++;
                    }
                }
            }
            else {
                // CSV logic
                $handle = fopen($file->getRealPath(), "r");
                $separator = ",";
                $firstLine = fgets($handle);
                rewind($handle);

                if (str_contains($firstLine, ';')) $separator = ";";
                
                $headers = fgetcsv($handle, 1000, $separator);
                $mapping = $this->detectColumns($headers);

                while (($data = fgetcsv($handle, 1000, $separator)) !== FALSE) {
                    $numero = isset($data[$mapping['numero']]) ? trim($data[$mapping['numero']]) : null;
                    if (empty($numero)) continue;

                    $destination = isset($data[$mapping['destination']]) ? trim($data[$mapping['destination']]) : '';
                    $label = isset($data[$mapping['label']]) ? trim($data[$mapping['label']]) : null;
                    
                    $dateAller = $this->parseDate($data[$mapping['date_aller']] ?? null);
                    $dateRetour = $this->parseDate($data[$mapping['date_retour']] ?? null);

                    $communeId = $this->findCommuneId($destination);

                    Mission::updateOrCreate(
                        ['numero_mission' => $numero],
                        [
                            'label_mission' => $label,
                            'date_aller' => $dateAller,
                            'date_retour' => $dateRetour,
                            'destination_brute' => $destination,
                            'commune_id' => $communeId,
                            'places_libres' => 3
                        ]
                    );

                    $resultats[] = [
                        'numero' => $numero,
                        'destination' => $destination,
                        'date_aller' => $dateAller,
                        'date_retour' => $dateRetour,
                        'commune_trouvee' => !empty($communeId)
                    ];
                    $count++;
                }
                fclose($handle);
            }

            DB::commit();
            return view('missions.resultats', [
                'resultats' => $resultats,
                'total' => $count
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur import : " . $e->getMessage());
            return back()->withErrors(['file' => "Erreur : " . $e->getMessage()]);
        }
    }

    private function detectColumns(array $headerRow)
    {
        $mapping = [
            'numero' => 1,
            'label' => 2,
            'date_aller' => 4,
            'date_retour' => 5,
            'destination' => 7,
            'detected' => false
        ];

        foreach ($headerRow as $index => $value) {
            $val = Str::ascii(strtolower(trim((string)$value)));
            if (empty($val)) continue;

            // 1. On détecte d'abord le LABEL/NOM pour éviter qu'il ne soit pris pour un numéro
            if (str_contains($val, 'label') || str_contains($val, 'libelle') || str_contains($val, 'nom') || str_contains($val, 'objet')) {
                $mapping['label'] = $index;
            } 
            // 2. On détecte le NUMÉRO (plus sélectif)
            elseif (str_contains($val, 'n°') || str_contains($val, 'num') || str_contains($val, 'id') || $val === 'no' || $val === 'n') {
                $mapping['numero'] = $index;
                $mapping['detected'] = true;
            }
            // 3. Détection des dates
            elseif (str_contains($val, 'aller') || (str_contains($val, 'date') && !str_contains($val, 'retour'))) {
                $mapping['date_aller'] = $index;
            } elseif (str_contains($val, 'retour')) {
                $mapping['date_retour'] = $index;
            } 
            // 4. Détection de la destination
            elseif (str_contains($val, 'destination') || str_contains($val, 'lieu') || str_contains($val, 'ville') || str_contains($val, 'arrivee')) {
                $mapping['destination'] = $index;
            }
        }

        return $mapping;
    }

    private function parseDate($value)
    {
        if (empty($value)) return null;

        try {
            if ($value instanceof \DateTimeInterface) {
                return $value->format('Y-m-d H:i:s');
            }
            if (is_numeric($value) && $value > 40000 && $value < 60000) {
                return Date::excelToDateTimeObject($value)->format('Y-m-d H:i:s');
            }
            $cleanValue = str_replace('/', '-', (string)$value);
            $ts = strtotime($cleanValue);
            return $ts ? date('Y-m-d H:i:s', $ts) : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    private function findCommuneId($destination)
    {
        if (empty($destination)) return null;

        $normDest = Str::ascii(mb_strtoupper(trim($destination), 'UTF-8'));
        
        $cp = null;
        if (preg_match('/(\d{4,5})/', $normDest, $matches)) {
            $cp = $matches[1];
        }

        $nom = $normDest;
        if ($cp) $nom = str_replace($cp, '', $normDest);
        $nom = preg_replace('/[^A-Z]/', ' ', $nom);
        $nom = trim(preg_replace('/\s+/', ' ', $nom));

        $communes = $this->getCommunes();

        if ($cp && $nom) {
            $cpPadded = str_pad($cp, 5, '0', STR_PAD_LEFT);
            foreach ($communes as $c) {
                if (($c->cp === $cp || $c->cp === $cpPadded) && (str_contains($nom, $c->nom) || str_contains($c->nom, $nom))) {
                    return $c->id;
                }
            }
        }

        if ($nom) {
            foreach ($communes as $c) {
                if ($c->nom === $nom) return $c->id;
            }
            if (strlen($nom) > 3) {
                foreach ($communes as $c) {
                    if (str_contains($nom, $c->nom) || str_contains($c->nom, $nom)) return $c->id;
                }
            }
        }

        if ($cp) {
            $cpPadded = str_pad($cp, 5, '0', STR_PAD_LEFT);
            foreach ($communes as $c) {
                if ($c->cp === $cp || $c->cp === $cpPadded) return $c->id;
            }
        }

        return null;
    }
}
