<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Manufacturer;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Manufacturer>
 */
class ManufacturerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Manufacturer::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement(['Alpha', 'Beta', 'Gamma', 'Delta', 'Epsilon']),
        ];
    }
}
