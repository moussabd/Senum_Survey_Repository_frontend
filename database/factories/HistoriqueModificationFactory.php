<?php

namespace Database\Factories;

use App\Models\Enquete;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class HistoriqueModificationFactory extends Factory
{
    public function definition(): array
    {
        $modifications = [
            'Statut modifié de "brouillon" à "en_cours"',
            'Informations générales mises à jour',
            'Ajout de nouvelles images',
            'Mise à jour des équipements réseau',
            'Validation de l\'enquête',
        ];
        
        return [
            'enquete_id' => Enquete::factory(),
            'date_modification' => $this->faker->dateTimeBetween('-7 days', 'now'),
            'utilisateur_id' => User::factory(),
            'modifications' => json_encode([
                'action' => $this->faker->randomElement($modifications),
                'details' => $this->faker->optional()->sentence(),
                'champs_modifies' => $this->faker->words(3, true),
            ]),
        ];
    }
}