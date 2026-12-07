<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting MindFit Database Seeding...');
        $this->command->newLine();

        // 1. Seed Admin Users
        $this->command->info('👤 Seeding Admin Users...');
        $this->call(AdminSeeder::class);
        $this->command->newLine();

        // 2. Seed Zodiac Data
        $this->command->info('⭐ Seeding Zodiac Signs...');
        $this->call(ZodiacSeeder::class);
        $this->command->newLine();

        // 3. Seed Body Fat Categories
        $this->command->info('📊 Seeding Body Fat Categories...');
        $this->call(BodyFatCategorySeeder::class);
        $this->command->newLine();

        // 4. Seed Period Health Tips
        $this->command->info('💡 Seeding Period Health Tips...');
        $this->call(PeriodHealthTipSeeder::class);
        $this->command->newLine();

        // 5. Seed Testimonials
        $this->command->info('💬 Seeding Testimonials...');
        $this->call(TestimonialSeeder::class);
        $this->command->newLine();

        $this->command->info('✅ Database seeding completed successfully!');
        $this->command->newLine();
        $this->command->info('📋 Summary:');
        $this->command->info('   - Admin users: Created');
        $this->command->info('   - Zodiac signs: 12');
        $this->command->info('   - Body Fat Categories: Created');
        $this->command->info('   - Period Health Tips: Created');
        $this->command->info('   - Testimonials: Created');
        $this->command->info('   - Default password for admins: admin123');
    }
}
