<?php

namespace App\Exports;

use App\Models\Enquete;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class EnqueteExport implements FromCollection, WithTitle, WithHeadings, WithMapping, WithStyles, WithEvents {
    protected $enquete;

    public function __construct(Enquete $enquete) {
        $this->enquete = $enquete->loadFullRelations();
    }

    public function collection() {
        return collect([$this->enquete]);
    }

    public function title(): string {
        return 'Enquete '. $this->enquete->numero;
    }

    public function headings(): array {
        return [
             'Numéro d\'enquête',
            'Date de création',
            'Statut',
            'Date de validation',
            'Agent',
            
            // Section: Établissement
            'Établissement',
            'Type d\'établissement',
            'Adresse',
            'Ville',
            'Téléphone',
            'Email',
            
            // Section: Informations générales
            'Nom du directeur',
            'Téléphone directeur',
            'Email directeur',
            'Interlocuteur est directeur',
            
            // Section: Connectivité
            'Responsable site',
            'Correspondant technique',
            'Connexion Internet',
            'Observations connectivité',
            
            // Section: Caractéristiques bâtiment
            'Nombre d\'étages',
            'Pièces par étage',
            'Type de structure',
            'Faux plafonds',
            'Surface totale (m²)',
            'Gaines techniques',
            'Observations bâtiment',
            
            // Section: Infrastructure réseau - WIFI
            'Points d\'accès existants',
            'Marque AP',
            'Position AP',
            'Nombre de SSID',
            'Noms SSID',
            'SSID visibles',
            'Type de sécurité',
            'Tests signal effectués',
            'Outil de test',
            'Zones faible couverture',
            'Contrôleur existant',
            'Observations WIFI',
            
            // Section: Infrastructure réseau - Câblage
            'Type de câble',
            'État câblage',
            'Date installation',
            'Type câble requis',
            'Nombre câbles requis',
            'Schéma disponible',
            'Observations câblage',
            
            // Section: Infrastructure réseau - Équipements WAN
            'Baies présentes',
            'Quantité baies',
            'Nombre d\'unités',
            'Emplacement baies',
            'Sécurité baies',
            'Équipements PoE',
            'Internet disponible',
            'État connexion',
            'Débit upload',
            'Débit download',
            'Type liaison',
            'Équipement edge',
            'Observations WAN',
            
            // Section: Infrastructure réseau - Environnement énergie
            'Circuit secteur',
            'Circuit ondulé',
            'Onduleur central fonctionnel',
            'Onduleur monoposte fonctionnel',
            'Sécurité électronique',
            'Panneaux solaires',
            'Nombre prises électriques',
            'Sécurité physique',
            'Observations énergie',
            
            // Section: Objectifs connectivité
            'Prises RJ45 requises',
            'Points d\'accès requis',
            'Contrôleur central',
            'POP le plus proche',
            'Observations objectifs',
            
            // Section: Inventaire - Équipements actifs
            'Équipements actifs',
            
            // Section: Inventaire - Équipements passifs
            'Équipements passifs',
            
            // Section: Inventaire - Équipements énergie
            'Équipements énergie',
            
            // Section: Images
            'Nombre d\'images',
            
            // Section: Fournisseurs
            'Fournisseurs',
        ];
    }

    public function map($enquete): array {
        return [
            $enquete->numero,
            $enquete->date_creation->format('d/m/Y'),
            $enquete->statut_label,
             $enquete->date_validation?->format('d/m/Y H:i'),
            $enquete->agent?->full_name,
            
            // Section: Établissement
            $enquete->etablissement?->nom,
            $enquete->etablissement?->type,
            $enquete->etablissement?->adresse,
            $enquete->etablissement?->ville,
            $enquete->etablissement?->telephone,
            $enquete->etablissement?->email,
            
            // Section: Informations générales
            $enquete->informationsGenerales?->nom_directeur,
            $enquete->informationsGenerales?->telephone_directeur,
            $enquete->informationsGenerales?->email_directeur,
            $this->formatBoolean($enquete->informationsGenerales?->interlocuteur_est_directeur),
            
            // Section: Connectivité
            $enquete->connectivite?->responsable_site,
            $enquete->connectivite?->correspondant_technique,
            $enquete->connectivite?->connexion_internet,
            $enquete->connectivite?->observations,
            
            // Section: Caractéristiques bâtiment
            $enquete->caracteristiquesBatiment?->nb_etages,
            $enquete->caracteristiquesBatiment?->nb_pieces_par_etage,
            $enquete->caracteristiquesBatiment?->type_structure,
            $this->formatBoolean($enquete->caracteristiquesBatiment?->faux_plafonds),
            $enquete->caracteristiquesBatiment?->surface_totale,
            $this->formatBoolean($enquete->caracteristiquesBatiment?->gaines_techniques),
            $enquete->caracteristiquesBatiment?->observations,
            
            // Section: Infrastructure réseau - WIFI
            $enquete->infrastructureReseau?->wifi?->nb_points_acces,
            $enquete->infrastructureReseau?->wifi?->marque_AP,
            $enquete->infrastructureReseau?->wifi?->position_AP,
            $enquete->infrastructureReseau?->wifi?->nb_SSID,
            $this->formatArray($enquete->infrastructureReseau?->wifi?->noms_SSID),
            $this->formatBoolean($enquete->infrastructureReseau?->wifi?->SSID_visibles),
            $enquete->infrastructureReseau?->wifi?->type_securite,
            $this->formatBoolean($enquete->infrastructureReseau?->wifi?->tests_signal),
            $enquete->infrastructureReseau?->wifi?->outil_test,
            $this->formatArray($enquete->infrastructureReseau?->wifi?->zones_faible_couverture),
            $this->formatBoolean($enquete->infrastructureReseau?->wifi?->controleur_existant),
            $enquete->infrastructureReseau?->wifi?->observations,
            
            // Section: Infrastructure réseau - Câblage
            $enquete->infrastructureReseau?->cablage?->type_cable,
            $enquete->infrastructureReseau?->cablage?->etat_cablage,
            $enquete->infrastructureReseau?->cablage?->date_installation?->format('d/m/Y'),
            $enquete->infrastructureReseau?->cablage?->type_cable_requis,
            $enquete->infrastructureReseau?->cablage?->nb_cables_requis,
            $this->formatBoolean($enquete->infrastructureReseau?->cablage?->schema_disponible),
            $enquete->infrastructureReseau?->cablage?->observations,
            
            // Section: Infrastructure réseau - Équipements WAN
            $this->formatBoolean($enquete->infrastructureReseau?->equipementsWAN?->baies_presentes),
            $enquete->infrastructureReseau?->equipementsWAN?->quantite_baies,
            $enquete->infrastructureReseau?->equipementsWAN?->nb_unites,
            $enquete->infrastructureReseau?->equipementsWAN?->emplacement_baies,
            $this->formatBoolean($enquete->infrastructureReseau?->equipementsWAN?->securite_baies),
            $this->formatBoolean($enquete->infrastructureReseau?->equipementsWAN?->equipements_PoE),
            $this->formatBoolean($enquete->infrastructureReseau?->equipementsWAN?->internet_disponible),
            $enquete->infrastructureReseau?->equipementsWAN?->etat_connexion,
            $enquete->infrastructureReseau?->equipementsWAN?->debit_upload,
            $enquete->infrastructureReseau?->equipementsWAN?->debit_download,
            $enquete->infrastructureReseau?->equipementsWAN?->type_liaison,
            $enquete->infrastructureReseau?->equipementsWAN?->equipement_edge,
            $enquete->infrastructureReseau?->equipementsWAN?->observations,
            
            // Section: Infrastructure réseau - Environnement énergie
            $this->formatBoolean($enquete->infrastructureReseau?->environnementEnergie?->circuit_secteur),
            $this->formatBoolean($enquete->infrastructureReseau?->environnementEnergie?->circuit_ondule),
            $this->formatBoolean($enquete->infrastructureReseau?->environnementEnergie?->onduleur_central_fonctionnel),
            $this->formatBoolean($enquete->infrastructureReseau?->environnementEnergie?->onduleur_monoposte_fonctionnel),
            $this->formatBoolean($enquete->infrastructureReseau?->environnementEnergie?->securite_electronique),
            $this->formatBoolean($enquete->infrastructureReseau?->environnementEnergie?->panneaux_solaires),
            $enquete->infrastructureReseau?->environnementEnergie?->nb_prises_electriques,
            $this->formatBoolean($enquete->infrastructureReseau?->environnementEnergie?->securite_physique),
            $enquete->infrastructureReseau?->environnementEnergie?->observations,
            
            // Section: Objectifs connectivité
            $enquete->objectifsConnectivite?->nb_prises_RJ45,
            $enquete->objectifsConnectivite?->nb_points_acces_requis,
            $this->formatBoolean($enquete->objectifsConnectivite?->controleur_central),
            $enquete->objectifsConnectivite?->pop_plus_proche,
            $enquete->objectifsConnectivite?->observations,
            
            // Section: Inventaire - Équipements actifs
            $this->formatEquipementsActifs($enquete),
            
            // Section: Inventaire - Équipements passifs
            $this->formatEquipementsPassifs($enquete),
            
            // Section: Inventaire - Équipements énergie
            $this->formatEquipementsEnergie($enquete),
            
            // Section: Images
            $enquete->images->count(),
            
            // Section: Fournisseurs
            $this->formatFournisseurs($enquete),
        ];
    }

    public function styles(Worksheet $sheet) {
        $sheet->getStyle('A1:AZ1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ], 
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'color' => ['rgb' => '4F81BD'],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
            ]);

        foreach(range('A', 'AZ') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->getStyle('A2:AZ100')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'DDDDDD']
                ]
            ]
        ]);

        $sheet->getStyle('D2:D100')->getNumberFormat()->setFormatCode('"Oui";"Non";"N/A"');

        return [
            1 => ['font' => ['bold' => true]]
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $worksheet = $event->sheet->getDelegate();
                
                // Ajouter un pied de page
                $lastRow = $worksheet->getHighestRow();
                $worksheet->setCellValue('A' . ($lastRow + 2), 
                    'Export généré le ' . now()->format('d/m/Y à H:i:s'));
                $worksheet->setCellValue('A' . ($lastRow + 3), 
                    'Système de gestion des enquêtes');
                
                // Fusionner les cellules pour le pied de page
                $worksheet->mergeCells('A' . ($lastRow + 2) . ':F' . ($lastRow + 2));
                $worksheet->mergeCells('A' . ($lastRow + 3) . ':F' . ($lastRow + 3));
            },
        ];
    }

    private function formatBoolean($value): string
    {
        if ($value === true || $value === 1) return 'Oui';
        if ($value === false || $value === 0) return 'Non';
        return 'N/A';
    }

    private function formatArray($value): string
    {
        if (is_string($value)) {
            $value = json_decode($value, true);
        }
        
        if (is_array($value)) {
            return implode(', ', $value);
        }
        
        return $value ?? '';
    }

    private function formatFournisseurs(Enquete $enquete): string
    {
        return $enquete->fournisseurs
            ->map(fn($f) => $f->nom)
            ->implode(', ');
    }

    private function formatEquipementsActifs(Enquete $enquete): string
    {
        if (!$enquete->inventaire) return '';
        
        return $enquete->inventaire->equipementsReseauActifs
            ->map(fn($e) => "{$e->nom} ({$e->type} - {$e->marque} {$e->modele})")
            ->implode(' | ');
    }

    private function formatEquipementsPassifs(Enquete $enquete): string
    {
        if (!$enquete->inventaire) return '';
        
        return $enquete->inventaire->equipementsPassifs
            ->map(fn($e) => "{$e->type_equipement} ({$e->localisation} - {$e->nb_unites} unités)")
            ->implode(' | ');
    }

    private function formatEquipementsEnergie(Enquete $enquete): string
    {
        if (!$enquete->inventaire) return '';
        
        return $enquete->inventaire->equipementsEnergie
            ->map(fn($e) => "{$e->nom} ({$e->localisation})")
            ->implode(' | ');
    }

    
}