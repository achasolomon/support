<?php

namespace Database\Seeders;

use App\Models\KnowledgeBase;
use App\Models\Product;
use Illuminate\Database\Seeder;

class KnowledgeBaseSeeder extends Seeder
{
    public function run(): void
    {
        $thermostat = Product::where('slug', 'smart-thermostat')->first();
        $camera = Product::where('slug', 'smart-camera')->first();
        $sensor = Product::where('slug', 'smart-sensor')->first();
        $lock = Product::where('slug', 'smart-lock')->first();

        $articles = [
            [
                'product_id' => $thermostat?->id,
                'title' => 'How to Install Your Smart Thermostat',
                'slug' => 'how-to-install-smart-thermostat',
                'content' => "Follow these steps to install your smart thermostat:\n\n1. Turn off power at the circuit breaker\n2. Remove your old thermostat\n3. Label the wires according to their terminals\n4. Install the new backplate\n5. Connect the wires to the corresponding terminals\n6. Attach the thermostat display\n7. Turn on power and follow setup instructions\n\nIf you encounter any issues, please contact our support team.",
                'excerpt' => 'Step-by-step guide to installing your smart thermostat safely',
                'category' => 'Installation',
                'tags' => json_encode(['installation', 'setup', 'thermostat', 'wiring']),
                'views' => 1250,
                'helpful_count' => 98,
                'is_published' => true,
            ],
            [
                'product_id' => $thermostat?->id,
                'title' => 'Connecting Your Thermostat to Wi-Fi',
                'slug' => 'connecting-thermostat-wifi',
                'content' => "To connect your smart thermostat to Wi-Fi:\n\n1. Open the menu on your thermostat\n2. Go to Settings > Wi-Fi\n3. Select your network from the list\n4. Enter your Wi-Fi password\n5. Wait for connection confirmation\n6. Download the mobile app to complete setup\n\nTroubleshooting:\n- Ensure your router is on 2.4GHz network\n- Check signal strength at thermostat location\n- Restart your router if connection fails",
                'excerpt' => 'Learn how to connect your smart thermostat to your home Wi-Fi network',
                'category' => 'Setup',
                'tags' => json_encode(['wifi', 'connectivity', 'network', 'setup']),
                'views' => 2100,
                'helpful_count' => 156,
                'is_published' => true,
            ],
            [
                'product_id' => $thermostat?->id,
                'title' => 'Creating Temperature Schedules',
                'slug' => 'creating-temperature-schedules',
                'content' => "Set up custom temperature schedules to save energy:\n\n1. Open the mobile app\n2. Go to Schedule section\n3. Select the day you want to program\n4. Add temperature setpoints for different times\n5. Copy schedule to other days if needed\n6. Enable Smart Schedule for automatic optimization\n\nTips:\n- Set temperature lower when away or sleeping\n- Use Home/Away feature for automatic adjustments\n- Review energy reports to optimize settings",
                'excerpt' => 'Create custom temperature schedules to maximize comfort and energy savings',
                'category' => 'Usage',
                'tags' => json_encode(['schedule', 'energy-saving', 'automation']),
                'views' => 1850,
                'helpful_count' => 142,
                'is_published' => true,
            ],
            [
                'product_id' => $camera?->id,
                'title' => 'Setting Up Your Smart Camera',
                'slug' => 'setting-up-smart-camera',
                'content' => "Get your smart camera up and running:\n\n1. Download the mobile app\n2. Create an account or sign in\n3. Plug in your camera\n4. Wait for the LED to flash blue\n5. Add camera in the app\n6. Scan the QR code on the camera\n7. Connect to Wi-Fi\n8. Choose camera location and name\n9. Adjust camera angle\n10. Test motion detection and notifications\n\nFor outdoor cameras:\n- Use weatherproof mounting kit\n- Ensure camera is within Wi-Fi range\n- Position to avoid direct sunlight",
                'excerpt' => 'Quick setup guide for your indoor or outdoor smart camera',
                'category' => 'Installation',
                'tags' => json_encode(['camera', 'setup', 'security', 'installation']),
                'views' => 1680,
                'helpful_count' => 124,
                'is_published' => true,
            ],
            [
                'product_id' => $camera?->id,
                'title' => 'Understanding Motion Detection Settings',
                'slug' => 'motion-detection-settings',
                'content' => "Optimize your camera's motion detection:\n\n1. Open camera settings in app\n2. Go to Motion Detection\n3. Adjust sensitivity level (Low/Medium/High)\n4. Set detection zones to ignore certain areas\n5. Configure notification preferences\n6. Set recording duration\n7. Enable person detection if available\n\nReducing false alerts:\n- Lower sensitivity in high-traffic areas\n- Create activity zones to exclude trees/bushes\n- Adjust camera angle to reduce sky/ground coverage\n- Enable intelligent alerts for people/vehicles only",
                'excerpt' => 'Configure motion detection to get the alerts you need without false positives',
                'category' => 'Configuration',
                'tags' => json_encode(['motion-detection', 'alerts', 'notifications', 'settings']),
                'views' => 1420,
                'helpful_count' => 98,
                'is_published' => true,
            ],
            [
                'product_id' => $sensor?->id,
                'title' => 'Installing Room Sensors',
                'slug' => 'installing-room-sensors',
                'content' => "Install your room sensors for optimal performance:\n\n1. Insert batteries (usually 2x AA)\n2. Open your smart home app\n3. Go to Devices > Add Device\n4. Select Room Sensor\n5. Follow pairing instructions\n6. Mount sensor on wall or place on surface\n7. Position 5-6 feet from floor\n8. Keep away from direct sunlight and heat sources\n\nBest practices:\n- Place in frequently occupied rooms\n- Avoid locations near vents or windows\n- Mount opposite side from thermostat for balance",
                'excerpt' => 'How to install and position your room sensors correctly',
                'category' => 'Installation',
                'tags' => json_encode(['sensor', 'installation', 'placement']),
                'views' => 890,
                'helpful_count' => 67,
                'is_published' => true,
            ],
            [
                'product_id' => $lock?->id,
                'title' => 'Smart Lock Installation Guide',
                'slug' => 'smart-lock-installation-guide',
                'content' => "Install your smart lock step by step:\n\n1. Remove your existing lock\n2. Check door thickness and compatibility\n3. Install the exterior assembly\n4. Route cables through door\n5. Install interior assembly\n6. Insert batteries\n7. Download the app and create account\n8. Pair lock with your phone\n9. Test lock and unlock functions\n10. Set up access codes\n\nImportant:\n- Ensure door is properly aligned\n- Test mechanical key as backup\n- Enable auto-lock feature for security",
                'excerpt' => 'Complete installation guide for your smart lock',
                'category' => 'Installation',
                'tags' => json_encode(['smart-lock', 'installation', 'security']),
                'views' => 1320,
                'helpful_count' => 103,
                'is_published' => true,
            ],
            [
                'product_id' => null,
                'title' => 'Mobile App Features Overview',
                'slug' => 'mobile-app-features',
                'content' => "Explore what you can do with our mobile app:\n\n- Control all your smart devices from one place\n- Create automation routines\n- Set up geofencing for automatic actions\n- View energy usage reports\n- Receive instant notifications\n- Share access with family members\n- Schedule device actions\n- Integrate with voice assistants\n- Access device history and analytics\n\nThe app is available for iOS and Android devices.",
                'excerpt' => 'Discover all the features available in our mobile application',
                'category' => 'General',
                'tags' => json_encode(['app', 'mobile', 'features', 'guide']),
                'views' => 980,
                'helpful_count' => 76,
                'is_published' => true,
            ],
            [
                'product_id' => null,
                'title' => 'Troubleshooting Wi-Fi Connection Issues',
                'slug' => 'troubleshooting-wifi-connection',
                'content' => "Fix common Wi-Fi connectivity problems:\n\n1. Check your internet connection\n2. Ensure device is within Wi-Fi range\n3. Verify you're using 2.4GHz network (not 5GHz)\n4. Restart your router\n5. Power cycle your smart device\n6. Check for firmware updates\n7. Remove and re-add device in app\n8. Check router security settings (WPA2 recommended)\n\nStill having issues?\n- Move router closer to device\n- Check for network interference\n- Contact your ISP if needed\n- Reach out to our support team",
                'excerpt' => 'Solve Wi-Fi connectivity issues with your smart devices',
                'category' => 'Troubleshooting',
                'tags' => json_encode(['wifi', 'connectivity', 'troubleshooting', 'network']),
                'views' => 2340,
                'helpful_count' => 187,
                'is_published' => true,
            ],
        ];

        foreach ($articles as $article) {
            KnowledgeBase::updateOrCreate(
                ['slug' => $article['slug']],
                $article
            );
        }

        $this->command->info('✓ Knowledge base articles seeded successfully!');
    }
}