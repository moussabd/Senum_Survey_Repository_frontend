<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'enquete_id'
    ];

    // Relations
    public function enquete()
    {
        return $this->belongsTo(Enquete::class, 'enquete_id');
    }

    public function equipementsReseauActifs()
    {
        return $this->hasMany(EquipementsReseauActifs::class, 'inventaire_id');
    }

    public function equipementsPassifs()
    {
        return $this->hasMany(EquipementsPassifs::class, 'inventaire_id');
    }

    public function equipementsEnergie()
    {
        return $this->hasMany(EquipementsEnergie::class, 'inventaire_id');
    }
}