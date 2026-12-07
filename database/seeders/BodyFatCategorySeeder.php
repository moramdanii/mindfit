<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BodyFatCategory;

class BodyFatCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            // Kategori Pria
            [
                'name' => 'Kurang Lemak',
                'gender' => 'M',
                'min_percentage' => 0,
                'max_percentage' => 9.9,
                'exercise_recommendation' => 'Squat, Skipping, Sit Up, Push Up, hingga jogging disarankan 15-20 menit per hari.',
                'nutrition_recommendation' => 'Tingkatkan asupan kalori dengan makanan bernutrisi tinggi seperti alpukat, kacang-kacangan, protein tinggi (daging, ikan, telur), dan karbohidrat kompleks (nasi merah, oatmeal).',
                'description' => 'Persentase lemak tubuh di bawah normal, perlu peningkatan massa otot dan lemak sehat.',
                'order' => 1
            ],
            [
                'name' => 'Normal',
                'gender' => 'M',
                'min_percentage' => 10,
                'max_percentage' => 21,
                'exercise_recommendation' => 'Semua jenis olahraga dapat dilakukan',
                'nutrition_recommendation' => 'Pertahankan pola makan seimbang dengan protein, karbohidrat, lemak sehat, serat, dan vitamin. Konsumsi 5-6 porsi buah dan sayur per hari.',
                'description' => 'Persentase lemak tubuh ideal, pertahankan dengan pola hidup sehat.',
                'order' => 2
            ],
            [
                'name' => 'Berlebih',
                'gender' => 'M',
                'min_percentage' => 21.1,
                'max_percentage' => 25,
                'exercise_recommendation' => 'Lari, Jogging, hingga Bersepeda. Disarankan 30-45 menit per hari',
                'nutrition_recommendation' => 'Kurangi makanan tinggi lemak jenuh dan gula. Perbanyak sayuran, buah, protein tanpa lemak (ayam tanpa kulit, ikan), dan biji-bijian utuh. Batasi konsumsi gorengan dan makanan olahan.',
                'description' => 'Persentase lemak tubuh mulai berlebih, perlu diet seimbang dan olahraga rutin.',
                'order' => 3
            ],
            [
                'name' => 'Obesitas',
                'gender' => 'M',
                'min_percentage' => 25.1,
                'max_percentage' => null,
                'exercise_recommendation' => 'Lakukan program olahraga secara bertahap. Dimulai adaptasi dengan Lari dan latihan pernafasan. Lalu lakukan olahraga sedang seperti bersepeda, berjalan di dalam air, berenang. Diselingi dengan Latihan Otot. Dilakukan secara rutin dan intens. Dengan durasi 60-75 menit per hari',
                'nutrition_recommendation' => 'Konsultasikan dengan ahli gizi untuk program diet khusus. Fokus pada defisit kalori dengan makanan rendah kalori tinggi nutrisi. Hindari makanan olahan, minuman manis, dan fast food. Perbanyak sayur, buah, protein rendah lemak.',
                'description' => 'Persentase lemak tubuh tinggi, risiko kesehatan meningkat. Disarankan konsultasi dengan dokter.',
                'order' => 4
            ],

            // Kategori Wanita
            [
                'name' => 'Kurang Lemak',
                'gender' => 'F',
                'min_percentage' => 0,
                'max_percentage' => 20.9,
                'exercise_recommendation' => 'Yoga, Senam, Pernafasan disarankan 15-20 menit per hari',
                'nutrition_recommendation' => 'Tingkatkan asupan kalori sehat dengan lemak baik (alpukat, salmon, kacang), protein (ayam, tahu, tempe), dan karbohidrat kompleks. Konsumsi suplemen jika perlu setelah konsultasi.',
                'description' => 'Persentase lemak tubuh di bawah normal untuk wanita, perlu peningkatan nutrisi.',
                'order' => 1
            ],
            [
                'name' => 'Normal',
                'gender' => 'F',
                'min_percentage' => 21,
                'max_percentage' => 33,
                'exercise_recommendation' => 'Semua jenis olahraga dapat dilakukan.',
                'nutrition_recommendation' => 'Pertahankan pola makan seimbang dengan fokus pada zat besi, kalsium, dan protein. Konsumsi sayuran hijau, buah-buahan, ikan, dan produk susu rendah lemak.',
                'description' => 'Persentase lemak tubuh ideal untuk wanita, pertahankan dengan gaya hidup sehat.',
                'order' => 2
            ],
            [
                'name' => 'Berlebih',
                'gender' => 'F',
                'min_percentage' => 33.1,
                'max_percentage' => 39,
                'exercise_recommendation' => 'Jogging, Lari, squat, skipping, senam. Disarankan 30-45 menit per hari',
                'nutrition_recommendation' => 'Kurangi porsi makan, hindari makanan tinggi gula dan lemak trans. Perbanyak protein rendah lemak, sayur, buah, dan whole grain. Minum air putih minimal 8 gelas per hari.',
                'description' => 'Persentase lemak tubuh berlebih, perlu diet dan olahraga teratur.',
                'order' => 3
            ],
            [
                'name' => 'Obesitas',
                'gender' => 'F',
                'min_percentage' => 39.1,
                'max_percentage' => null,
                'exercise_recommendation' => 'Lakukan program olahraga secara bertahap. Dimulai adaptasi dengan Lari dan latihan pernafasan. Lalu lakukan olahraga sedang seperti bersepeda, berjalan di dalam air, berenang. Diselingi dengan latihan otot. Dilakukan secara rutin dan intens. Dengan durasi 60-75 menit per hari',
                'nutrition_recommendation' => 'Sangat disarankan konsultasi dengan ahli gizi dan dokter. Buat program diet khusus dengan defisit kalori terkontrol. Hindari diet ekstrem. Fokus pada perubahan gaya hidup jangka panjang dengan makanan whole food.',
                'description' => 'Persentase lemak tubuh sangat tinggi, risiko kesehatan serius. Konsultasi medis diperlukan.',
                'order' => 4
            ],
        ];

        foreach ($categories as $category) {
            BodyFatCategory::create($category);
        }
    }
}
