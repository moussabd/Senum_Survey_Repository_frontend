<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EnqueteSubmittedConfirmation extends Notification implements ShouldQueue
{
    use Queueable;

    protected $enquete;

    /**
     * Create a new notification instance.
     */
    public function __construct(Enquete $enquete)
    {
        $this->enquete = $enquete;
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
            ->subject('Confirmation de soumission d\enquete')
            ->greeting('Bonjour ' . $notifiable->full_name . '!')
            ->line('Votre enquête a été soumise avec succès.')
            ->line('Détails de l\'enquête :')
            ->line('Numéro : ' . $this->enquete->numero)
            ->line('Établissement : ' . $this->enquete->etablissement->nom)
            ->line('Date de soumission : ' . now()->format('d/m/Y H:i'))
            ->action('Voir l\'enquête', route('enquetes.show', $this->enquete))
            ->line('Elle est maintenant en attente de validation par un administrateur.')
            ->salutation('Cordialement, L\'équipe de gestion des enquêtes');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'enquete_id' => $this->enquete->id,
            'enquete_numero' => $this->enquete->numero,
            'etablissement' => $this->enquete->etablissement->nom,
            'message' => 'Votre enquête a été soumise avec succès.',
            'url' => route('enquetes.show', $this->enquete),
            'icon' => 'fa-paper-plane',
            'color' => 'success',
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'enquete_id' => $this->enquete->id,
            'enquete_numero' => $this->enquete->numero,
            'etablissement' => $this->enquete->etablissement->nom,
            'message' => 'Votre enquête a été soumise avec succès.',
            'url' => route('enquetes.show', $this->enquete),
            'timestamp' => now()->toISOString(),
        ]);
    }

    public function toDatabase($notifiable)
    {
        return [
            'enquete_id' => $this->enquete->id,
            'enquete_numero' => $this->enquete->numero,
            'etablissement' => $this->enquete->etablissement->nom,
            'message' => 'Votre enquête a été soumise avec succès.',
            'url' => route('enquetes.show', $this->enquete),
            'type' => 'enquete_submitted',
        ];
    }
}
