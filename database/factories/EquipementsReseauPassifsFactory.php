<?php

namespace Database\Factories;

use App\Models\Inventaire;
use Illuminate\Database\Eloquent\Factories\Factory;

class EquipementsPassifsFactory extends Factory
{
    public function definition(): array
    {
        return [
            'inventaire_id' => Inventaire::factory(),
            'type_equipement' => $this->faker->randomElement(['Panneau de brassage', 'Baie', 'Gaine', 'Prise RJ45']),
            'localisation' => $this->faker->randomElement(['Local technique', 'Couloir', 'Salle']),
            'nb_unites' => $this->faker->numberBetween(1, 50),
            'type_panneau' => $this->faker->randomElement(['19"', '23"', 'Murale']),
        ];
    }
}
