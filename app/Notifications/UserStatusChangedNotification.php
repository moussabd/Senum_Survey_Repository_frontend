<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class UserStatusChangedNotification extends Notification implements ShouldQueue {
    use Queueable;

    public $user;
    public $oldStatus;
    public $newStatus;
    public $changer;
    public $reason;
    public $effectiveDate;
    public $restrictions;

    public function __construct(
        User $user,
        string $oldStatus,
        string $newStatus,
        User $changer = null,
        string $reason = null,
        string $effectiveDate = null,
        array $restrictions = []
    ) {
        $this->user = $user;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
        $this->changer = $changer;
        $this->reason = $reason;
        $this->effectiveDate = $effectiveDate ?: now()->format('d/m/Y H:i');
        $this->restrictions = $restrictions;
    }

    public function via($notifiable) {
        $channels = ['mail', 'database'];

        if ($this->user->notification_preferences['push'] ?? false) {
            $channels[] = 'broadcast';
        }
        
        // Si l'utilisateur a Slack configuré, l'ajouter
        if ($this->user->slack_webhook_url) {
            $channels[] = 'slack';
        }
        
        return $channels;
    }

    public function toMail($notifiable) {
        $subject = $this->getSubject();
        $greeting = $this->getGreeting();
        $status = $this->getStatusExplanation();
        $actions = $this->getAvailableActions();
        $nextSteps = $this->getNextSteps();

        $mail = (new MailMessage)
                ->subject($subject)
                ->greeting($greeting)
                ->line(new HtmlString('<strong>Votre statut de compte a été mis à jour :</strong>'))
                ->line('')
                ->line(new HtmlString(sprintf(
                    '<strong>Ancien statut :</strong> %s',
                    $this->formatStatus($this->oldStatus)
                )))
                ->line(new HtmlString(sprintf(
                '🕐 <strong>Date d\'effet :</strong> %s',
                $this->effectiveDate
                )));
                
        if ($this->changer) {
            $mail->line(new HtmlString(sprintf(
                '👤 <strong>Effectué par :</strong> %s %s (%s)',
                $this->changer->prenom,
                $this->changer->nom,
                $this->changer->role === 'admin' ? 'Administrateur' : 'Superviseur'
            )));
        }

        if ($this->reason) {
            $mail->line('')
                ->line(new HtmlString('<strong>📝 Raison du changement :</strong>'))
                ->line(new HtmlString(sprintf('<em>"%s"</em>', $this->reason)));
        }

        if ($statusExplanation) {
            $mail->line('')
                ->line(new HtmlString('<strong>ℹ️ Explications :</strong>'))
                ->line($statusExplanation);
        }

        if(!empty($this->restrictions)) {
            $mail->line('')
                ->line(new HtmlString('<strong>⚠️ Restrictions appliquées :</strong>'));
            
            foreach ($this->restrictions as $restriction) {
                $mail->line(sprintf('• %s', $restriction));
            }
        }

        if($actions) {
            $mail->line('')
                ->line(new HtmlString('<strong>🔧 Actions disponibles :</strong>'));
            
            foreach ($actions as $action => $url) {
                $mail->action($this->getActionLabel($action), $url);
            }
        }

        if ($nextSteps) {
            $mail->line('')
                ->line(new HtmlString('<strong>📅 Prochaines étapes :</strong>'))
                ->line($nextSteps);
        }

        $mail->line('')
            ->line(new HtmlString('<strong>📞 Support :</strong>'))
            ->line('Si vous avez des questions ou pensez qu\'il s\'agit d\'une erreur,')
            ->action('Contacter le support', route('support.create'))
            ->line(sprintf('Email : %s', config('app.support_email')))
            ->line(sprintf('Téléphone : %s', config('app.support_phone')));

        $mail->salutation(new HtmlString(
            '<br><div style="color: #6b7280; font-size: 11px; border-top: 1px solid #e5e7eb; padding-top: 15px; margin-top: 20px;">'.
            '<strong>Informations légales :</strong><br>'.
            'Ce changement de statut a été effectué conformément aux conditions d\'utilisation de la plateforme SENUM Survey.<br>'.
            'Pour consulter notre politique de gestion des comptes : '.
            '<a href="'.route('legal.account-policy').'">Politique des comptes</a>'.
            '</div>'
        ));

        return $mail;
    }

    public function toDatabase($notifiable) {
        $icon = $this->getStatusIcon();
        $color = $this->getStatusColor();
        $urgency = $this->getUrgencyLevel();

        return [
            'title' => $this->getNotificationTitle(),
            'message' => $this->getNotificationMessage(),
            'type' => 'user_status_changed',
            'icon' => $icon,
            'color' => $color,
            'urgency' => $urgency,
            'user_id' => $this->user->id,
            'changer_id' => $this->changer?->id,
            'timestamp' => now()->toDateTimeString(),
            'action_url' => $this->getPrimaryActionUrl(),
            'action_label' => $this->getPrimaryActionLabel(),
            'metadata'  => [
                'old_status' => $this->oldStatus,
                'new_status' => $this->newStatus,
                'status_display_old' => $this->formatStatus($this->oldStatus),
                'status_display_new' => $this->formatStatus($this->newStatus),
                'reason' => $this->reason,
                'effective_date' => $this->effectiveDate,
                'restrictions' => $this->restrictions,
                'requires_acknowledgment' => $this->requiresAcknowledgment(),
                'valid_until' => $this->getValidUntil(),
                'impact_level' => $this->getImpactLevel(),
            ],

            'tracking' => [
                'notification_id' => $this->id,
                'sent_at' => now()->toISOString(),
                'expires_at' => now()->addDays(30)->toISOString(),
            ],
        ];
    }

    public function toBroadcast($notifiable)
    {
        return [
            'id' => $this->id,
            'type' => 'UserStatusChangedNotification',
            'title' => $this->getNotificationTitle(),
            'message' => $this->getNotificationMessage(),
            'icon' => $this->getStatusIcon(),
            'color' => $this->getStatusColor(),
            'action' => [
                'url' => $this->getPrimaryActionUrl(),
                'label' => $this->getPrimaryActionLabel(),
            ],
            'timestamp' => now()->toISOString(),
            'read_at' => null,
        ];
    }

    private function getSubject() {
         $subjects = [
             'active' => [
                'inactive' => '⚠️ Votre compte a été désactivé',
                'suspended' => '🚫 Votre compte a été suspendu',
                'pending' => '⏳ Votre compte est en attente de validation',
            ],
            'inactive' => [
                'active' => '✅ Votre compte a été réactivé',
                'suspended' => '🚫 Votre compte a été suspendu',
            ],
             'suspended' => [
                'active' => '✅ Votre suspension a été levée',
                'inactive' => '⚠️ Votre compte a été désactivé',
            ],
            'pending' => [
                'active' => '🎉 Votre compte a été activé !',
                'rejected' => '❌ Votre inscription a été rejetée',
            ],
        ];

        return $subjects[$this->oldStatus][$this->newStatus] 
            ?? sprintf('Changement de statut de votre compte - %s', config('app.name'));
    }

    private function getGreeting() {
         if ($this->newStatus === 'active' && $this->oldStatus === 'pending') {
            return sprintf('Bienvenue %s !', $this->user->prenom);
        }

        return sprintf('Bonjour %s,', $this->user->prenom);
    }

    private function getStatusExplanation()
    {
        $explanations = [
            'active' => 'Votre compte est pleinement fonctionnel. Vous avez accès à toutes les fonctionnalités.',
            'inactive' => 'Votre compte est temporairement désactivé. Vous ne pouvez pas vous connecter.',
            'suspended' => 'Votre compte a été suspendu pour violation de nos conditions d\'utilisation.',
            'pending' => 'Votre compte est en attente de validation par un administrateur.',
        ];

        return $explanations[$this->newStatus] ?? null;
    }

    private function getAvailableActions() {
        $actions = [];

        switch ($this->newStatus) {
            case 'active':
                $actions['login'] = route('login');
                $actions['dashboard'] = route('dashboard');
                break;
                
            case 'inactive':
                $actions['reactivate_request'] = route('account.reactivate.request');
                $actions['contact_support'] = route('support.create');
                break;
                
            case 'suspended':
                $actions['appeal'] = route('account.suspension.appeal');
                $actions['contact_support'] = route('support.create');
                break;
                
            case 'pending':
                $actions['contact_admin'] = 'mailto:' . config('app.admin_email');
                break;
        }

        return $actions;
    }

    private function getNextSteps() {
        switch ($this->newStatus) {
            case 'active':
                return 'Vous pouvez immédiatement vous connecter et utiliser la plateforme.';
                
            case 'inactive':
                return 'Pour réactiver votre compte, veuillez soumettre une demande de réactivation.';
            
            case 'suspended':
                return 'Vous pouvez faire appel de cette décision dans les 30 jours.';
                
            case 'pending':
                return 'Un administrateur examinera votre demande sous 48 heures.';
                
            default:
                return null;
            }
    }

    private function getActionLabel($action)
    {
        $labels = [
            'login' => 'Se connecter',
            'dashboard' => 'Accéder au tableau de bord',
            'reactivate_request' => 'Demander la réactivation',
            'contact_support' => 'Contacter le support',
            'appeal' => 'Faire appel de la suspension',
            'contact_admin' => 'Contacter un administrateur',
        ];

        return $labels[$action] ?? ucfirst(str_replace('_', ' ', $action));
    }

    private function getStatusIcon()
    {
        $icons = [
            'active' => 'check-circle',
            'inactive' => 'pause-circle',
            'suspended' => 'ban',
            'pending' => 'clock',
            'deleted' => 'trash',
            'rejected' => 'times-circle',
        ];

        return $icons[$this->newStatus] ?? 'info-circle';
    }

    private function getStatusColor()
    {
        $colors = [
            'active' => 'success',
            'inactive' => 'secondary',
            'suspended' => 'danger',
            'pending' => 'warning',
            'deleted' => 'dark',
            'rejected' => 'danger',
        ];

        return $colors[$this->newStatus] ?? 'info';
    }

    private function getUrgencyLevel()
    {
        $urgency = [
            'active' => 'normal',
            'inactive' => 'high',
            'suspended' => 'critical',
            'pending' => 'low',
            'deleted' => 'critical',
            'rejected' => 'high',
        ];

        return $urgency[$this->newStatus] ?? 'normal';
    }

    private function getNotificationTitle()
    {
        return sprintf(
            'Statut de compte mis à jour : %s → %s',
            $this->formatStatus($this->oldStatus),
            $this->formatStatus($this->newStatus)
        );
    }

    private function getNotificationMessage()
    {
        $messages = [
            'active' => 'Votre compte a été activé avec succès.',
            'inactive' => 'Votre compte a été désactivé.',
            'suspended' => 'Votre compte a été suspendu.',
            'pending' => 'Votre compte est en attente de validation.',
        ];

        $baseMessage = $messages[$this->newStatus] ?? 'Le statut de votre compte a été modifié.';
        
        if ($this->reason) {
            return sprintf('%s Raison : %s', $baseMessage, $this->reason);
        }
        
        return $baseMessage;
    }


    private function getPrimaryActionUrl()
    {
        switch ($this->newStatus) {
            case 'active':
                return route('dashboard');
            case 'inactive':
            case 'suspended':
                return route('support.create');
            case 'pending':
                return route('account.status');
            default:
                return route('profile');
        }
    }

    private function getPrimaryActionLabel() {
        switch ($this->newStatus) {
            case 'active':
                return 'Accéder au tableau de bord';
            case 'inactive':
            case 'suspended':
                return 'Contacter le support';
            case 'pending':
                return 'Vérifier le statut';
            default:
                return 'Voir mon profil';
        }
    }

    private function getStatusEmoji() {
         $emojis = [
            'active' => ':white_check_mark:',
            'inactive' => ':pause_button:',
            'suspended' => ':no_entry:',
            'pending' => ':hourglass:',
            'deleted' => ':wastebasket:',
            'rejected' => ':x:',
        ];

        return $emojis[$this->newStatus] ?? ':information_source:';
    }

     private function requiresAcknowledgment()
    {
        return in_array($this->newStatus, ['suspended', 'deleted']);
    }

    private function getValidUntil()
    {
        if ($this->newStatus === 'pending') {
            return now()->addDays(7)->toDateTimeString();
        }
        
        return null;
    }

    private function getImpactLevel()
    {
        $levels = [
            'active' => 'low',
            'inactive' => 'medium',
            'suspended' => 'high',
            'pending' => 'low',
            'deleted' => 'critical',
            'rejected' => 'medium',
        ];

        return $levels[$this->newStatus] ?? 'low';
    }

     public function getStatusTranslation()
    {
        return [
            'active' => __('Active'),
            'inactive' => __('Inactive'),
            'suspended' => __('Suspended'),
            'pending' => __('Pending'),
            'deleted' => __('Deleted'),
            'rejected' => __('Rejected'),
        ][$this->newStatus] ?? $this->newStatus;
    }

}