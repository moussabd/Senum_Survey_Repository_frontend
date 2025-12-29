<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Enquete;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InformationsGenerales>
 */
class InformationsGeneralesFactory extends Factory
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
            'nom_directeur' => $this->faker->name(),
            'telephone_directeur' => $this->faker->phoneNumber(),
            'email_directeur' => $this->faker->safeEmail(),
            'interlocuteur_est_directeur' => $this->faker->boolean(70),

            //
        ];
    }
}
