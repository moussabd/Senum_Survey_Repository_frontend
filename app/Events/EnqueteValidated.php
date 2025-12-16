<?php

namespace App\Events;

use App\Models\Enquete;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EnqueteValidated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $enquete;
    public $validator;
    public $comment;
    public $timestamp;

    public function __construct(Enquete $enquete, User $validator, ?string $comment = null)
    {
        $this->enquete = $enquete;
        $this->validator = $validator;
        $this->comment = $comment;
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
            'validator_name' => $this->validator->full_name,
            'validator_email' => $this->validator->email,
            'comment' => $this->comment,
            'timestamp' => $this->timestamp->toISOString(),
            'message' => "Votre enquête a été validée par l'administrateur.",
            'url' => route('enquetes.show', $this->enquete),
        ];
    }
}