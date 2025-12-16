<?php

namespace App\Models\Traits;

trait AdminTrait
{
    // Méthodes spécifiques aux admins
    public function getPermissionsAttribute()
    {
        return $this->attributes['permissions'] ?? [];
    }

    public function hasPermission($permission)
    {
        $permissions = $this->permissions;
        return in_array($permission, $permissions) || in_array('*', $permissions);
    }

    // Gestion des agents
    public function agentsSousSupervision()
    {
        // Logique pour récupérer les agents sous supervision
        return User::agents()->get();
    }
}