<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cablage extends Model
{
    use HasFactory;

    protected $fillable = [
        'infrastructure_id',
        'type_cable',
        'etat_cablage',
        'date_installation',
        'type_cable_requis',
        'nb_cables_requis',
        'schema_disponible',
        'observations'
    ];

    protected $casts = [
        'date_installation' => 'date',
        'schema_disponible' => 'boolean',
    ];

    // Relations
    public function infrastructure()
    {
        return $this->belongsTo(InfrastructureReseau::class, 'infrastructure_id');
    }
}