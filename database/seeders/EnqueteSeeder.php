<?php

namespace Database\Seeders;

use App\Models\Enquete;
use App\Models\InformationsGenerales;
use App\Models\Connectivite;
use App\Models\CaracteristiquesBatiment;
use App\Models\InfrastructureReseau;
use App\Models\WIFI;
use App\Models\Cablage;
use App\Models\EquipementsWAN;
use App\Models\EnvironnementEnergie;
use App\Models\ObjectifsConnectivite;
use App\Models\Inventaire;
use App\Models\EquipementsReseauActifs;
use App\Models\EquipementsPassifs;
use App\Models\EquipementsEnergie;
use App\Models\Image;
use App\Models\Fournisseur;
use App\Models\HistoriqueModification;
use App\Models\User;
use App\Models\Etablissement;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class EnqueteSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer tous les agents
        $agents = User::where('role', 'agent')->get();
        $etablissements = Etablissement::all();
        $fournisseurs = Fournisseur::all();

        // Créer 15 enquêtes avec des données spécifiques
        for ($i = 1; $i <= 15; $i++) {
            $agent = $agents->random();
            $etablissement = $etablissements->random();
            
            // Déterminer le statut basé sur l'index
            $statuses = ['brouillon', 'en_cours', 'valide', 'rejete'];
            $statut = $statuses[$i % 4];
            
            $dateCreation = Carbon::now()->subDays(rand(1, 60));
            $dateValidation = $statut == 'valide' || $statut == 'rejete' 
                ? $dateCreation->copy()->addDays(rand(1, 10)) 
                : null;

            // Créer l'enquête
            $enquete = Enquete::create([
                'date_creation' => $dateCreation,
                'date_validation' => $dateValidation,
                'statut' => $statut,
                'agent_id' => $agent->id,
                'etablissement_id' => $etablissement->id,
            ]);

            // Créer les informations générales
            InformationsGenerales::create([
                'enquete_id' => $enquete->id,
                'nom_directeur' => fake()->name(),
                'telephone_directeur' => fake()->phoneNumber(),
                'email_directeur' => fake()->safeEmail(),
                'interlocuteur_est_directeur' => fake()->boolean(70),
            ]);

            // Créer la connectivité
            Connectivite::create([
                'enquete_id' => $enquete->id,
                'responsable_site' => fake()->name(),
                'correspondant_technique' => fake()->name(),
                'connexion_internet' => fake()->randomElement(['ADSL', 'Fibre', 'Satellite', '4G', 'Aucune']),
                'observations' => fake()->optional(0.5)->text(200),
            ]);

            // Caractéristiques du bâtiment
            CaracteristiquesBatiment::create([
                'enquete_id' => $enquete->id,
                'nb_etages' => rand(1, 8),
                'nb_pieces_par_etage' => rand(5, 25),
                'type_structure' => fake()->randomElement(['Béton', 'Acier', 'Bois', 'Mixte']),
                'faux_plafonds' => fake()->boolean(60),
                'surface_totale' => rand(500, 3000),
                'gaines_techniques' => fake()->boolean(70),
                'observations' => fake()->optional(0.4)->text(150),
            ]);

            // Infrastructure réseau
            $infrastructure = InfrastructureReseau::create([
                'enquete_id' => $enquete->id,
            ]);

            // WIFI
            WIFI::create([
                'infrastructure_id' => $infrastructure->id,
                'nb_points_acces' => rand(2, 15),
                'marque_AP' => fake()->randomElement(['Cisco', 'Ubiquiti', 'Aruba', 'TP-Link']),
                'position_AP' => fake()->randomElement(['Plafond', 'Mur', 'Baie']),
                'nb_SSID' => rand(1, 3),
                'noms_SSID' => json_encode(['WIFI-Admin', 'WIFI-Invites', 'WIFI-Staff']),
                'SSID_visibles' => fake()->boolean(80),
                'type_securite' => fake()->randomElement(['WPA2', 'WPA3']),
                'tests_signal' => fake()->boolean(60),
                'outil_test' => 'WiFi Analyzer',
                'zones_faible_couverture' => json_encode(['Salle 101', 'Couloir Est']),
                'controleur_existant' => fake()->boolean(40),
                'observations' => fake()->optional(0.3)->text(100),
            ]);

            // Câblage
            Cablage::create([
                'infrastructure_id' => $infrastructure->id,
                'type_cable' => fake()->randomElement(['CAT5e', 'CAT6', 'CAT6A']),
                'etat_cablage' => fake()->randomElement(['Excellent', 'Bon', 'Moyen']),
                'date_installation' => fake()->dateTimeBetween('-5 years', 'now'),
                'type_cable_requis' => 'CAT6A',
                'nb_cables_requis' => rand(100, 400),
                'schema_disponible' => fake()->boolean(50),
                'observations' => fake()->optional(0.4)->text(120),
            ]);

            // Équipements WAN
            EquipementsWAN::create([
                'infrastructure_id' => $infrastructure->id,
                'baies_presentes' => fake()->boolean(80),
                'quantite_baies' => rand(1, 3),
                'nb_unites' => rand(5, 15),
                'emplacement_baies' => fake()->randomElement(['Local technique', 'Salle serveur']),
                'securite_baies' => fake()->boolean(60),
                'equipements_PoE' => fake()->boolean(70),
                'internet_disponible' => fake()->boolean(90),
                'etat_connexion' => fake()->randomElement(['Stable', 'Intermittent']),
                'debit_upload' => rand(20, 100),
                'debit_download' => rand(100, 500),
                'type_liaison' => fake()->randomElement(['Fibre', 'ADSL']),
                'equipement_edge' => fake()->randomElement(['Routeur Cisco', 'Firewall Fortinet']),
                'observations' => fake()->optional(0.3)->text(150),
            ]);

            // Environnement énergie
            EnvironnementEnergie::create([
                'infrastructure_id' => $infrastructure->id,
                'circuit_secteur' => fake()->boolean(85),
                'circuit_ondule' => fake()->boolean(70),
                'onduleur_central_fonctionnel' => fake()->boolean(60),
                'onduleur_monoposte_fonctionnel' => fake()->boolean(50),
                'securite_electronique' => fake()->boolean(40),
                'panneaux_solaires' => fake()->boolean(20),
                'nb_prises_electriques' => rand(20, 80),
                'securite_physique' => fake()->boolean(75),
                'observations' => fake()->optional(0.3)->text(100),
            ]);

            // Objectifs connectivité
            ObjectifsConnectivite::create([
                'enquete_id' => $enquete->id,
                'nb_prises_RJ45' => rand(50, 250),
                'nb_points_acces_requis' => rand(10, 30),
                'controleur_central' => fake()->boolean(60),
                'pop_plus_proche' => fake()->city(),
                'observations' => fake()->optional(0.4)->text(180),
            ]);

            // Inventaire
            $inventaire = Inventaire::create([
                'enquete_id' => $enquete->id,
            ]);

            // Équipements réseau actifs
            for ($j = 1; $j <= rand(2, 4); $j++) {
                EquipementsReseauActifs::create([
                    'inventaire_id' => $inventaire->id,
                    'nom' => 'Switch-' . $j,
                    'localisation' => 'Baie principale',
                    'type' => fake()->randomElement(['Switch', 'Routeur', 'Firewall']),
                    'marque' => fake()->randomElement(['Cisco', 'Ubiquiti', 'Aruba']),
                    'modele' => fake()->bothify('WS-C###'),
                    'obsolescence' => fake()->randomElement(['Récent', 'Moyen']),
                    'PoE' => fake()->boolean(50),
                ]);
            }

            // Équipements passifs
            for ($j = 1; $j <= rand(1, 3); $j++) {
                EquipementsPassifs::create([
                    'inventaire_id' => $inventaire->id,
                    'type_equipement' => 'Panneau de brassage',
                    'localisation' => 'Local technique',
                    'nb_unites' => rand(24, 48),
                    'type_panneau' => '19"',
                ]);
            }

            // Équipements énergie
            for ($j = 1; $j <= rand(1, 2); $j++) {
                EquipementsEnergie::create([
                    'inventaire_id' => $inventaire->id,
                    'nom' => 'Onduleur-' . $j,
                    'localisation' => 'Salle serveur',
                    'source_secteur' => true,
                    'onduleur' => true,
                    'groupe_electrogene' => $j == 1 ? true : false,
                ]);
            }

            // Images
            $categories = ['Exterieur', 'Interieur', 'Equipement', 'Cablage'];
            for ($j = 1; $j <= rand(2, 4); $j++) {
                Image::create([
                    'enquete_id' => $enquete->id,
                    'nom_fichier' => 'photo_' . $enquete->id . '_' . $j . '.jpg',
                    'type_fichier' => 'image/jpeg',
                    'taille' => rand(500000, 2000000),
                    'date_upload' => fake()->dateTimeBetween($dateCreation, 'now'),
                    'categorie' => $categories[array_rand($categories)],
                ]);
            }

            // Historique des modifications
            $modifications = [
                'Enquête créée',
                'Informations générales complétées',
                'Infrastructure réseau documentée',
                'Inventaire réalisé',
                'Photos ajoutées',
            ];
            
            for ($j = 1; $j <= rand(1, 3); $j++) {
                HistoriqueModification::create([
                    'enquete_id' => $enquete->id,
                    'date_modification' => fake()->dateTimeBetween($dateCreation, 'now'),
                    'utilisateur_id' => $agent->id,
                    'modifications' => json_encode([
                        'action' => $modifications[array_rand($modifications)],
                        'details' => 'Modification effectuée par ' . $agent->prenom . ' ' . $agent->nom,
                        'timestamp' => now()->toDateTimeString(),
                    ]),
                ]);
            }

            // Associer des fournisseurs à l'enquête
            $nbFournisseurs = rand(1, 3);
            $fournisseursSelectionnes = $fournisseurs->random($nbFournisseurs);
            $enquete->fournisseurs()->attach($fournisseursSelectionnes->pluck('id')->toArray());
        }

        // Créer 15 enquêtes supplémentaires avec factory pour avoir 30 au total
        Enquete::factory()->count(15)->create()->each(function ($enquete) use ($agents, $etablissements, $fournisseurs) {
            // Informations générales
            InformationsGenerales::factory()->create(['enquete_id' => $enquete->id]);
            
            // Connectivité
            Connectivite::factory()->create(['enquete_id' => $enquete->id]);
            
            // Caractéristiques du bâtiment
            CaracteristiquesBatiment::factory()->create(['enquete_id' => $enquete->id]);
            
            // Infrastructure réseau et sous-tables
            $infrastructure = InfrastructureReseau::factory()->create(['enquete_id' => $enquete->id]);
            
            WIFI::factory()->create(['infrastructure_id' => $infrastructure->id]);
            Cablage::factory()->create(['infrastructure_id' => $infrastructure->id]);
            EquipementsWAN::factory()->create(['infrastructure_id' => $infrastructure->id]);
            EnvironnementEnergie::factory()->create(['infrastructure_id' => $infrastructure->id]);
            
            // Objectifs connectivité
            ObjectifsConnectivite::factory()->create(['enquete_id' => $enquete->id]);
            
            // Inventaire et équipements
            $inventaire = Inventaire::factory()->create(['enquete_id' => $enquete->id]);
            
            EquipementsReseauActifs::factory()->count(rand(1, 3))->create(['inventaire_id' => $inventaire->id]);
            EquipementsPassifs::factory()->count(rand(1, 2))->create(['inventaire_id' => $inventaire->id]);
            EquipementsEnergie::factory()->count(rand(1, 2))->create(['inventaire_id' => $inventaire->id]);
            
            // Images
            Image::factory()->count(rand(1, 3))->create(['enquete_id' => $enquete->id]);
            
            // Historique
            HistoriqueModification::factory()->count(rand(1, 2))->create([
                'enquete_id' => $enquete->id,
                'utilisateur_id' => $enquete->agent_id,
            ]);
            
            // Fournisseurs
            $nbFournisseurs = rand(1, 3);
            $fournisseursSelectionnes = $fournisseurs->random($nbFournisseurs);
            $enquete->fournisseurs()->attach($fournisseursSelectionnes->pluck('id')->toArray());
        });
    }
}