<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Enquete;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Connectivite>
 */
class ConnectiviteFactory extends Factory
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
            'responsable_site' => $this->faker->name(),
            'correspondant_technique' => $this->faker->name(),
            'connexion_internet' => $this->faker->randomElement(['ADSL', 'Fibre', 'Satellite', '4G',
            '5G','Aucune']),
            'observations' => $this->faker->optional(0.5)->text(200)
        ];
    }
}
