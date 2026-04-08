<?php

namespace App\Services\Demandes;

class DemandePostalCodeExtractor
{
    public static function extract(?string $destination): ?string
    {
        if ($destination === null) {
            return null;
        }

        $destination = trim($destination);

        if ($destination === '') {
            return null;
        }

        // Code postal FR = 5 chiffres
        if (preg_match('/\b(\d{5})\b/', $destination, $matches)) {
            return $matches[1];
        }

        return null;
    }
}
