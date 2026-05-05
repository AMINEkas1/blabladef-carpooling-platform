<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mission;
use App\Models\Commune;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date;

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

                    // Détection des colonnes par les headers
                    $mapping = $this->detectColumns($rows[0]);
                    
                    foreach ($rows as $index => $data) {
                        if ($index === 0 && $mapping['detected']) continue; // Skip header row if detected
                        
                        $numero = isset($data[$mapping['numero']]) ? trim($data[$mapping['numero']]) : null;
                        
                        // Sécurité : si le numéro ressemble à un header ou est vide, on passe
                        if (empty($numero) || str_contains(strtolower($numero), 'mission')) continue;

                        $destination = isset($data[$mapping['destination']]) ? trim($data[$mapping['destination']]) : '';
                        $label = isset($data[$mapping['label']]) ? trim($data[$mapping['label']]) : null;
                        
                        $dateAller = $this->parseDate($data[$mapping['date_aller']] ?? null);
                        $dateRetour = $this->parseDate($data[$mapping['date_retour']] ?? null);

                        $communeId = $this->findCommuneId($destination);

                        Mission::create([
                            'numero_mission' => $numero,
                            'label_mission' => $label,
                            'date_aller' => $dateAller,
                            'date_retour' => $dateRetour,
                            'destination_brute' => $destination,
                            'commune_id' => $communeId,
                            'places_libres' => 3
                        ]);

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
                // CSV logic remains similar but could use detectColumns too if we read first row
                $handle = fopen($file->getRealPath(), "r");
                $separator = ",";
                $firstLine = fgets($handle);
                rewind($handle);

                if (str_contains($firstLine, ';')) $separator = ";";
                
                $headers = fgetcsv($handle, 1000, $separator);
                $mapping = $this->detectColumns($headers);

                while (($data = fgetcsv($handle, 1000, $separator)) !== FALSE) {
                    $numero = isset($data[$mapping['numero']]) ? trim($data[$mapping['numero']]) : null;
                    if (empty($numero) || str_contains(strtolower($numero), 'mission')) continue;

                    $destination = isset($data[$mapping['destination']]) ? trim($data[$mapping['destination']]) : '';
                    $label = isset($data[$mapping['label']]) ? trim($data[$mapping['label']]) : null;
                    
                    $dateAller = $this->parseDate($data[$mapping['date_aller']] ?? null);
                    $dateRetour = $this->parseDate($data[$mapping['date_retour']] ?? null);

                    $communeId = $this->findCommuneId($destination);

                    Mission::create([
                        'numero_mission' => $numero,
                        'label_mission' => $label,
                        'date_aller' => $dateAller,
                        'date_retour' => $dateRetour,
                        'destination_brute' => $destination,
                        'commune_id' => $communeId,
                        'places_libres' => 3
                    ]);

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
                'resultats' => $resultats, // On affiche tout maintenant
                'total' => $count
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur import : " . $e->getMessage());
            return back()->withErrors(['file' => "Erreur : " . $e->getMessage()]);
        }
    }

    /**
     * Tente de détecter les index des colonnes basées sur les noms des headers.
     */
    private function detectColumns(array $headerRow)
    {
        $mapping = [
            'numero' => 1,      // Défaut B
            'label' => 2,       // Défaut C
            'date_aller' => 4,  // Défaut E
            'date_retour' => 5, // Défaut F
            'destination' => 7, // Défaut H
            'detected' => false
        ];

        foreach ($headerRow as $index => $value) {
            $val = strtolower(trim((string)$value));
            if (empty($val)) continue;

            if (str_contains($val, 'n°') || str_contains($val, 'numero') || str_contains($val, 'no mission')) {
                $mapping['numero'] = $index;
                $mapping['detected'] = true;
            } elseif (str_contains($val, 'label') || str_contains($val, 'libellé')) {
                $mapping['label'] = $index;
            } elseif (str_contains($val, 'aller') || (str_contains($val, 'date') && !str_contains($val, 'retour'))) {
                $mapping['date_aller'] = $index;
            } elseif (str_contains($val, 'retour')) {
                $mapping['date_retour'] = $index;
            } elseif (str_contains($val, 'destination') || str_contains($val, 'lieu')) {
                $mapping['destination'] = $index;
            }
        }

        return $mapping;
    }

    /**
     * Parse une date provenant d'Excel ou CSV de manière robuste.
     */
    private function parseDate($value)
    {
        if (empty($value)) return null;

        try {
            // Si c'est déjà un objet DateTime (Maatwebsite Excel peut le faire)
            if ($value instanceof \DateTimeInterface) {
                return $value->format('Y-m-d H:i:s');
            }

            // Si c'est un nombre (format brut Excel serial date)
            if (is_numeric($value) && $value > 40000 && $value < 60000) {
                return Date::excelToDateTimeObject($value)->format('Y-m-d H:i:s');
            }

            // Sinon on tente un parsing texte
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

        $codePostal = null;
        $commune = null;

        // 1. On cherche un code postal à 5 chiffres
        if (preg_match('/(\d{5})/', $destination, $matches)) {
            $codePostal = $matches[1];
            $nomVille = strtoupper(trim(str_replace($codePostal, '', $destination)));
            $nomVille = preg_replace('/[^A-Z]/', ' ', $nomVille);
            $nomVille = trim(preg_replace('/\s+/', ' ', $nomVille));

            $query = Commune::where('code_postal', $codePostal);

            if (!empty($nomVille)) {
                $commune = (clone $query)->where('nom', 'LIKE', '%' . $nomVille . '%')->first();
            }

            if (!$commune) {
                $commune = $query->first();
            }
        } 
        // 2. Fallback pour les codes postaux à 4 chiffres (Excel qui a sauté le 0 initial)
        elseif (preg_match('/^\b(\d{4})\b$/', trim($destination), $matches)) {
            $codePostal = str_pad($matches[1], 5, '0', STR_PAD_LEFT);
            $commune = Commune::where('code_postal', $codePostal)->first();
        }

        return $commune?->code_commune_insee ?? $commune?->id;
    }
}
