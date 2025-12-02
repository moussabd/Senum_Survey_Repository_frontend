<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'mot_de_passe',
        'role',
        'telephone',
        'matricule',
        'date_embauche',
        'permissions'
    ];

    protected $hidden = [
        'mot_de_passe',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'mot_de_passe' => 'hashed',
        'date_embauche' => 'date',
        'permissions' => 'array',
    ];

    // Scope pour les agents
    public function scopeAgents($query)
    {
        return $query->where('role', 'agent');
    }

    // Scope pour les admins
    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    // Méthode pour vérifier le rôle
    public function isAgent()
    {
        return $this->role === 'agent';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // Relation polymorphique avec les enquêtes (pour l'agent)
    public function enquetes()
    {
        if ($this->isAgent()) {
            return $this->hasMany(Enquete::class, 'agent_id');
        }
        return null;
    }

    // Relation avec l'historique
    public function historiqueModifications()
    {
        return $this->hasMany(HistoriqueModification::class, 'utilisateur_id');
    }
}