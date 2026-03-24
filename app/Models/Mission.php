<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mission extends Model
{
    use HasFactory;

    // C'est ici qu'on autorise Laravel à remplir ces colonnes lors de l'import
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

    // On garde la relation avec la table communes
    public function commune()
    {
        return $this->belongsTo(Commune::class, 'commune_id', 'id');
    }
}
