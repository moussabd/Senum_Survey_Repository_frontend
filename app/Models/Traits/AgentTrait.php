<?php

namespace App\Models\Traits;

trait AgentTrait
{
    // Méthodes spécifiques aux agents
    public function getMatriculeAttribute()
    {
        return $this->attributes['matricule'];
    }

    public function getTelephoneAttribute()
    {
        return $this->attributes['telephone'];
    }

    public function getDateEmbaucheAttribute()
    {
        return $this->attributes['date_embauche'];
    }

    // Statistiques de l'agent
    public function statistiquesEnquetes()
    {
        return [
            'total' => $this->enquetes()->count(),
            'en_cours' => $this->enquetes()->where('statut', 'en_cours')->count(),
            'validees' => $this->enquetes()->where('statut', 'valide')->count(),
        ];
    }
}