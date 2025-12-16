<?php

namespace Database\Factories;

use App\Models\Inventaire;
use Illuminate\Database\Eloquent\Factories\Factory;

class EquipementsReseauActifsFactory extends Factory
{
    public function definition(): array
    {
        $types = ['Routeur', 'Switch', 'Firewall', 'AP WiFi', 'Contrôleur'];
        $marques = ['Cisco', 'Ubiquiti', 'Aruba', 'Fortinet', 'MikroTik'];
        
        return [
            'inventaire_id' => Inventaire::factory(),
            'nom' => $this->faker->word() . '-' . $this->faker->randomElement(['01', '02', '03']),
            'localisation' => $this->faker->randomElement(['Baie principale', 'Salle serveur', 'Bureau IT']),
            'type' => $this->faker->randomElement($types),
            'marque' => $this->faker->randomElement($marques),
            'modele' => $this->faker->bothify('??-###'),
            'obsolescence' => $this->faker->randomElement(['Récent', 'Moyen', 'Ancien', 'Obsolète']),
            'PoE' => $this->faker->boolean(50),
        ];
    }
}