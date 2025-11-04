<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Smart Thermostat',
                'slug' => 'smart-thermostat',
                'description' => 'Wi-Fi enabled smart thermostat with voice control and energy saving features',
                'category' => 'Climate Control',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'name' => 'Smart Camera',
                'slug' => 'smart-camera',
                'description' => 'Indoor/outdoor security camera with HD video and motion detection',
                'category' => 'Security',
                'is_active' => true,
                'order' => 2,
            ],
            [
                'name' => 'Smart Sensor',
                'slug' => 'smart-sensor',
                'description' => 'Room sensor for temperature and occupancy detection',
                'category' => 'Sensors',
                'is_active' => true,
                'order' => 3,
            ],
            [
                'name' => 'Voice Assistant',
                'slug' => 'voice-assistant',
                'description' => 'Smart speaker with built-in voice assistant',
                'category' => 'Smart Home',
                'is_active' => true,
                'order' => 4,
            ],
            [
                'name' => 'Smart Lock',
                'slug' => 'smart-lock',
                'description' => 'Keyless entry smart lock with mobile app control',
                'category' => 'Security',
                'is_active' => true,
                'order' => 5,
            ],
            [
                'name' => 'Smart Light Bulb',
                'slug' => 'smart-light-bulb',
                'description' => 'Color-changing LED bulb with app and voice control',
                'category' => 'Lighting',
                'is_active' => true,
                'order' => 6,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }

        $this->command->info('✓ Products seeded successfully!');
    }
}