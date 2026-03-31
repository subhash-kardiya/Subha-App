<?php

namespace Database\Factories;

use App\Models\Banner;
use Illuminate\Database\Eloquent\Factories\Factory;

class BannerFactory extends Factory
{
    protected $model = Banner::class;

    public function definition(): array
    {
        $banners = [
            'https://cdn.pixabay.com/photo/2017/03/13/17/26/ecommerce-2140603_640.jpg',
            'https://cdn.pixabay.com/photo/2014/08/26/21/38/boots-427848_640.jpg',
            'https://cdn.pixabay.com/photo/2016/11/22/19/17/hands-1850120_640.jpg',
        ];

        return [
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->sentence(),
            'image' => $banners[array_rand($banners)],
            'link' => '/shop',
            'status' => true,
            'sort_order' => $this->faker->numberBetween(0, 10),
        ];
    }
}
