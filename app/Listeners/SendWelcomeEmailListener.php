<?php

namespace App\Listeners;

use App\Events\UserRegisteredEvent;
use App\Notifications\UserAccountActivatedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\User;

class SendWelcomeEmailListener implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(UserRegisteredEvent $event) {
        if (!$event->byAdmin) {
            $event->user->notify(new UserAccountActivatedNotification( $event->user));
            $admins = User::admins()->get();
        }
    }
}