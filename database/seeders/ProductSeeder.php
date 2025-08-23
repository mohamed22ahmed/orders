<?php

namespace Database\Seeders;

use App\Models\Product;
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
                'name' => 'Wireless Bluetooth Headphones',
                'description' => 'High-quality wireless headphones with noise cancellation, perfect for music lovers and professionals. Features include 30-hour battery life, premium sound quality, and comfortable over-ear design.',
                'image' => 'images/default.jpg',
                'price' => 199.99,
                'stock' => 50
            ],
            [
                'name' => 'Smart Fitness Watch',
                'description' => 'Advanced fitness tracking watch with heart rate monitor, GPS, and water resistance. Tracks steps, calories, sleep patterns, and provides smartphone notifications.',
                'image' => 'images/default.jpg',
                'price' => 299.99,
                'stock' => 25
            ],
            [
                'name' => 'Portable Power Bank',
                'description' => '20000mAh high-capacity power bank with fast charging technology. Compatible with all smartphones and tablets. Features multiple USB ports and LED indicator.',
                'image' => 'images/default.jpg',
                'price' => 49.99,
                'stock' => 100
            ],
            [
                'name' => 'Wireless Charging Pad',
                'description' => 'Fast wireless charging pad compatible with Qi-enabled devices. Sleek design with LED charging indicator and non-slip surface.',
                'image' => 'images/default.jpg',
                'price' => 29.99,
                'stock' => 75
            ],
            [
                'name' => 'Bluetooth Speaker',
                'description' => 'Portable waterproof Bluetooth speaker with 360-degree sound. Features include 12-hour battery life, built-in microphone for calls, and rugged design for outdoor use.',
                'image' => 'images/default.jpg',
                'price' => 79.99,
                'stock' => 40
            ],
            [
                'name' => 'USB-C Cable Set',
                'description' => 'Premium USB-C cable set with fast charging and data transfer capabilities. Includes multiple lengths and durable braided design.',
                'image' => 'images/default.jpg',
                'price' => 19.99,
                'stock' => 200
            ],
            [
                'name' => 'Phone Stand',
                'description' => 'Adjustable phone stand with aluminum construction. Perfect for video calls, watching content, or hands-free use. Folds flat for easy storage.',
                'image' => 'images/default.jpg',
                'price' => 24.99,
                'stock' => 60
            ],
            [
                'name' => 'Screen Protector',
                'description' => 'Tempered glass screen protector with 9H hardness rating. Provides excellent protection against scratches and impacts while maintaining touch sensitivity.',
                'image' => 'images/default.jpg',
                'price' => 14.99,
                'stock' => 150
            ],
            [
                'name' => 'Car Phone Mount',
                'description' => 'Universal car phone mount with suction cup and adjustable arm. Compatible with all smartphone sizes and features one-touch release.',
                'image' => 'images/default.jpg',
                'price' => 34.99,
                'stock' => 45
            ],
            [
                'name' => 'Laptop Cooling Pad',
                'description' => 'USB-powered laptop cooling pad with dual fans and adjustable height. Helps prevent overheating and improves laptop performance during extended use.',
                'image' => 'images/default.jpg',
                'price' => 39.99,
                'stock' => 30
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
