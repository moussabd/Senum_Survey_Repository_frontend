<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'enquete_id',
        'nom_fichier',
        'type_fichier',
        'taille',
        'date_upload',
        'categorie'
    ];

    protected $casts = [
        'date_upload' => 'datetime',
        'taille' => 'integer',
    ];

    // Relations
    public function enquete()
    {
        return $this->belongsTo(Enquete::class, 'enquete_id');
    }
}