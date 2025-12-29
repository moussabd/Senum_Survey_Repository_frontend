<?php

namespace App\Services;

use App\Models\HistoriqueModification;
use App\Models\Enquete;
use Illuminate\Support\Facades\Auth;

class HistoryService
{
    public function recordCreation(int $enqueteId, int $userId, array $data): HistoriqueModification {
        return HistoriqueModification::create([
            'enquete_id' => $enqueteId,
            'date_modification' => now(),
            'utilisateur_id' => $userId,
            'modifications' => json_encode([
                'action' => 'enquete_created',
                'details' => 'Création Initiale de l\'enquête',
                'data' => $this->sanitizeData($data),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ])  
        ]);
    }

    public function recordUpdate(int $enqueteId, int $userId, array $modifications): HistoriqueModification {
        return HistoriqueModification::create([
            'enquete_id' => $enqueteId,
            'date_modification' => now(),
            'utilisateur_id' => $userId,
            'modifications' => json_encode(array_merge($modifications, [
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'timestamp' => now()->toISOString(),
            ])),
        ]);
    }

    public function recordSubmission(int $enqueteId, int $userId): HistoriqueModification {
        return HistoriqueModification::create([
            'enquete_id' => $enqueteId,
            'date_modification' => now(),
            'utilisateur_id' => $userId,
            'modifications' => json_encode([
                'action' => 'enquete_submitted',
                'details' => 'Enquête soumise pour validation',
                'submission_date' => now()->toISOString(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ])  
        ]);
    }

    public function recordValidation(int $enqueteId, int $userId): HistoriqueModification {
        return HistoriqueModification::create([
            'enquete_id' => $enqueteId,
            'date_modification' => now(),
            'utilisateur_id' => $userId,
            'modifications' => json_encode([
                'action' => 'enquete_validated',
                'details' => 'Enquête validée',
                'validation_date' => now()->toISOString(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ])  
        ]);
    }

    public function recordRejection(int $enqueteId, int $userId, string $reason): HistoriqueModification {
        return HistoriqueModification::create([
            'enquete_id' => $enqueteId,
            'date_modification' => now(),
            'utilisateur_id' => $userId,
            'modifications' => json_encode([
                'action' => 'enquete_rejected',
                'details' =>$reason,
                'rejection_date' => now()->toISOString(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ])  
        ]);
    }

    public function recordDuplication(int $newEnqueteId, int $userId, int $sourceEnqueteId): HistoriqueModification {
         return HistoriqueModification::create([
            'enquete_id' => $newEnqueteId,
            'date_modification' => now(),
            'utilisateur_id' => $userId,
            'modifications' => json_encode([
                'action' => 'enquete_duplicated',
                'details' => "Duplication de l'enquête #{$sourceEnqueteId}",
                'source_enquete_id' => $sourceEnqueteId,
                'timestamp' => now()->toISOString(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]),
        ]);
    }

    public function recordRestoration(int $enqueteId, int $userId): HistoriqueModification {
        return HistoriqueModification::create([
            'enquete_id' => $enqueteId,
            'date_modification' => now(),
            'utilisateur_id' => $userId,
            'modifications' => json_encode([
                'action' => 'enquete_restored',
                'details' => 'Enquête restaurée depuis la corbeille',
                'restoration_date' => now()->toISOString(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]),
        ]);
    }

    public function recordDeletion(int $enqueteId, int $userId): HistoriqueModification {
        return HistoriqueModification::create([
            'enquete_id' => $enqueteId,
            'date_modification' => now(),
            'utilisateur_id' => $userId,
            'modifications' => json_encode([
                'action' => 'enquete_deleted',
                'details' => 'Enquete déplacée vers la corbeille',
                'deletion_date' => now()->toISOString(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ])
            ]);
    }

    public function getFormattedHistory(Enquete $enquete, int $limit = 50): array {
        return $enquete->historiqueModifications()
                ->with('utilisateur')
                ->latest()
                ->limit($limit)
                ->get()
                ->map(function ($history) {
                $modifications = json_decode($history->modifications, true);
                
                return [
                    'id' => $history->id,
                    'date' => $history->date_modification->format('d/m/Y H:i'),
                    'time' => $history->date_modification->format('H:i'), // Ajouté
                    'date_full' => $history->date_modification->format('d/m/Y'), // Optionnel
                    'user' => $history->utilisateur->full_name ?? $history->utilisateur->email,
                    'action' => $this->getActionLabel($modifications['action'] ?? ''),
                    'details' => $modifications['details'] ?? '',
                    'changes' => $this->formatChanges($modifications),
                    'icon' => $this->getActionIcon($modifications['action'] ?? ''),
                    'color' => $this->getActionColor($modifications['action'] ?? ''),
                ];
            })
            ->toArray();

    }

    private function sanitizeData(array $data): array {
        $sensitiveFields = [
            'password',
            'token',
            'secret',
            'api_key',
            'private_key',
            'credit_card',
            'cvv'
        ];

        foreach($data as $key => $value) {
            if (in_array(strtolower($key), $sensitiveFields)) {
                $data[$key] = '***MASKED***';
            }
        }

        return $data;
    }

    private function getActionLabel(string $action): string {
        $labels = [
            'enquete_created' => 'Enquête créée',
            'section_updated' => 'Section mise à jour',
            'enquete_submitted' => 'Enquête soumise',
            'enquete_validated' => 'Enquête validée',
            'enquete_rejected' => 'Enquête rejetée',
            'enquete_duplicated' => 'Enquête dupliquée',
            'enquete_deleted' => 'Enquête supprimée',
            'enquete_restored' => 'Enquête restaurée',
        ];

        return $labels[$action] ?? ucfirst(str_replace('_', ' ', $action));
    }

     private function getActionIcon(string $action): string
    {
        $icons = [
            'enquete_created' => 'fa-plus-circle',
            'section_updated' => 'fa-edit',
            'enquete_submitted' => 'fa-paper-plane',
            'enquete_validated' => 'fa-check-circle',
            'enquete_rejected' => 'fa-times-circle',
            'enquete_duplicated' => 'fa-copy',
            'enquete_deleted' => 'fa-trash',
            'enquete_restored' => 'fa-trash-restore',
        ];

        return $icons[$action] ?? 'fa-info-circle';
    }

    private function getActionColor(string $action): string
    {
        $colors = [
            'enquete_created' => 'success',
            'section_updated' => 'info',
            'enquete_submitted' => 'warning',
            'enquete_validated' => 'success',
            'enquete_rejected' => 'danger',
            'enquete_duplicated' => 'secondary',
            'enquete_deleted' => 'danger',
            'enquete_restored' => 'warning',
        ];

        return $colors[$action] ?? 'primary';
    }

    private function formatChanges(array $modifications): array {
        $changes = [];
        if (isset($modifications['anciennes_valeurs']) && isset($modifications['nouvelles_valeurs'])) {
            foreach($modifications['anciennes_valeurs'] as $key => $oldValue) {
                $newValue = $modifications['nouvelles_valeurs'][$key] ?? null;

                if ($oldValue != $newValue) {
                    $changes[] = [
                        'field' => $this->getFieldLabel($key),
                        'from' => $this->formatValue($oldValue),
                        'to' => $this->formatValue($newValue),
                    ];
                }
            }
        }

        return $changes;
    }

    private function getFieldLabel(string $field): string {
        $labels = [
            'nom_directeur' => 'Nom du directeur',
            'telephone_directeur' => 'Téléphone',
            'email_directeur' => 'Email',
            'nb_etages' => 'Nombre d\'étages',
             'surface_totale' => 'Surface totale',
            'connexion_internet' => 'Connexion Internet',
            'responsable_site' => 'Responsable site',
            'correspondant_technique' => 'Correspondant technique',
            'nb_points_acces' => 'Points d\'accès',
            'marque_AP' => 'Marque AP',
            'type_cable' => 'Type de câble',
            'etat_cablage' => 'État du câblage',
            'baies_presentes' => 'Baies présentes',
            'circuit_secteur' => 'Circuit secteur',
            'nb_prises_RJ45' => 'Prises RJ45',
            'pop_plus_proche' => 'POP le plus proche',
        ];

        return $labels[$field] ?? str_replace('_', ' ', ucfirst($field));
    }

     private function formatValue($value)
    {
        if (is_array($value)) {
            return implode(', ', $value);
        }
        
        if (is_bool($value)) {
            return $value ? 'Oui' : 'Non';
        }
        
        if ($value === null) {
            return '<vide>';
        }
        
        return $value;
    }
}