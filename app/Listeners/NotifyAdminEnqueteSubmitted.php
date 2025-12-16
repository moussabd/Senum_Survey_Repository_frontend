<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NotifyAdminEnqueteSubmitted implements ShouldQueue
{
    use InteractsWithQueue;

    public $queue = 'notifications';
    public $delay = 30;
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(EnqueteSubmitted $event): void
    {
        //
        $admins = User::where('role', 'admin')
                ->where('is_active', true)
                ->where('notifications_enabled', true)
                ->get();

        foreach($admins as $admin) {
            $admin->notify();
        }
    }
}
