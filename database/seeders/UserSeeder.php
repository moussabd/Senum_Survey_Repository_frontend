<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Créer les administrateurs
        $admins = [
            [
                'nom' => 'Admin',
                'prenom' => 'System',
                'email' => 'admin@senumsurvey.com',
                'mot_de_passe' => Hash::make('password123'),
                'role' => 'admin',
                'telephone' => '+221 77 123 45 67',
                'permissions' => json_encode(['read', 'write', 'delete', 'manage_users', 'manage_enquetes']),
            ],
            [
                'nom' => 'Diallo',
                'prenom' => 'Fatou',
                'email' => 'fatou.diallo@senumsurvey.com',
                'mot_de_passe' => Hash::make('password123'),
                'role' => 'admin',
                'telephone' => '+221 76 234 56 78',
                'permissions' => json_encode(['read', 'write', 'manage_enquetes']),
            ]
        ];

        foreach ($admins as $admin) {
            User::updateOrCreate(
                ['email' => $admin['email']], // critère unique
                $admin                        // données à insérer ou mettre à jour
            );
        }

        // Créer les agents
        $agents = [
            [
                'nom' => 'Ndiaye',
                'prenom' => 'Moussa',
                'email' => 'moussa.ndiaye@senumsurvey.com',
                'mot_de_passe' => Hash::make('password123'),
                'role' => 'agent',
                'telephone' => '+221 77 345 67 89',
                'matricule' => 'AG001',
                'date_embauche' => '2022-01-15',
            ],
            [
                'nom' => 'Sow',
                'prenom' => 'Aminata',
                'email' => 'aminata.sow@senumsurvey.com',
                'mot_de_passe' => Hash::make('password123'),
                'role' => 'agent',
                'telephone' => '+221 76 456 78 90',
                'matricule' => 'AG002',
                'date_embauche' => '2022-03-20',
            ],
            [
                'nom' => 'Diop',
                'prenom' => 'Cheikh',
                'email' => 'cheikh.diop@senumsurvey.com',
                'mot_de_passe' => Hash::make('password123'),
                'role' => 'agent',
                'telephone' => '+221 70 567 89 01',
                'matricule' => 'AG003',
                'date_embauche' => '2021-11-10',
            ],
            [
                'nom' => 'Gueye',
                'prenom' => 'Oumar',
                'email' => 'oumar.gueye@senumsurvey.com',
                'mot_de_passe' => Hash::make('password123'),
                'role' => 'agent',
                'telephone' => '+221 78 678 90 12',
                'matricule' => 'AG004',
                'date_embauche' => '2023-02-05',
            ],
            [
                'nom' => 'Mbaye',
                'prenom' => 'Mariama',
                'email' => 'mariama.mbaye@senumsurvey.com',
                'mot_de_passe' => Hash::make('password123'),
                'role' => 'agent',
                'telephone' => '+221 76 789 01 23',
                'matricule' => 'AG005',
                'date_embauche' => '2022-07-30',
            ]
        ];

        foreach ($agents as $agent) {
            User::updateOrCreate(
                ['email' => $agent['email']],
                $agent
            );
        }

        // Créer 5 agents supplémentaires avec factory
        User::factory()->count(5)->agent()->create();
    }
}
