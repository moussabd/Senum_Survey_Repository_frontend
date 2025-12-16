<?php

namespace Database\Factories;

use App\Models\InfrastructureReseau;
use Illuminate\Database\Eloquent\Factories\Factory;

class EquipementsWANFactory extends Factory
{
    public function definition(): array
    {
        return [
            'infrastructure_id' => InfrastructureReseau::factory(),
            'baies_presentes' => $this->faker->boolean(80),
            'quantite_baies' => $this->faker->numberBetween(1, 5),
            'nb_unites' => $this->faker->numberBetween(1, 20),
            'emplacement_baies' => $this->faker->randomElement(['Local technique', 'Salle serveur', 'Bureau']),
            'securite_baies' => $this->faker->boolean(60),
            'equipements_PoE' => $this->faker->boolean(70),
            'internet_disponible' => $this->faker->boolean(90),
            'etat_connexion' => $this->faker->randomElement(['Stable', 'Intermittent', 'Aucune']),
            'debit_upload' => $this->faker->numberBetween(10, 100),
            'debit_download' => $this->faker->numberBetween(50, 1000),
            'type_liaison' => $this->faker->randomElement(['Fibre', 'ADSL', 'Satellite', 'Radio']),
            'equipement_edge' => $this->faker->randomElement(['Routeur Cisco', 'Firewall Fortinet', 'Switch Ubiquiti']),
            'observations' => $this->faker->optional(0.3)->text(150),
        ];
    }
}