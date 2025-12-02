<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InformationsGenerales extends Model
{
    use HasFactory;

    protected $table = 'informations_generales';

    protected $fillable = [
        'enquete_id',
        'nom_directeur',
        'telephone_directeur',
        'email_directeur',
        'interlocuteur_est_directeur'
    ];

    protected $casts = [
        'interlocuteur_est_directeur' => 'boolean',
    ];

    // Relations
    public function enquete()
    {
        return $this->belongsTo(Enquete::class, 'enquete_id');
    }
}