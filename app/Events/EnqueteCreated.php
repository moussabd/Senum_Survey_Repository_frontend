<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EnqueteCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $enquete;
    public $creator;
    public $timestamp;
    /**
     * Create a new event instance.
     */
    public function __construct(Enquete $enquete)
    {
        //
        $this->enquete = $enquete;
        $this->creator = auth()->user();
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
        ];
    }

    public function broadcastWith()
    {
        return [
            'enquete_id' => $this->enquete->id,
            'enquete_numero' => $this->enquete->numero,
            'etablissement' => $this->enquete->etablissement->nom,
            'creator_name' => $this->creator->full_name,
            'creator_email' => $this->creator->email,
            'timestamp' => $this->timestamp->toISOString(),
            'message' => "Une nouvelle enquête a été créée.",
            'url' => route('enquetes.show', $this->enquete),
        ];
    }
}
