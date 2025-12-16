<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EnqueteRejectedNotification extends Notification
{
    use Queueable;

    protected $enquete;
    protected $rejector;
    protected $reason;


    /**
     * Create a new notification instance.
     */
    public function __construct(Enquete $enquete, User $rejector, string $reason)
    {
        //
         $this->enquete = $enquete;
        $this->rejector = $rejector;
        $this->reason = $reason;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database', 'broadcast'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
           ->subject('Enquête rejetée - Action requise')
            ->greeting('Bonjour ' . $notifiable->full_name . '!')
            ->line('Votre enquête a été rejetée par l\'administrateur.')
            ->line('Détails de l\'enquête :')
            ->line('Numéro : ' . $this->enquete->numero)
            ->line('Établissement : ' . $this->enquete->etablissement->nom)
            ->line('Rejeteur : ' . $this->rejector->full_name)
            ->line('Date de rejet : ' . now()->format('d/m/Y H:i'))
            ->line('Raison du rejet :')
            ->line($this->reason)
            ->action('Modifier l\'enquête', route('enquetes.edit', $this->enquete))
            ->line('Veuillez corriger les problèmes mentionnés ci-dessus et resoumettre l\'enquête.')
            ->salutation('Cordialement, L\'équipe de gestion des enquêtes');;
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray($notifiable)
    {
        return [
            'enquete_id' => $this->enquete->id,
            'enquete_numero' => $this->enquete->numero,
            'etablissement' => $this->enquete->etablissement->nom,
            'rejector_name' => $this->rejector->full_name,
            'rejector_email' => $this->rejector->email,
            'reason' => $this->reason,
            'message' => 'Votre enquête a été rejetée. Action requise.',
            'url' => route('enquetes.show', $this->enquete),
            'edit_url' => route('enquetes.edit', $this->enquete),
            'icon' => 'fa-times-circle',
            'color' => 'danger',
            'requires_action' => true,
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'enquete_id' => $this->enquete->id,
            'enquete_numero' => $this->enquete->numero,
            'etablissement' => $this->enquete->etablissement->nom,
            'rejector_name' => $this->rejector->full_name,
            'reason' => $this->reason,
            'message' => 'Votre enquête a été rejetée. Action requise.',
            'url' => route('enquetes.show', $this->enquete),
            'edit_url' => route('enquetes.edit', $this->enquete),
            'timestamp' => now()->toISOString(),
            'requires_action' => true,
        ]);
    }

    
}
