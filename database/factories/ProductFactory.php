<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->words(3, true);
        $price = $this->faker->randomFloat(2, 199, 9999);
        $comparePrice = $price + $this->faker->randomFloat(2, 100, 2000);

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name) . '-' . Str::random(5),
            'short_description' => $this->faker->sentence(),
            'description' => $this->faker->paragraphs(3, true),
            'category_id' => Category::factory(),
            'brand' => $this->faker->randomElement([
                'Samsung', 'Apple', 'Nike', 'Adidas', 'Sony', 'LG',
                'Boat', 'Puma', 'Levi\'s', 'OnePlus', 'Mi', 'HP',
            ]),
            'price' => $price,
            'compare_price' => $comparePrice,
            'sku' => 'SKU-' . strtoupper(Str::random(8)),
            'stock' => $this->faker->numberBetween(0, 100),
            'is_featured' => $this->faker->boolean(30),
            'is_trending' => $this->faker->boolean(30),
            'status' => true,
            'views' => $this->faker->numberBetween(0, 500),
        ];
    }
}
