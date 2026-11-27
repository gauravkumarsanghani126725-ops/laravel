<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Product>
     */
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Electronics', 'Accessories', 'Furniture', 'Tools', 'Office Supplies', 'Storage'];

        return [
            'name' => fake()->words(2, true),
            'sku' => strtoupper(fake()->unique()->bothify('??-####')),
            'category' => fake()->randomElement($categories),
            'quantity' => fake()->numberBetween(0, 100),
            'location' => 'Aisle '.fake()->numberBetween(1, 10).', Rack '.fake()->randomElement(['A', 'B', 'C', 'D']),
            'reorder_level' => fake()->numberBetween(5, 20),
            'unit_price' => fake()->randomFloat(2, 10, 500),
            'description' => fake()->sentence(),
        ];
    }
}
