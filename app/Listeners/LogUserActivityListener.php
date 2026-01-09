<?php

namespace App\Listeners;

use App\Events\UserStatusChangedEvent;
use App\Models\HistoriqueActivite;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogUserActivityListener implements ShouldQueue {
    use InteractsWithQueue;

    public function handle(UserStatusChangedEvent $event) {
        HistoriqueActivite::create([
            'utilisateur_id'  => $event->changer->id,
            'action'  => 'changement_statut_utilisateur',
            'description' => sprintf(
                'Statut de %s %s changé de "%s" à "%s"',
                $event->user->prenom,
                $event->user->nom,
                $this->getStatusLabel($event->oldStatus),
                $this->getStatusLabel($event->newStatus)
            ),
            'donnees' => [
                'user_id' => $event->user->id,
                'old_status' => $event->oldStatus,
                'new_status' => $event->newStatus
            ]
        ]);
    }

    private function getStatusLabel($status)
    {
        $labels = [
            'active' => 'Actif',
            'inactive' => 'Inactif',
            'suspended' => 'Suspendu',
            'pending' => 'En attente',
        ];

        return $labels[$status] ?? $status;
    }

    
}