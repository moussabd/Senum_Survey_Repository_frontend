<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use Carbon\Carbon;

class UsersExport implements
    FromCollection, 
    WithHeadings, 
    WithMapping, 
    WithStyles, 
    WithColumnWidths, 
    WithTitle,
    ShouldAutoSize,
    WithEvents {

        protected $users;
        protected $exportDate;
        protected $filters;

        public function __construct($users, $filters = []) {
            $this->users = $users;
            $this->exportDate = now();
            $this->filters = $filters;
        }

        public function collection()
        {
            return $this->users;
        }

        public function map($user): array {
            $enqueteStats = $user->statistiquesEnquetes();
            $enqueteStatsText = $user->isAgent() 
            ? sprintf("%d total, %d validées, %d en cours", 
                $enqueteStats['total'], 
                $enqueteStats['validees'], 
                $enqueteStats['en_cours'])
            : 'Non applicable';

            $dateEmbauche = $user->date_embauche 
            ? $user->date_embauche->format('d/m/Y') 
            : 'Non renseignée';

            $dateCreation = $user->created_at->format('d/m/Y H:i');
            $dateMiseAJour = $user->updated_at->format('d/m/Y H:i');

            $permissions = $user->permissions 
                ? implode(', ', $user->permissions)
                : 'Par défaut';

            $lastActivity = $this->getLastActivity($user);
            $statusLabel = $this->getStatusLabel($user->status ?? 'active');

            return [
                $user->id,
                $user->matricule ?? 'N/A',
                $user->nom,
                $user->prenom,
                $user->email,
                $user->telephone ?? 'Non renseigné',
                $user->isAdmin() ? 'Administrateur' : 'Agent Terrain',
                $statusLabel,
                $dateEmbauche,
                $dateCreation,
                $dateMiseAJour,
                $lastActivity,
                $enqueteStatsText,
                $permissions,
                $user->historiqueModifications()->count(),
                $this->getAccountAge($user),
                $this->getCompletenessScore($user)
            ];
        }

        public function headings(): array {
            return [
                'ID',
                'Matricule',
                'Nom',
                'Prénom',
                'Email',
                'Téléphone',
                'Rôle',
                'Statut',
                'Date d\'embauche',
                'Date de création',
                'Dernière mise à jour',
                'Dernière activité',
                'Statistiques enquêtes',
                'Permissions',
                'Activités enregistrées',
                'Ancienneté (jours)',
                'Score complétude',
            ];

        }

        public function columnWidths(): array {
            return [
                'A' => 8,   // ID
                'B' => 12,  // Matricule
                'C' => 15,  // Nom
                'D' => 15,  // Prénom
                'E' => 25,  // Email
                'F' => 15,  // Téléphone
                'G' => 15,  // Rôle
                'H' => 15,  // Statut
                'I' => 15,  // Date embauche
                'J' => 18,  // Date création
                'K' => 18,  // Dernière mise à jour
                'L' => 18,  // Dernière activité
                'M' => 30,  // Statistiques
                'N' => 25,  // Permissions
                'O' => 10,  // Activités
                'P' => 12,  // Ancienneté
                'Q' => 12,  // Score
            ];
        }

        public function styles(Worksheet $sheet) {
            $sheet->getStyle('A1:Q1')->getFont()->setBold(true);
            $sheet->getStyle('A1:Q1')->getFill()->setFillType(Fill::FILL_SOLID);
            $sheet->getStyle('A1:Q1')->getFill()->getStartColor()->setARGB('FF2563EB');
            $sheet->getStyle('A1:Q1')->getFont()->getColor()->setARGB('FFFFFFFF');
            $sheet->getStyle('A1:Q1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A1:Q1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

            $sheet->getStyle('A1:Q' . ($this->users->count() + 1))
            ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            $lastRow = $this->users->count() + 1;

             for ($row = 2; $row <= $lastRow; $row++) {
                $roleCell = $sheet->getCell('G' . $row);
                if ($roleCell->getValue() === 'Administrateur') {
                    $sheet->getStyle('G' . $row)
                        ->getFont()->getColor()->setARGB('FFEF4444'); // Rouge pour admin
                    $sheet->getStyle('G' . $row)
                        ->getFont()->setBold(true);
                } else {
                    $sheet->getStyle('G' . $row)
                        ->getFont()->getColor()->setARGB('FF10B981'); // Vert pour agent
                }
             }

            $statusCell = $sheet->getCell('H' . $row);
            $statusColor = $this->getStatusColor($statusCell->getValue());
            $sheet->getStyle('H' . $row)
                ->getFont()->getColor()->setARGB($statusColor);  
                
            $sheet->setAutoFilter('A1:Q1');

            // Figer la première ligne
            $sheet->freezePane('A2');

            return [
                1 => [
                    'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF2563EB']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ],
            ];
  
        }

        public function title(): string{
            return 'Utilisateurs SENUM';
        }

        public function registerEvents(): array {
            return [
                AfterSheet::class => function(AfterSheet $event) {
                    // Ajouter un en-tête avec les métadonnées
                    $this->addMetadataHeader($event);
                    
                    // Ajouter des statistiques en bas
                    $this->addStatisticsFooter($event);
                },
            ];
        }

        private function addMetadataHeader(AfterSheet $event) {
            $sheet = $event->sheet->getDelegate();

            $sheet->insertNewRowBefore(1, 4);
        
            // Métadonnées
            $sheet->setCellValue('A1', 'EXPORT DES UTILISATEURS - SENUM SURVEY');
            $sheet->mergeCells('A1:Q1');
            $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
            $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $sheet->setCellValue('A2', 'Date d\'export : ' . $this->exportDate->format('d/m/Y H:i'));
            $sheet->setCellValue('A3', 'Nombre d\'utilisateurs : ' . $this->users->count());
            
            // Appliquer les filtres
            $filtersText = $this->getFiltersText();
            if ($filtersText) {
                $sheet->setCellValue('A4', 'Filtres appliqués : ' . $filtersText);
            }

            $sheet->mergeCells('A2:Q2');
            $sheet->mergeCells('A3:Q3');
            if ($filtersText) {
                $sheet->mergeCells('A4:Q4');
            }

            $metaStyle = $sheet->getStyle('A2:A' . ($filtersText ? '4' : '3'));
            $metaStyle->getFont()->setSize(10);
            $metaStyle->getFont()->getColor()->setARGB('FF64748B');
            
            // Réappliquer le style de l'en-tête des données (qui est maintenant à la ligne 5)
            $headerRow = $filtersText ? 5 : 4;
            $sheet->getStyle('A' . $headerRow . ':Q' . $headerRow)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF2563EB']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);
        }

        private function addStatisticsFooter(AfterSheet $event){
            $sheet = $event->sheet->getDelegate();
            
            $dataStartRow = $this->users->count() + ($this->filters ? 5 : 4) + 1;
            $footerRow = $dataStartRow + 2;
            
            // Statistiques
            $stats = $this->calculateStatistics();
            
            $sheet->setCellValue('A' . $footerRow, 'STATISTIQUES GÉNÉRALES');
            $sheet->mergeCells('A' . $footerRow . ':C' . $footerRow);
            $sheet->getStyle('A' . $footerRow)->getFont()->setBold(true)->setSize(12);
            
            $footerRow++;
            
            $sheet->setCellValue('A' . $footerRow, 'Administrateurs :');
            $sheet->setCellValue('B' . $footerRow, $stats['admins']);
            $sheet->setCellValue('C' . $footerRow, $this->formatPercentage($stats['admins_percentage']));
            
            $footerRow++;
            
            $sheet->setCellValue('A' . $footerRow, 'Agents :');
            $sheet->setCellValue('B' . $footerRow, $stats['agents']);
            $sheet->setCellValue('C' . $footerRow, $this->formatPercentage($stats['agents_percentage']));
            
            $footerRow++;
            
            $sheet->setCellValue('A' . $footerRow, 'Moyenne d\'ancienneté :');
            $sheet->setCellValue('B' . $footerRow, $stats['avg_account_age'] . ' jours');
            
            $footerRow++;
            
            $sheet->setCellValue('A' . $footerRow, 'Utilisateurs avec enquêtes :');
            $sheet->setCellValue('B' . $footerRow, $stats['users_with_enquetes']);
            $sheet->setCellValue('C' . $footerRow, $this->formatPercentage($stats['users_with_enquetes_percentage']));
            
            // Style du footer
            $footerRange = 'A' . ($dataStartRow + 2) . ':C' . $footerRow;
            $sheet->getStyle($footerRange)->getBorders()->getTop()->setBorderStyle(Border::BORDER_MEDIUM);
            $sheet->getStyle($footerRange)->getBorders()->getTop()->getColor()->setARGB('FF2563EB');
            $sheet->getStyle($footerRange)->getFill()->setFillType(Fill::FILL_SOLID);
            $sheet->getStyle($footerRange)->getFill()->getStartColor()->setARGB('FFF8FAFC');
        }

        private function getLastActivity(User $user) {
            $lastActivity = $user->historiqueModifications()
                ->latest()
                ->first();
                
            return $lastActivity 
                ? $lastActivity->created_at->format('d/m/Y H:i')
                : 'Aucune activité';
        }

        private function getStatusLabel($status) {
            $labels = [
                'active' => 'Actif',
                'inactive' => 'Inactif',
                'suspended' => 'Suspendu',
                'pending' => 'En attente',
                'deleted' => 'Supprimé',
            ];
            
            return $labels[$status] ?? ucfirst($status);
        }

        private function getStatusColor($status) {
            $colors = [
                'Actif' => 'FF10B981',      // Vert
                'Inactif' => 'FF6B7280',    // Gris
                'Suspendu' => 'FFEF4444',   // Rouge
                'En attente' => 'FFF59E0B', // Orange
                'Supprimé' => 'FF1F2937',   // Noir
            ];
        
            return $colors[$status] ?? 'FF000000';
        }

        private function getAccountAge(User $user)
        {
            return $user->created_at->diffInDays(now());
        }

        private function getCompletenessScore(User $user) {
            $score = 0;
            $maxScore = 6;

            if (!empty($user->nom)) $score++;
            if (!empty($user->prenom)) $score++;
            if (!empty($user->email)) $score++;
            if (!empty($user->telephone)) $score++;
            if (!empty($user->matricule)) $score++;
            if (!empty($user->date_embauche)) $score++;
            
            return round(($score / $maxScore) * 100);
        }

        private function getFiltersText() {
            if (empty($this->filters)) {
                    return null;
            }
        
            $texts = [];

            if (isset($this->filters['role'])) {
                $roleLabel = $this->filters['role'] === 'admin' ? 'Administrateurs' : 'Agents';
                $texts[] = "Rôle : {$roleLabel}";
            }

              return implode(' | ', $texts);
        }

        private function calculateStatistics()
    {
        $total = $this->users->count();
        $admins = $this->users->filter(fn($user) => $user->isAdmin())->count();
        $agents = $this->users->filter(fn($user) => $user->isAgent())->count();
        
        $usersWithEnquetes = $this->users->filter(function($user) {
            return $user->enquetes()->count() > 0;
        })->count();
        
        $avgAccountAge = $this->users->avg(function($user) {
            return $this->getAccountAge($user);
        });
        
        return [
            'total' => $total,
            'admins' => $admins,
            'admins_percentage' => $total > 0 ? ($admins / $total * 100) : 0,
            'agents' => $agents,
            'agents_percentage' => $total > 0 ? ($agents / $total * 100) : 0,
            'users_with_enquetes' => $usersWithEnquetes,
            'users_with_enquetes_percentage' => $total > 0 ? ($usersWithEnquetes / $total * 100) : 0,
            'avg_account_age' => round($avgAccountAge),
        ];
    }

     private function formatPercentage($value)
    {
        return number_format($value, 1) . '%';
    }
}