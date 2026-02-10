<?php

namespace App\Services\Demandes;

class DemandeSorter
{
    public function sortByPostalCodeThenDate(array $demandes): array
    {
        return collect($demandes)
            ->sortBy(function ($d) {
                $cp = $d['postal_code'] ?? '99999';
                $aller = $d['date_aller_dt'] ?? null;

                $dateKey = $aller ? $aller->timestamp : PHP_INT_MAX;

                return $cp . '_' . str_pad((string) $dateKey, 20, '0', STR_PAD_LEFT);
            })
            ->values()
            ->toArray();
    }

    public function groupByPostalCode(array $demandes): array
    {
        return collect($demandes)
            ->groupBy(fn($d) => $d['postal_code'] ?? 'UNKNOWN')
            ->map(fn($group) => $group->values()->toArray())
            ->toArray();
    }
}
