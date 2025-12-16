<?php

namespace Database\Factories;

use App\Models\Enquete;
use Illuminate\Database\Eloquent\Factories\Factory;

class ObjectifsConnectiviteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'enquete_id' => Enquete::factory(),
            'nb_prises_RJ45' => $this->faker->numberBetween(20, 200),
            'nb_points_acces_requis' => $this->faker->numberBetween(5, 50),
            'controleur_central' => $this->faker->boolean(60),
            'pop_plus_proche' => $this->faker->city(),
            'observations' => $this->faker->optional(0.4)->text(180),
        ];
    }
}