<?php

namespace Database\Seeders;

use App\Models\Fournisseur;
use Illuminate\Database\Seeder;

class FournisseurSeeder extends Seeder
{
    public function run(): void
    {
        $fournisseurs = [
            ['nom' => 'Sonatel'],
            ['nom' => 'Expresso'],
            ['nom' => 'Free Sénégal'],
            ['nom' => 'Cisco Systems'],
            ['nom' => 'Ubiquiti Networks'],
            ['nom' => 'Huawei Technologies'],
            ['nom' => 'Dell Technologies'],
            ['nom' => 'HP Enterprise'],
            ['nom' => 'Schneider Electric'],
            ['nom' => 'APC by Schneider'],
        ];

        foreach ($fournisseurs as $fournisseur) {
            Fournisseur::create($fournisseur);
        }
    }
}