<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Etablissement>
 */
class EtablissementFactory extends Factory
{
    
    public function definition(): array
    {
        return [
            //
            'nom' => $this->faker->company(),
            'adresse' => $this->faker->address(),
            'type_etablissement' => $this->faker->randomElement(['ecole', 'universite', 'entreprise', 'hopital', 'administration']),
            'telephone' => $this->faker->phoneNumber(),
            'email' => $this->faker->companyEmail(),
            'latitude' => $this->faker->latitude(),
            'longitude' => $this->faker->longitude(),
            'lien_maps' => $this->faker->url(),
        ];
    }
}
