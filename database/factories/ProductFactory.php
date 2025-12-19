<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;
use App\Models\Manufacturer;
use App\Models\Material;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => fake()->text(5),
            'manufacturer_id' => fake()->randomElement(Manufacturer::pluck('id')->all()),
            'material_id' => fake()->randomElement(Material::pluck('id')->all()),
            'colour' => fake()->safeHexColor(),
            'size' => fake()->randomElement(['XS','S','M','L','XL','2XL','3XL']),
            'price' => random_int(10, 1000),
        ];
    }
}
