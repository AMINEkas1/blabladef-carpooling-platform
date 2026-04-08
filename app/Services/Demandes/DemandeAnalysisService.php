<?php

namespace App\Services\Demandes;

class DemandeAnalysisService
{
    public function __construct(
        private DemandeNormalizer $normalizer,
        private DemandeSorter $sorter,
        private DemandeDateChecker $dateChecker
    ) {}

    public function analyze(array $rawDemandes): array
    {
        // 1) normalize
        $normalized = $this->normalizer->normalizeAll($rawDemandes);

        // 2) sort
        $sorted = $this->sorter->sortByPostalCodeThenDate($normalized);

        // 3) group by postal code
        $grouped = $this->sorter->groupByPostalCode($sorted);

        // 4) date checks
        $dateErrors = $this->dateChecker->checkAll($normalized);

        // 5) group by proximity (ancien overlaps remplacé)
        $groupsByProximity = $this->dateChecker->findGroupsByDateProximityByPostalCode($normalized, 24);

        // On retire Carbon avant JSON
        $normalizedClean = $this->removeCarbonFields($normalized);
        $sortedClean = $this->removeCarbonFields($sorted);
        $groupedClean = [];

        foreach ($grouped as $cp => $items) {
            $groupedClean[$cp] = $this->removeCarbonFields($items);
        }

        return [
            'count' => count($normalizedClean),
            'sorted' => $sortedClean,
            'grouped_by_postal_code' => $groupedClean,
            'date_errors' => $dateErrors,
            'groups_by_proximity' => $groupsByProximity,
        ];
    }

    private function removeCarbonFields(array $demandes): array
    {
        foreach ($demandes as &$d) {
            unset($d['date_aller_dt'], $d['date_retour_dt']);
        }
        return $demandes;
    }
}
