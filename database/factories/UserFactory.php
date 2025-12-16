<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{

    public function definition(): array
    {

        $role = $this->faker->randomElement(['admin', 'agent']);
        $baseData = [
            'nom' => $this->faker->lastName(),
            'prenom' => $this->faker->firstName(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'mot_de_passe' => Hash::make('password123'),
            'remember_token' => Str::random(10),
            'telephone' => $this->faker->phoneNumber(),
        ];

        if($role === 'agent') {
            $baseData['role'] = 'agent';
            $baseData['matricule'] = 'AG'. str_pad($this->faker->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT);
            $baseData['date_embauche'] = $this->faker->dateTimeBetween('-5 years', 'now');
        } else {
            $baseData['role'] = 'admin';
            $baseData['permissions'] = json_encode(['read', 'write', 'delete', 'manage_users']);
        }

        return $baseData;
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
            'permissions' => json_encode(['read', 'write', 'delete', 'manage_users']),
            'matricule' => null,
            'date_embauche' => null,
        ]);
    }

    public function agent(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'agent',
            'matricule' => 'AG' . str_pad($this->faker->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'date_embauche' => $this->faker->dateTimeBetween('-5 years', 'now'),
            'permissions' => null,
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
