<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Etablissement;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnqueteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'date_creation' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'date_validation' => $this->faker->optional(0.7)->dateTimeBetween('-7 days', 'now'),
            'statut' => $this->faker->randomElement(['brouillon', 'en_cours', 'valide', 'rejete']),
            'agent_id' => User::factory()->agent(),
            'etablissement_id' => Etablissement::factory(),
        ];
    }

    public function brouillon(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'brouillon',
            'date_validation' => null,
        ]);
    }

    public function enCours(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'en_cours',
            'date_validation' => null,
        ]);
    }

    public function valide(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'valide',
            'date_validation' => $this->faker->dateTimeBetween('-7 days', 'now'),
        ]);
    }

    public function rejete(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'rejete',
            'date_validation' => $this->faker->dateTimeBetween('-7 days', 'now'),
        ]);
    }
}