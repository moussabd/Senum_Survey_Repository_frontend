<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EquipementsReseauActifs extends Model
{
    use HasFactory;

    protected $table = 'equipements_reseau_actifs';

    protected $fillable = [
        'inventaire_id',
        'nom',
        'localisation',
        'type',
        'marque',
        'modele',
        'obsolescence',
        'PoE'
    ];

    protected $casts = [
        'PoE' => 'boolean',
    ];

    // Relations
    public function inventaire()
    {
        return $this->belongsTo(Inventaire::class, 'inventaire_id');
    }
}