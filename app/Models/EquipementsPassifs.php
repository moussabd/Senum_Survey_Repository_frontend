<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EquipementsPassifs extends Model
{
    use HasFactory;

    protected $table = 'equipements_passifs';

    protected $fillable = [
        'inventaire_id',
        'type_equipement',
        'localisation',
        'nb_unites',
        'type_panneau'
    ];

    // Relations
    public function inventaire()
    {
        return $this->belongsTo(Inventaire::class, 'inventaire_id');
    }
}