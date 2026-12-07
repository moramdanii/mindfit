<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PeriodHealthTip;

class PeriodHealthTipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tips = [
            // Tips Umum
            [
                'title' => 'Catat Siklus Secara Teratur',
                'category' => 'umum',
                'description' => 'Mencatat siklus menstruasi membantu Anda memahami pola tubuh dan mendeteksi ketidakteraturan lebih awal.',
                'is_active' => true,
                'order' => 1
            ],
            [
                'title' => 'Minum Air Putih Cukup',
                'category' => 'umum',
                'description' => 'Konsumsi minimal 8 gelas air putih sehari untuk menjaga keseimbangan cairan tubuh dan mengurangi kembung.',
                'is_active' => true,
                'order' => 2
            ],

            // Tips Sebelum Periode
            [
                'title' => 'Hindari Kafein dan Garam Berlebih',
                'category' => 'sebelum_periode',
                'description' => 'Kurangi konsumsi kafein dan garam 3-5 hari sebelum periode untuk mencegah kembung dan mengurangi ketegangan.',
                'is_active' => true,
                'order' => 1
            ],
            [
                'title' => 'Konsumsi Makanan Kaya Magnesium',
                'category' => 'sebelum_periode',
                'description' => 'Makan kacang-kacangan, pisang, dan sayuran hijau untuk mengurangi kram dan mood swings.',
                'is_active' => true,
                'order' => 2
            ],

            // Tips Saat Periode
            [
                'title' => 'Kompres Hangat untuk Kram',
                'category' => 'saat_periode',
                'description' => 'Gunakan botol air panas atau kompres hangat di perut bagian bawah untuk meredakan kram menstruasi.',
                'is_active' => true,
                'order' => 1
            ],
            [
                'title' => 'Hindari Makanan Pedas',
                'category' => 'saat_periode',
                'description' => 'Makanan pedas dapat memperparah kram dan menyebabkan ketidaknyamanan pencernaan selama menstruasi.',
                'is_active' => true,
                'order' => 2
            ],
            [
                'title' => 'Istirahat yang Cukup',
                'category' => 'saat_periode',
                'description' => 'Tidur 7-8 jam sehari dan hindari begadang untuk membantu tubuh memulihkan energi selama periode.',
                'is_active' => true,
                'order' => 3
            ],
            [
                'title' => 'Ganti Pembalut Secara Teratur',
                'category' => 'saat_periode',
                'description' => 'Ganti pembalut setiap 4-6 jam untuk menjaga kebersihan dan mencegah infeksi.',
                'is_active' => true,
                'order' => 4
            ],

            // Tips Setelah Periode
            [
                'title' => 'Perbanyak Konsumsi Zat Besi',
                'category' => 'setelah_periode',
                'description' => 'Konsumsi daging merah, bayam, dan kacang-kacangan untuk mengganti zat besi yang hilang selama menstruasi.',
                'is_active' => true,
                'order' => 1
            ],
            [
                'title' => 'Lakukan Olahraga Ringan',
                'category' => 'setelah_periode',
                'description' => 'Mulai kembali rutinitas olahraga dengan intensitas ringan hingga sedang seperti jogging atau yoga.',
                'is_active' => true,
                'order' => 2
            ],

            // Tips Periode Tidak Teratur
            [
                'title' => 'Konsultasi ke Dokter',
                'category' => 'telat_periode',
                'description' => 'Jika periode terlambat lebih dari 7 hari atau siklus sangat tidak teratur, segera konsultasi dengan dokter untuk evaluasi lebih lanjut.',
                'is_active' => true,
                'order' => 1
            ],
            [
                'title' => 'Kelola Stres dengan Baik',
                'category' => 'telat_periode',
                'description' => 'Stres dapat menyebabkan keterlambatan periode. Coba teknik relaksasi seperti meditasi atau pernapasan dalam.',
                'is_active' => true,
                'order' => 2
            ],
            [
                'title' => 'Jaga Berat Badan Ideal',
                'category' => 'telat_periode',
                'description' => 'Berat badan yang terlalu rendah atau terlalu tinggi dapat mempengaruhi siklus menstruasi.',
                'is_active' => true,
                'order' => 3
            ],

            // Tips Nyeri Haid
            [
                'title' => 'Minum Teh Jahe',
                'category' => 'nyeri_haid',
                'description' => 'Teh jahe hangat memiliki sifat anti-inflamasi yang dapat membantu meredakan nyeri haid.',
                'is_active' => true,
                'order' => 1
            ],
            [
                'title' => 'Posisi Tidur yang Nyaman',
                'category' => 'nyeri_haid',
                'description' => 'Tidur dengan posisi meringkuk (fetal position) dapat membantu mengurangi tekanan pada perut dan meredakan kram.',
                'is_active' => true,
                'order' => 2
            ],
            [
                'title' => 'Pijat Perut Ringan',
                'category' => 'nyeri_haid',
                'description' => 'Pijat lembut area perut dengan gerakan melingkar dapat meningkatkan aliran darah dan mengurangi kram.',
                'is_active' => true,
                'order' => 3
            ],
            [
                'title' => 'Istirahat Cukup untuk Nyeri',
                'category' => 'nyeri_haid',
                'description' => 'Beristirahat cukup dapat membantu tubuh mengatasi nyeri dan mengurangi ketegangan otot.',
                'is_active' => true,
                'order' => 4
            ],

            // Tips Makanan
            [
                'title' => 'Konsumsi Buah-buahan Segar',
                'category' => 'makanan',
                'description' => 'Buah seperti pisang, pepaya, dan semangka kaya vitamin dan membantu mengurangi kembung.',
                'is_active' => true,
                'order' => 1
            ],
            [
                'title' => 'Makanan Tinggi Omega-3',
                'category' => 'makanan',
                'description' => 'Ikan salmon, tuna, dan kacang almond mengandung omega-3 yang dapat mengurangi peradangan dan nyeri haid.',
                'is_active' => true,
                'order' => 2
            ],
            [
                'title' => 'Cokelat Hitam dalam Porsi Kecil',
                'category' => 'makanan',
                'description' => 'Dark chocolate mengandung magnesium yang dapat membantu meredakan kram, tapi konsumsi secukupnya.',
                'is_active' => true,
                'order' => 3
            ],
            [
                'title' => 'Hindari Makanan Olahan',
                'category' => 'makanan',
                'description' => 'Kurangi makanan olahan, gorengan, dan fast food yang dapat memperburuk gejala PMS.',
                'is_active' => true,
                'order' => 4
            ],

            // Tips Olahraga
            [
                'title' => 'Yoga untuk Menstruasi',
                'category' => 'olahraga',
                'description' => 'Pose yoga seperti child\'s pose dan cat-cow dapat membantu meredakan kram dan meningkatkan mood.',
                'is_active' => true,
                'order' => 1
            ],
            [
                'title' => 'Jalan Santai',
                'category' => 'olahraga',
                'description' => 'Jalan kaki 20-30 menit dapat meningkatkan sirkulasi darah dan mengurangi kram.',
                'is_active' => true,
                'order' => 2
            ],
            [
                'title' => 'Peregangan Ringan',
                'category' => 'olahraga',
                'description' => 'Lakukan peregangan otot panggul dan punggung bawah untuk mengurangi ketegangan selama periode.',
                'is_active' => true,
                'order' => 3
            ],
            [
                'title' => 'Hindari Olahraga Berat',
                'category' => 'olahraga',
                'description' => 'Pada hari-hari pertama periode, hindari olahraga intensitas tinggi dan fokus pada aktivitas ringan.',
                'is_active' => true,
                'order' => 4
            ],
        ];

        foreach ($tips as $tip) {
            PeriodHealthTip::create($tip);
        }
    }
}
