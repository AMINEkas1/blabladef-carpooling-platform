<?php

namespace App\Services\Demandes;

use Carbon\Carbon;

class DemandeDateChecker
{
    private float $durationToleranceHours = 0.5;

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

    public function findOverlapsByPostalCode(array $demandes): array
    {
        $overlaps = [];

        $groups = collect($demandes)->groupBy(fn($d) => $d['postal_code'] ?? 'UNKNOWN');

        foreach ($groups as $postalCode => $group) {

            $sorted = $group->sortBy(function ($d) {
                $aller = $d['date_aller_dt'] ?? null;
                return $aller ? $aller->timestamp : PHP_INT_MAX;
            })->values();

            for ($i = 0; $i < $sorted->count() - 1; $i++) {

                $current = $sorted[$i];
                $next = $sorted[$i + 1];

                $currentStart = $current['date_aller_dt'] ?? null;
                $currentEnd = $current['date_retour_dt'] ?? null;
                $nextStart = $next['date_aller_dt'] ?? null;
                $nextEnd = $next['date_retour_dt'] ?? null;

                if (!$currentStart || !$currentEnd || !$nextStart || !$nextEnd) {
                    continue;
                }

                // overlap si current.end > next.start
                if ($currentEnd->gt($nextStart)) {
                    $overlaps[] = [
                        'postal_code' => $postalCode,
                        'demande_1' => $current['label'] ?? null,
                        'demande_2' => $next['label'] ?? null,
                        'interval_1' => [
                            $current['date_aller'] ?? null,
                            $current['date_retour'] ?? null
                        ],
                        'interval_2' => [
                            $next['date_aller'] ?? null,
                            $next['date_retour'] ?? null
                        ],
                    ];
                }
            }
        }

        return $overlaps;
    }
}
