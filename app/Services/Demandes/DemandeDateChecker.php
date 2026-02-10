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
        $groupsByProximity = [];

        $groups = collect($demandes)->groupBy(fn($d) => $d['postal_code'] ?? 'UNKNOWN');

        foreach ($groups as $postalCode => $group) {
            $sorted = $group->sortBy(fn($d) => $d['date_aller_dt']?->timestamp ?? PHP_INT_MAX)->values();

            $usedIndexes = [];

            for ($i = 0; $i < $sorted->count(); $i++) {
                if (in_array($i, $usedIndexes)) {
                    continue;
                }

                $current = $sorted[$i];
                $currentStart = $current['date_aller_dt'] ?? null;
                $currentEnd = $current['date_retour_dt'] ?? null;

                if (!$currentStart || !$currentEnd) {
                    continue;
                }

                $groupProximity = [$current['label'] ?? null];
                $usedIndexes[] = $i;

                for ($j = $i + 1; $j < $sorted->count(); $j++) {
                    if (in_array($j, $usedIndexes)) {
                        continue;
                    }

                    $next = $sorted[$j];
                    $nextStart = $next['date_aller_dt'] ?? null;
                    $nextEnd = $next['date_retour_dt'] ?? null;

                    if (!$nextStart || !$nextEnd) {
                        continue;
                    }

                    // Vérifie si départ et retour sont proches dans la tolérance delta
                    if (
                        abs($currentStart->diffInHours($nextStart)) <= $deltaHours &&
                        abs($currentEnd->diffInHours($nextEnd)) <= $deltaHours
                    ) {
                        $groupProximity[] = $next['label'] ?? null;
                        $usedIndexes[] = $j;
                    }
                }

                if (count($groupProximity) > 1) {
                    $groupsByProximity[$postalCode][] = $groupProximity;
                }
            }
        }

        return $groupsByProximity;
    }
}
