<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InfrastructureReseau extends Model
{
    use HasFactory;

    protected $table = 'infrastructure_reseau';

    protected $fillable = [
        'enquete_id'
    ];

    // Relations
    public function enquete()
    {
        return $this->belongsTo(Enquete::class, 'enquete_id');
    }

    public function wifi()
    {
        return $this->hasOne(WIFI::class, 'infrastructure_id');
    }

    public function cablage()
    {
        return $this->hasOne(Cablage::class, 'infrastructure_id');
    }

    public function equipementsWAN()
    {
        return $this->hasOne(EquipementsWAN::class, 'infrastructure_id');
    }

    public function environnementEnergie()
    {
        return $this->hasOne(EnvironnementEnergie::class, 'infrastructure_id');
    }
}