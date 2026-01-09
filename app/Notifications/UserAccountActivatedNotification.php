<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserAccountActivatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Votre compte SENUM Survey est maintenant actif !')
            ->greeting('Bienvenue ' . $this->user->prenom . ' !')
            ->line('Votre compte sur la plateforme SENUM Survey a été activé avec succès.')
            ->line('Vous pouvez maintenant vous connecter et commencer à utiliser la plateforme.')
            ->action('Se connecter', url('/login'))
            ->line('Si vous avez des questions, n\'hésitez pas à contacter notre support.');
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Compte activé',
            'message' => 'Votre compte a été activé avec succès.',
            'type' => 'success',
        ];
    }

    
}