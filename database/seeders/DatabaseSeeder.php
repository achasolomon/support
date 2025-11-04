<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting database seeding...');
        $this->command->newLine();

        $this->call([
            ProductSeeder::class,
            KnowledgeBaseSeeder::class,
            AgentSeeder::class,
        ]);

        $this->command->newLine();
        $this->command->info('✅ Database seeding completed successfully!');
        $this->command->newLine();
        $this->command->info('📊 Summary:');
        $this->command->info('   - 6 Products created');
        $this->command->info('   - 9 Knowledge base articles created');
        $this->command->info('   - 10 Agents created (3 IT, 3 Consultants, 4 Support)');
        $this->command->newLine();
        $this->command->info('🚀 You can now start the server: php artisan serve');
    }
}