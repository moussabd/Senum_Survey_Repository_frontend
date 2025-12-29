<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Enquete;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inventaire>
 */
class InventaireFactory extends Factory
{
    
    public function definition(): array
    {
        return [
            //
            'enquete_id' => Enquete::factory(),
        ];
    }
}
