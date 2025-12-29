<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Enquete;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InfrastructureReseau>
 */
class InfrastructureReseauFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'enquete_id' => Enquete::factory(),
        ];
    }
}
