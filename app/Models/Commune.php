<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Commune
 *
 * Représente le référentiel géographique utilisé pour la géolocalisation.
 * Ce modèle stocke les coordonnées GPS (Latitude/Longitude) nécessaires
 * au calcul de la distance de Haversine dans l'algorithme de regroupement.
 *
 * @property string $code_commune_insee Clé primaire (Code INSEE unique)
 * @property string $nom_de_la_commune Libellé officiel de la commune
 * @property string $code_postal Code postal (utilisé pour le parsing Regex)
 * @property string|null $libelle_d_acheminement Libellé postal
 * @property string|null $latitude Latitude (format string pour précision de stockage)
 * @property string|null $longitude Longitude (format string pour précision de stockage)
 */
class Commune extends Model
{
    use HasFactory;

    /**
     * Configuration de la clé primaire personnalisée.
     * Le code INSEE est utilisé comme identifiant unique à la place de l'ID auto-incrémenté.
     */
    protected $primaryKey = 'code_commune_insee';

    /**
     * Indique que la clé primaire n'est pas incrémentale.
     * @var bool
     */
    public $incrementing = false;

    /**
     * Définit le type de la clé primaire comme chaîne de caractères.
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Les attributs qui peuvent être assignés en masse.
     * @var array<int, string>
     */
    protected $fillable = [
        'code_commune_insee',
        'nom',                   // ← était 'nom_de_la_commune'
        'code_postal',
        'libelle_d_acheminement',
        'latitude',
        'longitude'
    ];

    /**
     * Obtient les missions associées à cette commune.
     *
     * Relation de type "One-to-Many". Une commune peut être la destination
     * de plusieurs ordres de mission.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function missions()
    {
        return $this->hasMany(Mission::class, 'commune_id', 'code_commune_insee');
    }

    /*
    |--------------------------------------------------------------------------
    | Relations optionnelles (Backlog)
    |--------------------------------------------------------------------------
    | Ces relations sont prévues pour l'évolution du système vers
    | un profil utilisateur complet et la gestion de trajets réels.
    */

    // public function users()
    // {
    //     return $this->hasMany(User::class);
    // }

    // public function trajets(){
    //     return $this->hasMany(Trajet::class);
    // }
}
