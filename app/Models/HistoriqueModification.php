<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriqueModification extends Model
{
    use HasFactory;

    protected $table = 'historique_modification';

    protected $fillable = [
        'enquete_id',
        'date_modification',
        'utilisateur_id',
        'modifications'
    ];

    protected $casts = [
        'date_modification' => 'datetime',
        'modifications' => 'array',
    ];

    // Relations
    public function enquete()
    {
        return $this->belongsTo(Enquete::class, 'enquete_id');
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }
}