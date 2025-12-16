<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EnqueteSubmittedAdminNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $enquete;
    protected $submitter;

    /**
     * Create a new notification instance.
     */
    public function __construct(Enquete $enquete, User $submitter)
    {
        //
        $this->enquete = $enquete;
        $this->submitter = $submitter;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail','database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nouvelle enquete à valider')
            ->greeting('Bonjour ' . $notifiable->full_name . '!')
            ->line('Une nouvelle enquête nécessite votre validation.')
            ->line('Détails de l\'enquête :')
            ->line('Numéro :' . $this->enquete->numero)
            ->line('Etablissement : '. $this->enquete->etablissement->nom)
            ->line('Agent : '. $this->submitter->full_name)
            ->line('Date de soumission : '. now()->format('d/m/Y H:i'))
            ->action('Valider l\'enquête', route('enquetes.show', $this->enquete))
            ->line('Merci de traiter cette demande dans les meilleurs délais.')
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
            'submitter_name' => $this->submitter->full_name,
            'submitter_email' => $this->submitter->email,
            'message' => 'Nouvelle enquête à valider.',
            'url' => route('enquetes.show', $this->enquete),
            'icon' => 'fa-tasks',
            'color' => 'warning',
            'priority' => 'high',
        ];
    }
}
