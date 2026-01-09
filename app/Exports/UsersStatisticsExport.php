<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UsersStatisticsExport implements FromArray, WithHeadings, WithStyles, WithTitle
{
    protected $stats;
    
    public function __construct($stats)
    {
        $this->stats = $stats;
    }
    
    public function array(): array
    {
        return [
            ['Total utilisateurs', $this->stats['total_users']],
            ['Utilisateurs actifs', $this->stats['active_users']],
            ['Nouveaux ce mois', $this->stats['new_this_month']],
            ['Administrateurs', $this->stats['admins_count']],
            ['Agents terrain', $this->stats['agents_count']],
            ['Taux d\'activation', $this->calculateActivationRate() . '%'],
        ];
    }
    
    public function headings(): array
    {
        return ['Métrique', 'Valeur'];
    }
    
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A1:B1' => ['fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'color' => ['argb' => 'FF2563EB']]],
        ];
    }
    
    public function title(): string
    {
        return 'Statistiques';
    }
    
    private function calculateActivationRate()
    {
        return $this->stats['total_users'] > 0 
            ? round(($this->stats['active_users'] / $this->stats['total_users']) * 100, 1)
            : 0;
    }
}