<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EquipementsWAN extends Model
{
    use HasFactory;

    protected $table = 'equipements_wan';

    protected $fillable = [
        'infrastructure_id',
        'baies_presentes',
        'quantite_baies',
        'nb_unites',
        'emplacement_baies',
        'securite_baies',
        'equipements_PoE',
        'internet_disponible',
        'etat_connexion',
        'debit_upload',
        'debit_download',
        'type_liaison',
        'equipement_edge',
        'observations'
    ];

    protected $casts = [
        'baies_presentes' => 'boolean',
        'securite_baies' => 'boolean',
        'equipements_PoE' => 'boolean',
        'internet_disponible' => 'boolean',
    ];

    // Relations
    public function infrastructure()
    {
        return $this->belongsTo(InfrastructureReseau::class, 'infrastructure_id');
    }
}