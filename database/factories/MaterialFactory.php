<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Material;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Material>
 */
class MaterialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Material::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement(['Wood', 'Metal', 'Glass']),
        ];
    }
}
