<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil admin pertama sebagai pembuat testimonial
        $admin = User::where('role', 'admin')->first();

        if (!$admin) {
            $this->command->warn('⚠️  Tidak ada admin, skip testimonial seeder');
            return;
        }

        $testimonial = [
            'user_id' => $admin->id,
            'name' => 'Baden Nugraha',
            'email' => 'baden@mindfit.id',
            'title' => 'Aplikasi yang Sangat Membantu!',
            'message' => 'MindFit sangat membantu saya dalam memahami zodiac dan mengatur pola hidup sehat. Fitur body fat test sangat akurat dan mudah digunakan. Highly recommended!',
            'rating' => 5,
            'image' => null, // Menggunakan profile image user
            'is_approved' => true,
            'approved_at' => now(),
            'approved_by' => $admin->id,
        ];

        // Cek apakah sudah ada testimonial
        $exists = Testimonial::where('email', $testimonial['email'])->exists();

        if (!$exists) {
            Testimonial::create($testimonial);
            $this->command->info("✅ Created testimonial from: {$testimonial['name']}");
        } else {
            $this->command->warn("⚠️  Testimonial dari {$testimonial['name']} sudah ada, skipping...");
        }
    }
}
