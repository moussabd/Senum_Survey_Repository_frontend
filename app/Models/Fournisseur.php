<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom'
    ];

    // Relations
    public function enquetes()
    {
        return $this->belongsToMany(Enquete::class, 'enquete_fournisseur');
    }
}