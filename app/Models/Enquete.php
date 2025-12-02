<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enquete extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_creation',
        'date_validation',
        'statut',
        'agent_id',
        'etablissement_id'
    ];

    protected $casts = [
        'date_creation' => 'datetime',
        'date_validation' => 'datetime',
    ];

    // Relations
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id')
                ->where('role', 'agent');
    }

    public function canAccess(User $user) {
        if ($user->isAdmin()) {
            return true;
        }

        if($user->isAgent()) {
            return $this->agent_id === $user->id;
        }

        return false;
    }

    public function etablissement()
    {
        return $this->belongsTo(Etablissement::class);
    }

    public function informationsGenerales()
    {
        return $this->hasOne(InformationsGenerales::class, 'enquete_id');
    }

    public function connectivite()
    {
        return $this->hasOne(Connectivite::class, 'enquete_id');
    }

    public function caracteristiquesBatiment()
    {
        return $this->hasOne(CaracteristiquesBatiment::class, 'enquete_id');
    }

    public function infrastructureReseau()
    {
        return $this->hasOne(InfrastructureReseau::class, 'enquete_id');
    }

    public function objectifsConnectivite()
    {
        return $this->hasOne(ObjectifsConnectivite::class, 'enquete_id');
    }

    public function inventaire()
    {
        return $this->hasOne(Inventaire::class, 'enquete_id');
    }

    public function images()
    {
        return $this->hasMany(Image::class, 'enquete_id');
    }

    public function fournisseurs()
    {
        return $this->belongsToMany(Fournisseur::class, 'enquete_fournisseur');
    }

    public function historiqueModifications()
    {
        return $this->hasMany(HistoriqueModification::class, 'enquete_id');
    }
}