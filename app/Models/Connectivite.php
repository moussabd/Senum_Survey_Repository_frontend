<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Connectivite extends Model
{
    use HasFactory;

    protected $table = 'connectivites';

    protected $fillable = [
        'enquete_id',
        'responsable_site',
        'correspondant_technique',
        'connexion_internet',
        'observations'
    ];

    // Relations
    public function enquete()
    {
        return $this->belongsTo(Enquete::class, 'enquete_id');
    }
}