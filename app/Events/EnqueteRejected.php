<?php

namespace App\Events;

use App\Models\Enquete;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EnqueteRejected implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $enquete;
    public $rejector;
    public $reason;
    public $timestamp;

    public function __construct(Enquete $enquete, User $rejector, string $reason)
    {
        $this->enquete = $enquete;
        $this->rejector = $rejector;
        $this->reason = $reason;
        $this->timestamp = now();
    }

    public function broadcastOn()
    {
        return [
            new PrivateChannel('enquetes'),
            new PrivateChannel('user.' . $this->enquete->agent_id),
        ];
    }

    public function broadcastWith()
    {
        return [
            'enquete_id' => $this->enquete->id,
            'enquete_numero' => $this->enquete->numero,
            'etablissement' => $this->enquete->etablissement->nom,
            'rejector_name' => $this->rejector->full_name,
            'rejector_email' => $this->rejector->email,
            'reason' => $this->reason,
            'timestamp' => $this->timestamp->toISOString(),
            'message' => "Votre enquête a été rejetée. Veuillez consulter les raisons.",
            'url' => route('enquetes.show', $this->enquete),
            'edit_url' => route('enquetes.edit', $this->enquete),
            'requires_action' => true,
        ];
    }
}