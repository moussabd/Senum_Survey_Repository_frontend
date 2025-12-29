<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\InfrastructureReseau;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cablage>
 */
class CablageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'infrastructure_id' => InfrastructureReseau::factory(),
            'type_cable' => $this->faker->randomElement(['Cat5e', 'Cat6', 'Cat6A', 'Cat7', 'Fibre Optique']),
            'etat_cablage' => $this->faker->randomElement(['Excellent','Bon', 'Moyen', 'Dégradé']),
            'date_installation' => $this->faker->dateTimeBetween('-8 years', 'now'),
            'type_cable_requis' => $this->faker->randomElement(['Cat6', 'Cat6A', 'Fibre Optique']),
            'nb_cables_requis' => $this->faker->numberBetween(5, 100),
            'schema_disponible' => $this->faker->boolean(50),
            'observations' => $this->faker->optional(0.4)->text(150),
        ];
    }
}
