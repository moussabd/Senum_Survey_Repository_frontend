<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HistoriqueActivite extends Model
{
    use HasFactory;

    protected $table = 'historique_activites';

    protected $fillable = [
        'utilisateur_id',
        'action',
        'description',
        'donnees',
    ];

    protected $casts = [
        'donnees' => 'array',
    ];

    /**
     * Utilisateur ayant déclenché l'action
     */
    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }
}
