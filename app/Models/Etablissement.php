<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etablissement extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'adresse',
        'type_etablissement',
        'telephone',
        'email',
        'latitude',
        'longitude',
        'lien_maps'
    ];

    // Relations
    public function enquetes()
    {
        return $this->hasMany(Enquete::class);
    }
}