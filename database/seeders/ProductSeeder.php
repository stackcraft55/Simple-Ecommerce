<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Wireless Headphones',
                'description' => 'Premium noise-cancelling wireless headphones with 30-hour battery life.',
                'price' => 199.99,
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500',
                'stock' => 50,
            ],
            [
                'name' => 'Smart Watch',
                'description' => 'Feature-rich smartwatch with fitness tracking and heart rate monitor.',
                'price' => 299.99,
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500',
                'stock' => 30,
            ],
            [
                'name' => 'Laptop Stand',
                'description' => 'Ergonomic aluminum laptop stand for better posture and cooling.',
                'price' => 49.99,
                'image' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=500',
                'stock' => 100,
            ],
            [
                'name' => 'Mechanical Keyboard',
                'description' => 'RGB backlit mechanical keyboard with blue switches.',
                'price' => 129.99,
                'image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=500',
                'stock' => 75,
            ],
            [
                'name' => 'Wireless Mouse',
                'description' => 'Ergonomic wireless mouse with precision tracking.',
                'price' => 39.99,
                'image' => 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=500',
                'stock' => 120,
            ],
            [
                'name' => 'USB-C Hub',
                'description' => '7-in-1 USB-C hub with HDMI, USB 3.0, and SD card reader.',
                'price' => 59.99,
                'image' => 'https://images.unsplash.com/photo-1625948515291-69613efd103f?w=500',
                'stock' => 60,
            ],
            [
                'name' => 'Portable SSD',
                'description' => '1TB portable SSD with ultra-fast transfer speeds.',
                'price' => 149.99,
                'image' => 'https://images.unsplash.com/photo-1597872200969-2b65d56bd16b?w=500',
                'stock' => 40,
            ],
            [
                'name' => 'Webcam HD',
                'description' => '1080p HD webcam with auto-focus and built-in microphone.',
                'price' => 79.99,
                'image' => 'https://images.unsplash.com/photo-1587826080692-f439cd0b70da?w=500',
                'stock' => 55,
            ],
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}
