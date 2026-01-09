<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Carbon;

class UserInvitedNotification extends Notification implements ShouldQueue
{
    use Queuable;

    public $invitation;
    public $password;
    public $welcomeMessage;

    public function __construct($invitation, $password = null, $welcomeMessage = null)
    {
        $this->invitation = $invitation;
        $this->password = $password;
        $this->welcomeMessage = $welcomeMessage;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable) {
        $expiresAt = Carbon::now()->addDays(7);
        $signedUrl = URL::temporarySignedRoute(
            'users.invitation.accept',
            $expiresAt,
            ['invitation' => $this->invitation->id]
        );

        $mail = (new MailMessage)
                ->subject('Invitation à rejoindre SENUM Survey')
                ->greeting('Bonjour !')
                ->line('Vous avez été invité à rejoindre la plateforme SENUM Survey.')
                ->line('Rôle attribué : ' . ($this->invitation->role === 'admin' ? 'Administrateur' : 'Agent Terrain'));

        if($this->welcomeMessage) {
            $mail->line($this->welcomeMessage);
        }

         if ($this->password) {
            $mail->line('Voici vos identifiants de connexion :')
                ->line('Email : ' . $this->invitation->email)
                ->line('Mot de passe temporaire : ' . $this->password)
                ->action('Activer mon compte', $signedUrl);
        } else {
            $mail->action('Activer mon compte', $signedUrl);
        }

        
        $mail->line('Ce lien d\'activation expirera le ' . $expiresAt->format('d/m/Y à H:i'))
            ->line('Si vous n\'avez pas demandé cette invitation, vous pouvez ignorer cet email.');

        return $mail;
        
    }
}