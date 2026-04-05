<?php

namespace App\Services\Demandes;

use Carbon\Carbon;

class DemandeDateChecker
{
    private float $durationToleranceHours = 0.5;

    /**
     * Vérifie toutes les demandes pour les erreurs de date
     */
    public function checkAll(array $demandes): array
    {
        $errors = [];

        foreach ($demandes as $index => $d) {
            $singleErrors = $this->checkSingle($d);

            if (!empty($singleErrors)) {
                $errors[] = [
                    'index' => $index,
                    'label' => $d['label'] ?? null,
                    'errors' => $singleErrors,
                ];
            }
        }

        return $errors;
    }

    /**
     * Vérifie une seule demande pour les erreurs de date
     */
    public function checkSingle(array $demande): array
    {
        $errors = [];

        $aller = $demande['date_aller_dt'] ?? null;
        $retour = $demande['date_retour_dt'] ?? null;

        if (!$aller instanceof Carbon) {
            $errors[] = "date_aller invalide";
        }

        if (!$retour instanceof Carbon) {
            $errors[] = "date_retour invalide";
        }

        if ($aller instanceof Carbon && $retour instanceof Carbon) {
            if ($retour->lessThanOrEqualTo($aller)) {
                $errors[] = "date_retour <= date_aller";
            }

            $declared = $demande['duree_heures'] ?? null;

            if ($declared !== null) {
                $diffHours = $aller->diffInMinutes($retour) / 60;

                if (abs($diffHours - floatval($declared)) > $this->durationToleranceHours) {
                    $errors[] = "Durée incohérente (calcul={$diffHours}h, déclaré={$declared}h)";
                }
            }
        }

        return $errors;
    }

    /**
     * Regroupe les demandes par code postal dont les dates de départ et retour
     * sont proches selon une tolérance delta (en heures)
     */
    public function findGroupsByDateProximityByPostalCode(array $demandes, float $deltaHours = 24): array
{
    $results = [];
    $groups = collect($demandes)->groupBy(fn($d) => $d['postal_code'] ?? 'UNKNOWN');

    foreach ($groups as $postalCode => $group) {
        // 1. TRIER (comme demandé par le prof)
        $sorted = $group->sortBy(fn($d) => $d['date_aller_dt']?->timestamp)->values();
        $n = $sorted->count();

        for ($i = 0; $i < $n; $i++) {
            $trajetA = $sorted[$i];

            for ($j = $i + 1; $j < $n; $j++) {
                $trajetB = $sorted[$j];

                // Étape 1 : Écart au départ
                $ecartDepart = $trajetA['date_aller_dt']->diffInMinutes($trajetB['date_aller_dt']) / 60;

                // OPTIMISATION CRITIQUE (Le fameux BREAK)
                if ($ecartDepart > $deltaHours) {
                    break; // On sort de la boucle j, on passe au prochain i
                }

                // Étape 2 : Écart à l'arrivée (Valeur absolue)
                $ecartArrivee = abs($trajetA['date_retour_dt']->diffInMinutes($trajetB['date_retour_dt']) / 60);

                // Étape 3 : Validation
                if ($ecartArrivee <= $deltaHours) {
                    $results[$postalCode][] = [
                        'paires' => [$trajetA['label'], $trajetB['label']],
                        'ecart_depart' => $ecartDepart,
                        'ecart_arrivee' => $ecartArrivee
                    ];
                }
            }
        }
    }

    return $results;
}
}
