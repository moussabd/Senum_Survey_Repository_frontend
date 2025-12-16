<?php

namespace App\Models;

use App\Models\Traits\AdminTrait;
use App\Models\Traits\AgentTrait;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    use AdminTrait, AgentTrait;   // 🔥 Intégration des traits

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
        'date_embauche' => 'date',
        'permissions' => 'array',
    ];

    public function getAuthPassword() {
        return $this->mot_de_passe;
    }

    // ──────────────────────────────────────────────
    // SCOPES
    // ──────────────────────────────────────────────

    public function scopeAgents($query)
    {
        return $query->where('role', 'agent');
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    // ──────────────────────────────────────────────
    // ROLE CHECK
    // ──────────────────────────────────────────────

    public function isAgent()
    {
        return $this->role === 'agent';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // ──────────────────────────────────────────────
    // RELATIONS
    // ──────────────────────────────────────────────

    public function enquetes()
    {
        // Relation uniquement si c’est un agent
        if ($this->isAgent()) {
            return $this->hasMany(Enquete::class, 'agent_id');
        }

        return null;
    }

    public function historiqueModifications()
    {
        return $this->hasMany(HistoriqueModification::class, 'utilisateur_id');
    }

    // ──────────────────────────────────────────────
    // FORTIFY / SANCTUM
    // ──────────────────────────────────────────────

    public function createToken(string $name, array $abilities = ['*'])
    {
        return parent::createToken($name, $abilities);
    }

    public static function findForFortify($username)
    {
        return self::where('email', $username)->first();
    }

    public function validateForFortify($password)
    {
        return password_verify($password, $this->mot_de_passe);
    }
}
