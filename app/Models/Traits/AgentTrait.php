<?php

namespace App\Models\Traits;

use Illuminate\Support\Carbon;

trait AgentTrait
{
    // Méthodes spécifiques aux agents
    public function getMatriculeAttribute()
    {
        return $this->attributes['matricule'] ?? null;
    }

    public function getTelephoneAttribute()
    {
        return $this->attributes['telephone'] ?? null;
    }

    public function getDateEmbaucheAttribute()
    {
        return isset($this->attributes['date_embauche']) 
            ? Carbon::parse($this->attributes['date_embauche'])
            : null;
    }

    // Statistiques de l'agent
    public function statistiquesEnquetes()
    {
        // Vérifier d'abord si l'utilisateur est un agent
        if (!$this->isAgent()) {
            return [
                'total' => 0,
                'en_cours' => 0,
                'validees' => 0,
            ];
        }

        return [
            'total' => $this->enquetes()->count(),
            'en_cours' => $this->enquetes()->where('statut', 'en_cours')->count(),
            'validees' => $this->enquetes()->where('statut', 'valide')->count(),
        ];
    }

    // Vérifier si l'utilisateur a un matricule
    public function hasMatricule()
    {
        return !empty($this->matricule);
    }
}