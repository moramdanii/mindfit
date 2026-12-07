<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = [
            [
                'name' => 'Baden Nugraha',
                'username' => 'baden',
                'email' => 'baden@mindfit.id',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'gender' => 'M',
                'birthdate' => '2000-01-01',
                'free_tokens' => 999,
                'email_verified' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'M Fajar Maulana',
                'username' => 'fajar',
                'email' => 'fajar@mindfit.id',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'gender' => 'M',
                'birthdate' => '2000-02-02',
                'free_tokens' => 999,
                'email_verified' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Moh Ramdani',
                'username' => 'dani',
                'email' => 'dani@mindfit.id',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'gender' => 'M',
                'birthdate' => '2000-03-03',
                'free_tokens' => 999,
                'email_verified' => true,
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Super Admin',
                'username' => 'admin',
                'email' => 'admin@mindfit.id',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'gender' => 'M',
                'birthdate' => '1990-01-01',
                'free_tokens' => 999,
                'email_verified' => true,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($admins as $adminData) {
            // Check if admin already exists
            $exists = User::where('username', $adminData['username'])->exists();

            if (!$exists) {
                User::create($adminData);
                $this->command->info("✅ Created admin: {$adminData['username']}");
            } else {
                $this->command->warn("⚠️  Admin {$adminData['username']} already exists, skipping...");
            }
        }

        $this->command->newLine();
        $this->command->info('📋 Admin Login Info:');
        $this->command->info('   Username: baden, fajar, dani, admin');
        $this->command->info('   Password: admin123');
        $this->command->newLine();

        // Panggil seeder lainnya
        $this->command->info('⭐ Seeding Zodiac Data...');
        $this->call(ZodiacSeeder::class);
        $this->command->newLine();

        $this->command->info('🏋️  Seeding Body Fat Categories...');
        $this->call(BodyFatCategorySeeder::class);
        $this->command->newLine();

        $this->command->info('💬 Seeding Testimonials...');
        $this->call(TestimonialSeeder::class);
        $this->command->newLine();

        $this->command->info('📅 Seeding Period Health Tips...');
        $this->call(PeriodHealthTipSeeder::class);
        $this->command->newLine();

        $this->command->info('🧠 Seeding MBTI Types...');
        $this->call(MbtiTypeSeeder::class);
        $this->command->newLine();

        $this->command->info('❓ Seeding MBTI Questions...');
        $this->call(MbtiQuestionSeeder::class);
        $this->command->newLine();

        $this->command->info('✅ Semua data berhasil di-seed!');
    }
}
