<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserStatusChangedEvent {
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $user;
    public $oldStatus;
    public $newStatus;
    public $changer;

    public function __construct(User $user, $oldStatus, $newStatus, $changer) {
         $this->user = $user;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
        $this->changer = $changer;
    }

    public function broadCastOn() {
        return new PrivateChannel('admin.users');
    }
}