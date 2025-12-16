<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EnqueteSubmitted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;


    public $enquete;
    public $submitter;
    public $timestamp;


    /**
     * Create a new event instance.
     */
    public function __construct(Enquete $enquete)
    {
        //
        $this->enquete = $enquete;
        $this->submitter = auth()->user();
        $this->timestamp = now();
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('enquetes'),
            new PrivateChannel('admin.enquetes'),
        ];
    }

    public function broadcastWith() {
        return [
            'enquete_id' => $this->enquete->id,
            'enquete_numero' => $this->enquete->numero,
            'etablissement' => $this->enquete->etablissement->nom,
            'submitter_name' => $this->submitter->full_name,
            'submitter_email' => $this->submitter->email,
            'timestamp' => $this->timestamp->toISOString(),
            'message' => "Une nouvelle enquête a été soumise pour validation.",
            'url' => route('enquetes.show', $this->enquete),
            'action_required' => true,
        ];
    }
}
