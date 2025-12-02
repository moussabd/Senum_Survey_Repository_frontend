<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ObjectifsConnectivite extends Model
{
    use HasFactory;

    protected $table = 'objectifs_connectivite';

    protected $fillable = [
        'enquete_id',
        'nb_prises_RJ45',
        'nb_points_acces_requis',
        'controleur_central',
        'pop_plus_proche',
        'observations'
    ];

    // Relations
    public function enquete()
    {
        return $this->belongsTo(Enquete::class, 'enquete_id');
    }
}