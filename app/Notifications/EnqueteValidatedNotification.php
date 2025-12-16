<?php

namespace App\Notifications;

use App\Models\Enquete;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EnqueteValidatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $enquete;
    protected $validator;
    protected $comment;
    /**
     * Create a new notification instance.
     */
    public function __construct(Enquete $enquete, User $validator, ?string $comment = null)
    {
        
        $this->enquete = $enquete;
        $this->validator = $validator;
        $this->comment = $comment;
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
       $message = (new MailMessage)
            ->subject('Enquête validée')
            ->greeting('Bonjour ' . $notifiable->full_name . '!')
            ->line('Votre enquête a été validée avec succès par l\'administrateur.')
            ->line('Détails de l\'enquête :')
            ->line('Numéro : ' . $this->enquete->numero)
            ->line('Établissement : ' . $this->enquete->etablissement->nom)
            ->line('Validateur : ' . $this->validator->full_name)
            ->line('Date de validation : ' . now()->format('d/m/Y H:i'));

        if($this->comment) {
             $message->line('Commentaire : ' . $this->comment);
        }

         $message->action('Voir l\'enquête', route('enquetes.show', $this->enquete))
                ->line('L\'enquête est maintenant considérée comme terminée.')
                ->salutation('Cordialement, L\'équipe de gestion des enquêtes');
        
        return $message;
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
         $data = [
            'enquete_id' => $this->enquete->id,
            'enquete_numero' => $this->enquete->numero,
            'etablissement' => $this->enquete->etablissement->nom,
            'validator_name' => $this->validator->full_name,
            'validator_email' => $this->validator->email,
            'message' => 'Votre enquête a été validée.',
            'url' => route('enquetes.show', $this->enquete),
            'icon' => 'fa-check-circle',
            'color' => 'success',
        ];
       
         if ($this->comment) {
            $data['comment'] = $this->comment;
        }
        
        return $data;
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'enquete_id' => $this->enquete->id,
            'enquete_numero' => $this->enquete->numero,
            'etablissement' => $this->enquete->etablissement->nom,
            'validator_name' => $this->validator->full_name,
            'message' => 'Votre enquête a été validée.',
            'url' => route('enquetes.show', $this->enquete),
            'timestamp' => now()->toISOString(),
        ]);
    }
}
