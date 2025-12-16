<?php

namespace Database\Factories;

use App\Models\Enquete;
use Illuminate\Database\Eloquent\Factories\Factory;

class ImageFactory extends Factory
{
    public function definition(): array
    {
        $categories = ['Exterieur', 'Interieur', 'Equipement', 'Cablage', 'Baie'];
        
        return [
            'enquete_id' => Enquete::factory(),
            'nom_fichier' => $this->faker->word() . '.jpg',
            'type_fichier' => 'image/jpeg',
            'taille' => $this->faker->numberBetween(100000, 5000000),
            'date_upload' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'categorie' => $this->faker->randomElement($categories),
        ];
    }
}