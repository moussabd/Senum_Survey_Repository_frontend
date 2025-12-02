<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EquipementsEnergie extends Model
{
    use HasFactory;

    protected $table = 'equipements_energie';

    protected $fillable = [
        'inventaire_id',
        'nom',
        'localisation',
        'source_secteur',
        'onduleur',
        'groupe_electrogene'
    ];

    protected $casts = [
        'source_secteur' => 'boolean',
        'onduleur' => 'boolean',
        'groupe_electrogene' => 'boolean',
    ];

    // Relations
    public function inventaire()
    {
        return $this->belongsTo(Inventaire::class, 'inventaire_id');
    }
}