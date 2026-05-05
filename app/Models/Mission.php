<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Mission
 *
 * Représente un ordre de mission militaire au sein du système BlaBlaDef.
 * Ce modèle fait le lien entre les données brutes importées des fichiers CSV
 * et la structure de données géolocalisée.
 *
 * @property int $id
 * @property string $numero_mission Identifiant unique de l'ordre de mission
 * @property string|null $label_mission Description ou libellé de la mission
 * @property string|null $date_aller Date et heure de départ (format Y-m-d H:i:s)
 * @property string|null $date_retour Date et heure de retour (format Y-m-d H:i:s)
 * @property string|null $destination_brute Adresse ou ville telle qu'extraite du CSV
 * @property int $places_libres Nombre de places disponibles pour le covoiturage
 * @property string|null $code_postal_extrait Code postal identifié par Regex
 * @property int|null $commune_id Clé étrangère vers la table communes
 */
class Mission extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse (Mass Assignment).
     * Crucial pour le fonctionnement de updateOrCreate() dans MissionImportController.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'numero_mission',
        'label_mission',
        'date_aller',
        'date_retour',
        'destination_brute',
        'places_libres',
        'code_postal_extrait',
        'commune_id'
    ];

    /**
     * Obtient la commune associée à la destination de la mission.
     *
     * Relation de type "Many-to-One" (Plusieurs missions peuvent pointer vers une commune).
     * Cette relation permet d'accéder aux coordonnées GPS (latitude/longitude) pour les calculs.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function commune()
    {
        return $this->belongsTo(Commune::class, 'commune_id', 'code_commune_insee');
    }
}
