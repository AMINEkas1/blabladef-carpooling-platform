<?php

namespace App\Services\Demandes;

use Carbon\Carbon;

class DemandeDateParser
{
    public const FORMAT = 'd/m/Y H:i';

    public static function tryParse(?string $value): ?Carbon
    {
        if ($value === null) {
            return null;
        }

        $value = trim($value);

        if ($value === '') {
            return null;
        }

        try {
            return Carbon::createFromFormat(self::FORMAT, $value);
        } catch (\Exception $e) {
            return null;
        }
    }
}
