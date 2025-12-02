<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WIFI extends Model
{
    use HasFactory;

    protected $table = 'wifi';
    protected $primaryKey = 'id';

    protected $fillable = [
        'infrastructure_id',
        'nb_points_acces',
        'marque_AP',
        'position_AP',
        'nb_SSID',
        'noms_SSID',
        'SSID_visibles',
        'type_securite',
        'tests_signal',
        'outil_test',
        'zones_faible_couverture',
        'controleur_existant',
        'observations'
    ];

    protected $casts = [
        'SSID_visibles' => 'boolean',
        'tests_signal' => 'boolean',
        'controleur_existant' => 'boolean',
        'zones_faible_couverture' => 'array',
        'noms_SSID' => 'array',
    ];

    // Relations
    public function infrastructure()
    {
        return $this->belongsTo(InfrastructureReseau::class, 'infrastructure_id');
    }
}