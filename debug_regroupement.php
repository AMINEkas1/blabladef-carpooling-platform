<?php

use App\Models\Mission;
use App\Models\Commune;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$missions = Mission::with('commune')->get();
echo "Total missions: " . $missions->count() . "\n";

$withDates = $missions->whereNotNull('date_aller')->whereNotNull('date_retour');
echo "Missions with dates (aller/retour): " . $withDates->count() . "\n";

$withCommune = $withDates->filter(fn($m) => $m->commune !== null);
echo "Missions with linked commune: " . $withCommune->count() . "\n";

$withCoords = $withCommune->filter(fn($m) => !empty($m->commune->latitude) && !empty($m->commune->longitude));
echo "Missions with linked commune and coords: " . $withCoords->count() . "\n";

if ($withCoords->count() > 0) {
    $m = $withCoords->first();
    echo "Sample mission: " . $m->numero_mission . " at " . $m->commune->nom . " (Lat: " . $m->commune->latitude . ", Lng: " . $m->commune->longitude . ")\n";
} else if ($withCommune->count() > 0) {
    $m = $withCommune->first();
    echo "Sample mission with commune but NO COORDS: " . $m->numero_mission . " (Commune: " . $m->commune->nom . ")\n";
}

$communes = Commune::all();
echo "Total communes: " . $communes->count() . "\n";
echo "Communes with coords: " . $communes->filter(fn($c) => !empty($c->latitude) && !empty($c->longitude))->count() . "\n";
