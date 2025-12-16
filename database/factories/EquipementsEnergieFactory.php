<?php

namespace Database\Factories;

use App\Models\Inventaire;
use Illuminate\Database\Eloquent\Factories\Factory;

class EquipementsEnergieFactory extends Factory
{
    public function definition(): array
    {
        return [
            'inventaire_id' => Inventaire::factory(),
            'nom' => $this->faker->randomElement(['Onduleur principal', 'Groupe électrogène', 'PDU', 'Batterie']),
            'localisation' => $this->faker->randomElement(['Local technique', 'Salle serveur', 'Extérieur']),
            'source_secteur' => $this->faker->boolean(90),
            'onduleur' => $this->faker->boolean(70),
            'groupe_electrogene' => $this->faker->boolean(40),
        ];
    }
}