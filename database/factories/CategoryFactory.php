<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->randomElement([
            'Electronics', 'Fashion', 'Home & Kitchen', 'Books', 'Sports',
            'Beauty', 'Toys', 'Grocery', 'Automotive', 'Health',
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => $this->faker->sentence(),
            'status' => true,
            'sort_order' => $this->faker->numberBetween(0, 100),
        ];
    }
}
