<?php

namespace App\Services\Demandes;

class DemandeNormalizer
{
    public function normalize(array $demande): array
    {
        $demande['postal_code'] = DemandePostalCodeExtractor::extract($demande['destination'] ?? null);

        $demande['date_aller_dt'] = DemandeDateParser::tryParse($demande['date_aller'] ?? null);
        $demande['date_retour_dt'] = DemandeDateParser::tryParse($demande['date_retour'] ?? null);

        $demande['duree_heures'] = isset($demande['duree_heures'])
            ? floatval($demande['duree_heures'])
            : null;

        return $demande;
    }

    public function normalizeAll(array $demandes): array
    {
        return collect($demandes)
            ->map(fn($d) => $this->normalize($d))
            ->values()
            ->toArray();
    }
}
