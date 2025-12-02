<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnvironnementEnergie extends Model
{
    use HasFactory;

    protected $table = 'environnement_energie';

    protected $fillable = [
        'infrastructure_id',
        'circuit_secteur',
        'circuit_ondule',
        'onduleur_central_fonctionnel',
        'onduleur_monoposte_fonctionnel',
        'securite_electronique',
        'panneaux_solaires',
        'nb_prises_electriques',
        'securite_physique',
        'observations'
    ];

    protected $casts = [
        'circuit_secteur' => 'boolean',
        'circuit_ondule' => 'boolean',
        'onduleur_central_fonctionnel' => 'boolean',
        'onduleur_monoposte_fonctionnel' => 'boolean',
        'securite_electronique' => 'boolean',
        'panneaux_solaires' => 'boolean',
        'securite_physique' => 'boolean',
    ];

    // Relations
    public function infrastructure()
    {
        return $this->belongsTo(InfrastructureReseau::class, 'infrastructure_id');
    }
}