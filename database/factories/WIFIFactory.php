<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\InfrastructureReseau;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\WIFI>
 */
class WIFIFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'infrastructure_id' => InfrastructureReseau::factory(),
            'nb_points_acces' => $this->faker->numberBetween(1,20),
            'marque_AP' => $this->faker->randomElement(['Cisco', 'Ubiquiti', 'Aruba', 'TP-Link', 'MikroTik']),
            'position_AP' => $this->faker->randomElement(['Plafond', 'Mur', 'Baie', 'Extérieur']),
            'nb_SSID' => $this->faker->numberBetween(1,5),
            'noms_SSID' => json_encode([
                $this->faker->word() . '-WIFI',
                $this->faker->word() . '-GUEST',
                $this->faker->word() . '-ADMIN'
            ]),
            'SSID_visibles' => $this->faker->boolean(80),
            'type_securite' => $this->faker->randomElement(['WPA2', 'WPA3', 'WEP', 'Aucune']),
            'tests_signal' => $this->faker->boolean(60),
            'outil_test' => $this->faker->randomElement(['WiFi Analyzer', 'NetSpot', 'Acrylic WiFi']),
            'zones_faible_couverture' => json_encode([
                $this->faker->word() . ' salle',
                $this->faker->word() . ' couloir',
                'Parking'
            ]),
            'controleur_existant' => $this->faker->boolean(40),
            'observations' => $this->faker->optional(0.3)->text(100),
        ];
    }
}
