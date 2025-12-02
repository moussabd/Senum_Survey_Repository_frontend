<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaracteristiquesBatiment extends Model
{
    use HasFactory;

    protected $table = 'caracteristiques_batiment';

    protected $fillable = [
        'enquete_id',
        'nb_etages',
        'nb_pieces_par_etage',
        'type_structure',
        'faux_plafonds',
        'surface_totale',
        'gaines_techniques',
        'observations'
    ];

    protected $casts = [
        'faux_plafonds' => 'boolean',
        'gaines_techniques' => 'boolean',
        'surface_totale' => 'decimal:2',
    ];

    // Relations
    public function enquete()
    {
        return $this->belongsTo(Enquete::class, 'enquete_id');
    }
}