<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Banner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
            'phone' => '9876543210',
        ]);

        // Test User
        User::create([
            'name' => 'Test User',
            'email' => 'user@subhaapp.com',
            'password' => Hash::make('password'),
            'phone' => '9876543211',
        ]);

        // Categories
        $categories = [
            ['name' => 'Electronics', 'sort_order' => 1, 'image' => 'https://picsum.photos/seed/electronics/640/640'],
            ['name' => 'Fashion', 'sort_order' => 2, 'image' => 'https://picsum.photos/seed/fashion/640/640'],
            ['name' => 'Home & Kitchen', 'sort_order' => 3, 'image' => 'https://picsum.photos/seed/kitchen/640/640'],
            ['name' => 'Books', 'sort_order' => 4, 'image' => 'https://picsum.photos/seed/books/640/640'],
            ['name' => 'Sports', 'sort_order' => 5, 'image' => 'https://picsum.photos/seed/sports/640/640'],
            ['name' => 'Beauty', 'sort_order' => 6, 'image' => 'https://picsum.photos/seed/beauty/640/640'],
            ['name' => 'Toys', 'sort_order' => 7, 'image' => 'https://picsum.photos/seed/toys/640/640'],
            ['name' => 'Grocery', 'sort_order' => 8, 'image' => 'https://picsum.photos/seed/grocery/640/640'],
        ];

        $categoryIds = [];
        foreach ($categories as $cat) {
            $categoryIds[] = Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'description' => 'Best ' . strtolower($cat['name']) . ' products at great prices.',
                'image' => $cat['image'],
                'status' => true,
                'sort_order' => $cat['sort_order'],
            ])->id;
        }

        // Products for each category
        $productData = [
            // Electronics
            [
                'name' => 'Samsung Galaxy S24 Ultra',
                'category_id' => $categoryIds[0],
                'brand' => 'Samsung',
                'price' => 129999.00,
                'compare_price' => 149999.00,
                'stock' => 25,
                'image' => 'https://picsum.photos/seed/samsung-s24/640/640',
                'is_featured' => true,
                'is_trending' => true,
            ],
            [
                'name' => 'Apple iPhone 15 Pro Max',
                'category_id' => $categoryIds[0],
                'brand' => 'Apple',
                'price' => 159900.00,
                'compare_price' => 179900.00,
                'stock' => 15,
                'image' => 'https://picsum.photos/seed/iphone15/640/640',
                'is_featured' => true,
                'is_trending' => true,
            ],
            [
                'name' => 'Sony WH-1000XM5 Headphones',
                'category_id' => $categoryIds[0],
                'brand' => 'Sony',
                'price' => 26990.00,
                'compare_price' => 34990.00,
                'stock' => 40,
                'image' => 'https://picsum.photos/seed/headphones/640/640',
                'is_featured' => true,
            ],
            [
                'name' => 'Apple MacBook Air M3',
                'category_id' => $categoryIds[0],
                'brand' => 'Apple',
                'price' => 114900.00,
                'compare_price' => 129900.00,
                'stock' => 10,
                'image' => 'https://picsum.photos/seed/macbook/640/640',
                'is_featured' => true,
                'is_trending' => true,
            ],
            [
                'name' => 'Samsung 55" 4K Smart TV',
                'category_id' => $categoryIds[0],
                'brand' => 'Samsung',
                'price' => 42999.00,
                'compare_price' => 59999.00,
                'stock' => 20,
                'image' => 'https://picsum.photos/seed/smarttv/640/640',
                'is_trending' => true,
            ],
            [
                'name' => 'Boat Airdopes 141 TWS',
                'category_id' => $categoryIds[0],
                'brand' => 'Boat',
                'price' => 1299.00,
                'compare_price' => 2990.00,
                'stock' => 100,
                'image' => 'https://picsum.photos/seed/earbuds/640/640',
                'is_featured' => true,
            ],
            [
                'name' => 'OnePlus Nord CE 3',
                'category_id' => $categoryIds[0],
                'brand' => 'OnePlus',
                'price' => 24999.00,
                'compare_price' => 28999.00,
                'stock' => 35,
                'image' => 'https://picsum.photos/seed/oneplus/640/640',
                'is_trending' => true,
            ],
            [
                'name' => 'HP Pavilion Laptop 15',
                'category_id' => $categoryIds[0],
                'brand' => 'HP',
                'price' => 62990.00,
                'compare_price' => 74990.00,
                'stock' => 18,
                'image' => 'https://picsum.photos/seed/hplaptop/640/640',
                'is_featured' => true,
            ],

            // Fashion
            [
                'name' => 'Nike Air Max 270 Running Shoes',
                'category_id' => $categoryIds[1],
                'brand' => 'Nike',
                'price' => 12995.00,
                'compare_price' => 15995.00,
                'stock' => 50,
                'image' => 'https://picsum.photos/seed/nikeshoes/640/640',
                'is_featured' => true,
                'is_trending' => true,
            ],
            [
                'name' => "Levi's 511 Slim Fit Jeans",
                'category_id' => $categoryIds[1],
                'brand' => "Levi's",
                'price' => 2799.00,
                'compare_price' => 4999.00,
                'stock' => 75,
                'image' => 'https://picsum.photos/seed/jeans/640/640',
                'is_featured' => true,
            ],
            [
                'name' => 'Adidas Ultraboost 23',
                'category_id' => $categoryIds[1],
                'brand' => 'Adidas',
                'price' => 16999.00,
                'compare_price' => 19999.00,
                'stock' => 30,
                'image' => 'https://picsum.photos/seed/adidas/640/640',
                'is_trending' => true,
            ],
            [
                'name' => 'Puma Essentials T-Shirt',
                'category_id' => $categoryIds[1],
                'brand' => 'Puma',
                'price' => 899.00,
                'compare_price' => 1499.00,
                'stock' => 120,
                'image' => 'https://picsum.photos/seed/tshirt/640/640',
                'is_featured' => true,
            ],
            [
                'name' => 'Ray-Ban Aviator Sunglasses',
                'category_id' => $categoryIds[1],
                'brand' => 'Ray-Ban',
                'price' => 8990.00,
                'compare_price' => 12990.00,
                'stock' => 25,
                'image' => 'https://picsum.photos/seed/sunglasses/640/640',
                'is_trending' => true,
            ],

            // Home & Kitchen
            [
                'name' => 'Philips Air Fryer HD9252',
                'category_id' => $categoryIds[2],
                'brand' => 'Philips',
                'price' => 8999.00,
                'compare_price' => 12995.00,
                'stock' => 30,
                'image' => 'https://picsum.photos/seed/airfryer/640/640',
                'is_featured' => true,
                'is_trending' => true,
            ],
            [
                'name' => 'Prestige Popular Pressure Cooker 5L',
                'category_id' => $categoryIds[2],
                'brand' => 'Prestige',
                'price' => 1749.00,
                'compare_price' => 2599.00,
                'stock' => 60,
                'image' => 'https://picsum.photos/seed/cooker/640/640',
                'is_featured' => true,
            ],
            [
                'name' => 'Milton Thermosteel Flask 1L',
                'category_id' => $categoryIds[2],
                'brand' => 'Milton',
                'price' => 649.00,
                'compare_price' => 999.00,
                'stock' => 80,
                'image' => 'https://picsum.photos/seed/flask/640/640',
                'is_trending' => true,
            ],
            [
                'name' => 'Bajaj Mixer Grinder 750W',
                'category_id' => $categoryIds[2],
                'brand' => 'Bajaj',
                'price' => 3299.00,
                'compare_price' => 4999.00,
                'stock' => 45,
                'image' => 'https://picsum.photos/seed/mixer/640/640',
                'is_featured' => true,
            ],

            // Books
            [
                'name' => 'Atomic Habits by James Clear',
                'category_id' => $categoryIds[3],
                'brand' => 'Penguin',
                'price' => 399.00,
                'compare_price' => 699.00,
                'stock' => 200,
                'image' => 'https://picsum.photos/seed/atomichabits/640/640',
                'is_featured' => true,
                'is_trending' => true,
            ],
            [
                'name' => 'Rich Dad Poor Dad',
                'category_id' => $categoryIds[3],
                'brand' => 'Plata Publishing',
                'price' => 299.00,
                'compare_price' => 499.00,
                'stock' => 150,
                'image' => 'https://picsum.photos/seed/richdad/640/640',
                'is_featured' => true,
            ],
            [
                'name' => 'The Psychology of Money',
                'category_id' => $categoryIds[3],
                'brand' => 'Jaico',
                'price' => 275.00,
                'compare_price' => 399.00,
                'stock' => 180,
                'image' => 'https://picsum.photos/seed/psychology/640/640',
                'is_trending' => true,
            ],

            // Sports
            [
                'name' => 'Yonex Nanoray Light 18i Badminton Racket',
                'category_id' => $categoryIds[4],
                'brand' => 'Yonex',
                'price' => 1649.00,
                'compare_price' => 2490.00,
                'stock' => 40,
                'image' => 'https://picsum.photos/seed/badminton/640/640',
                'is_featured' => true,
            ],
            [
                'name' => 'Nivia Storm Football Size 5',
                'category_id' => $categoryIds[4],
                'brand' => 'Nivia',
                'price' => 599.00,
                'compare_price' => 899.00,
                'stock' => 70,
                'image' => 'https://picsum.photos/seed/football/640/640',
                'is_trending' => true,
            ],
            [
                'name' => 'Cosco Cricket Bat English Willow',
                'category_id' => $categoryIds[4],
                'brand' => 'Cosco',
                'price' => 2499.00,
                'compare_price' => 3999.00,
                'stock' => 25,
                'image' => 'https://picsum.photos/seed/cricket/640/640',
                'is_featured' => true,
                'is_trending' => true,
            ],

            // Beauty
            [
                'name' => 'Maybelline Fit Me Foundation',
                'category_id' => $categoryIds[5],
                'brand' => 'Maybelline',
                'price' => 499.00,
                'compare_price' => 799.00,
                'stock' => 90,
                'image' => 'https://picsum.photos/seed/foundation/640/640',
                'is_featured' => true,
            ],
            [
                'name' => "L'Oreal Paris Shampoo 1L",
                'category_id' => $categoryIds[5],
                'brand' => "L'Oreal",
                'price' => 699.00,
                'compare_price' => 999.00,
                'stock' => 65,
                'image' => 'https://picsum.photos/seed/shampoo/640/640',
                'is_trending' => true,
            ],

            // Toys
            [
                'name' => 'LEGO Classic Bricks Set',
                'category_id' => $categoryIds[6],
                'brand' => 'LEGO',
                'price' => 2999.00,
                'compare_price' => 4499.00,
                'stock' => 30,
                'image' => 'https://picsum.photos/seed/lego/640/640',
                'is_featured' => true,
                'is_trending' => true,
            ],
            [
                'name' => 'Hot Wheels 5-Car Pack',
                'category_id' => $categoryIds[6],
                'brand' => 'Hot Wheels',
                'price' => 599.00,
                'compare_price' => 899.00,
                'stock' => 55,
                'image' => 'https://picsum.photos/seed/hotwheels/640/640',
                'is_featured' => true,
            ],

            // Grocery
            [
                'name' => 'Tata Salt 1kg Pack of 5',
                'category_id' => $categoryIds[7],
                'brand' => 'Tata',
                'price' => 115.00,
                'compare_price' => 150.00,
                'stock' => 300,
                'image' => 'https://picsum.photos/seed/salt/640/640',
                'is_featured' => true,
            ],
            [
                'name' => 'Fortune Sunflower Oil 5L',
                'category_id' => $categoryIds[7],
                'brand' => 'Fortune',
                'price' => 749.00,
                'compare_price' => 899.00,
                'stock' => 100,
                'image' => 'https://picsum.photos/seed/oil/640/640',
                'is_trending' => true,
            ],
        ];

        foreach ($productData as $data) {
            $data['slug'] = Str::slug($data['name']) . '-' . Str::random(5);
            $data['short_description'] = 'High quality ' . strtolower($data['name']) . ' at best price.';
            $data['description'] = 'Experience the best quality with ' . $data['name'] . '. This premium product from ' . $data['brand'] . ' offers exceptional value and performance. Perfect for everyday use with guaranteed satisfaction.';
            $data['sku'] = 'SKU-' . strtoupper(Str::random(8));
            $data['status'] = true;
            $data['views'] = rand(10, 500);
            Product::create($data);
        }

        // Banners
        Banner::create([
            'title' => 'FLAT 50% OFF - Mega Sale',
            'description' => 'Biggest discounts on Electronics, Fashion & Home. Limited time offer!',
            'image' => 'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=1920',
            'link' => '/shop',
            'status' => true,
            'sort_order' => 1,
        ]);

        Banner::create([
            'title' => 'New Arrivals in Fashion',
            'description' => 'Discover the latest trends in fashion. Premium brands at best prices.',
            'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1920',
            'link' => '/shop?category=fashion',
            'status' => true,
            'sort_order' => 2,
        ]);

        Banner::create([
            'title' => 'Electronics Mega Deals',
            'description' => 'Smartphones, Laptops, Headphones - All at unbeatable prices!',
            'image' => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?w=1920',
            'link' => '/shop?category=electronics',
            'status' => true,
            'sort_order' => 3,
        ]);
    }
}
