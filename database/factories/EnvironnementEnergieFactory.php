<?php

namespace Database\Factories;

use App\Models\InfrastructureReseau;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnvironnementEnergieFactory extends Factory
{
    public function definition(): array
    {
        return [
            'infrastructure_id' => InfrastructureReseau::factory(),
            'circuit_secteur' => $this->faker->boolean(85),
            'circuit_ondule' => $this->faker->boolean(70),
            'onduleur_central_fonctionnel' => $this->faker->boolean(60),
            'onduleur_monoposte_fonctionnel' => $this->faker->boolean(50),
            'securite_electronique' => $this->faker->boolean(40),
            'panneaux_solaires' => $this->faker->boolean(20),
            'nb_prises_electriques' => $this->faker->numberBetween(10, 100),
            'securite_physique' => $this->faker->boolean(75),
            'observations' => $this->faker->optional(0.3)->text(100),
        ];
    }
}