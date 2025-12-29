<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Enquete;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CaracteristiquesBatiment>
 */
class CaracteristiquesBatimentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'enquete_id' => Enquete::factory(),
            'nb_etages' => $this->faker->numberBetween(1,10),
            'nb_pieces_par_etage' => $this->faker->numberBetween(5, 30),
            'type_structure' => $this->faker->randomElement(['Béton', 'Acier', 'Bois', 'Mixte']),
            'faux_plafonds' => $this->faker->boolean(60),
            'surface_totale' => $this->faker->numberBetween(200, 5000),
            'gaines_techniques' => $this->faker->boolean(70),
            'observations' => $this->faker->optional(0.4)->text(150),
            //
        ];
    }
}
