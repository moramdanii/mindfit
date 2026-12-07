<?php

namespace Database\Seeders;

use App\Models\MbtiType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class MbtiTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hasLetterMeaningsColumn = Schema::hasColumn('mbti_types', 'letter_meanings');

        if (!$hasLetterMeaningsColumn) {
            $this->command->warn('⚠️  Kolom mbti_types.letter_meanings belum ada. Jalankan: php artisan migrate');
        }

        $resolveImgPath = function (string $type): ?string {
            $relativePath = 'assets/img/mbti/' . strtoupper($type) . '.png';

            return file_exists(public_path($relativePath)) ? $relativePath : null;
        };

        $letterDefinitions = [
            'E' => [
                'label' => 'Extraversion (Ekstrovert)',
                'description' => 'Mendapat energi dari interaksi sosial dan aktivitas di luar diri.',
            ],
            'I' => [
                'label' => 'Introversion (Introvert)',
                'description' => 'Mendapat energi dari refleksi, ketenangan, dan dunia internal.',
            ],
            'S' => [
                'label' => 'Sensing (Pengindraan)',
                'description' => 'Lebih fokus pada fakta, detail, dan hal-hal yang nyata/terukur.',
            ],
            'N' => [
                'label' => 'Intuition (Intuisi)',
                'description' => 'Lebih fokus pada pola, ide, makna, dan kemungkinan di masa depan.',
            ],
            'T' => [
                'label' => 'Thinking (Berpikir)',
                'description' => 'Cenderung mengambil keputusan dengan logika, objektivitas, dan analisis.',
            ],
            'F' => [
                'label' => 'Feeling (Perasaan)',
                'description' => 'Cenderung mengambil keputusan berdasarkan nilai, empati, dan dampak ke orang lain.',
            ],
            'J' => [
                'label' => 'Judging (Terstruktur)',
                'description' => 'Menyukai rencana, keteraturan, dan kepastian (lebih terstruktur).',
            ],
            'P' => [
                'label' => 'Perceiving (Fleksibel)',
                'description' => 'Lebih adaptif, spontan, dan nyaman dengan pilihan yang terbuka.',
            ],
        ];

        $buildLetterMeanings = function (string $type) use ($letterDefinitions): array {
            $type = strtoupper($type);
            $letters = str_split($type);
            $result = [];

            foreach ($letters as $letter) {
                if (isset($letterDefinitions[$letter])) {
                    $result[$letter] = $letterDefinitions[$letter];
                }
            }

            return $result;
        };

        $mbtiTypes = [
            // Analysts (Analis)
            [
                'type' => 'INTJ',
                'name' => 'Arsitek',
                'tagline' => 'Pemikir strategis yang imajinatif, dengan rencana untuk segalanya.',
                'description' => 'INTJ adalah pemecah masalah yang analitis, bersemangat untuk meningkatkan sistem dan proses dengan ide-ide inovatif mereka. Mereka memiliki bakat untuk melihat kemungkinan perbaikan.',
                'strengths' => 'Strategis, Logis, Berpengetahuan luas, Mandiri, Bertekad kuat',
                'weaknesses' => 'Sombong, Mengabaikan emosi, Terlalu kritis, Suka bertengkar',
                'recommended_careers' => 'Ilmuwan, Insinyur, Arsitek, Pengembang Software, Perencana Strategis',
                'img' => null,
            ],
            [
                'type' => 'INTP',
                'name' => 'Logician (Ahli Logika)',
                'tagline' => 'Penemu inovatif dengan rasa haus pengetahuan yang tak terpuaskan.',
                'description' => 'INTP bangga dengan kepandaian dan kreativitas mereka, perspektif unik dan kecerdasan yang kuat. Mereka suka pola, dan menemukan ketidaksesuaian.',
                'strengths' => 'Analitis, Orisinal, Berpikiran terbuka, Ingin tahu, Objektif',
                'weaknesses' => 'Terputus dari emosi, Tidak peka, Tidak puas, Tidak sabar, Perfeksionis',
                'recommended_careers' => 'Matematikawan, Programmer, Ilmuwan, Filsuf, Analis Data',
                'img' => null
            ],
            [
                'type' => 'ENTJ',
                'name' => 'Komandan',
                'tagline' => 'Pemimpin yang berani, imajinatif dan berkemauan kuat, selalu menemukan jalan.',
                'description' => 'ENTJ adalah pemimpin alami. Mereka mewujudkan karunia karisma dan kepercayaan diri, serta memproyeksikan otoritas yang menarik orang banyak.',
                'strengths' => 'Efisien, Energik, Percaya diri, Berkemauan kuat, Strategis',
                'weaknesses' => 'Keras kepala, Tidak toleran, Tidak sabar, Sombong, Buruk menangani emosi',
                'recommended_careers' => 'CEO, Manajer, Pengacara, Analis Bisnis, Pengusaha',
                'img' => null
            ],
            [
                'type' => 'ENTP',
                'name' => 'Pendebat',
                'tagline' => 'Pemikir yang cerdas dan ingin tahu yang tidak bisa menolak tantangan intelektual.',
                'description' => 'ENTP adalah pembela iblis sejati, berkembang dalam proses menghancurkan argumen dan keyakinan serta membiarkan pita-pita berserakan di angin.',
                'strengths' => 'Berpengetahuan luas, Pemikir cepat, Orisinal, Brainstormer hebat, Karismatik',
                'weaknesses' => 'Suka berdebat, Tidak peka, Tidak toleran, Sulit fokus',
                'recommended_careers' => 'Pengusaha, Konsultan, Marketing, Penemu, Jurnalis',
                'img' => null
            ],

            // Diplomats (Diplomat)
            [
                'type' => 'INFJ',
                'name' => 'Advokat',
                'tagline' => 'Tenang dan mistis, namun sangat menginspirasi dan idealis tanpa lelah.',
                'description' => 'INFJ adalah pengasuh kreatif dengan rasa integritas pribadi yang kuat dan dorongan untuk membantu orang lain mewujudkan potensi mereka.',
                'strengths' => 'Kreatif, Berwawasan, Berprinsip, Penuh gairah, Altruistik',
                'weaknesses' => 'Sensitif terhadap kritik, Enggan membuka diri, Perfeksionis, Menghindari yang biasa',
                'recommended_careers' => 'Konselor, Psikolog, Penulis, Guru, Pekerja Sosial',
                'img' => null
            ],
            [
                'type' => 'INFP',
                'name' => 'Mediator',
                'tagline' => 'Orang yang puitis, baik dan altruistik, selalu ingin membantu tujuan yang baik.',
                'description' => 'INFP adalah idealis imajinatif, dipandu oleh nilai dan keyakinan inti mereka sendiri. Mereka melihat potensi untuk masa depan yang lebih baik dan mengejar kebenaran dan makna.',
                'strengths' => 'Idealis, Mencari harmoni, Berpikiran terbuka dan fleksibel, Kreatif, Penuh gairah',
                'weaknesses' => 'Terlalu idealis, Terlalu altruistik, Tidak praktis, Tidak suka berurusan dengan data',
                'recommended_careers' => 'Penulis, Seniman, Konselor, Desainer Grafis, Pekerja Sosial',
                'img' => null
            ],
            [
                'type' => 'ENFJ',
                'name' => 'Protagonis',
                'tagline' => 'Pemimpin yang karismatik dan menginspirasi, mampu mempesona pendengarnya.',
                'description' => 'ENFJ adalah pemimpin alami, penuh gairah dan karisma. Mereka menjangkau orang lain dan menginspirasi mereka untuk mencapai dan berbuat baik.',
                'strengths' => 'Toleran, Dapat diandalkan, Karismatik, Altruistik, Pemimpin alami',
                'weaknesses' => 'Terlalu idealis, Terlalu tidak mementingkan diri sendiri, Terlalu sensitif, Harga diri yang berfluktuasi',
                'recommended_careers' => 'Guru, Manajer HR, Konselor, Manajer Penjualan, Koordinator Acara',
                'img' => null
            ],
            [
                'type' => 'ENFP',
                'name' => 'Juru Kampanye',
                'tagline' => 'Jiwa bebas yang antusias, kreatif dan sosial.',
                'description' => 'ENFP adalah pencipta yang berpusat pada orang dengan fokus pada kemungkinan dan antusiasme menular untuk ide, orang, dan aktivitas baru.',
                'strengths' => 'Ingin tahu, Pengamat, Energik, Antusias, Komunikator hebat',
                'weaknesses' => 'Keterampilan praktis buruk, Kesulitan fokus, Berpikir berlebihan, Mudah stres',
                'recommended_careers' => 'Marketing, Aktor, Psikolog, Perencana Acara, Hubungan Masyarakat',
                'img' => null
            ],

            // Sentinels (Penjaga)
            [
                'type' => 'ISTJ',
                'name' => 'Ahli Logistik',
                'tagline' => 'Individu praktis dan berorientasi fakta, yang keandalannya tidak dapat diragukan.',
                'description' => 'ISTJ adalah organisator yang bertanggung jawab, didorong untuk menciptakan dan menegakkan ketertiban dalam sistem dan institusi. Mereka rapi dan teratur, di dalam dan luar.',
                'strengths' => 'Jujur, Langsung, Berkemauan kuat, Bertanggung jawab, Sangat bertanggung jawab, Tenang',
                'weaknesses' => 'Keras kepala, Tidak peka, Selalu mengikuti buku, Menghakimi, Sering menyalahkan diri sendiri',
                'recommended_careers' => 'Akuntan, Auditor, Perwira Militer, Administrator, Analis Data',
                'img' => null
            ],
            [
                'type' => 'ISFJ',
                'name' => 'Pembela',
                'tagline' => 'Pelindung yang sangat berdedikasi dan hangat, selalu siap membela orang yang mereka cintai.',
                'description' => 'ISFJ adalah pengasuh yang rajin, setia pada tradisi dan organisasi. Mereka praktis, penuh kasih, dan peduli.',
                'strengths' => 'Mendukung, Dapat diandalkan, Sabar, Imajinatif, Pengamat, Antusias',
                'weaknesses' => 'Rendah hati, Pemalu, Terlalu personal, Menekan perasaan, Membebani diri sendiri',
                'recommended_careers' => 'Perawat, Guru, Administrator, Pekerja Sosial, Layanan Pelanggan',
                'img' => null
            ],
            [
                'type' => 'ESTJ',
                'name' => 'Eksekutif',
                'tagline' => 'Administrator yang luar biasa, tak tertandingi dalam mengelola hal atau orang.',
                'description' => 'ESTJ adalah perwakilan tradisi dan ketertiban, memanfaatkan pemahaman mereka tentang apa yang benar, salah, dan dapat diterima secara sosial.',
                'strengths' => 'Berdedikasi, Berkemauan kuat, Langsung, Jujur, Setia, Sabar',
                'weaknesses' => 'Tidak fleksibel, Keras kepala, Menghakimi, Terlalu fokus pada status sosial, Sulit santai',
                'recommended_careers' => 'Manajer, Hakim, Administrator Bisnis, Perwakilan Penjualan, Militer',
                'img' => null
            ],
            [
                'type' => 'ESFJ',
                'name' => 'Konsul',
                'tagline' => 'Orang yang sangat peduli, sosial dan populer, selalu ingin membantu.',
                'description' => 'ESFJ adalah altruistik yang menganggap serius tanggung jawab mereka untuk membantu dan melakukan hal yang benar. Mereka penuh perhatian dan berfokus pada orang.',
                'strengths' => 'Keterampilan praktis kuat, Rasa tanggung jawab kuat, Setia, Sensitif, Hangat',
                'weaknesses' => 'Khawatir tentang status sosial mereka, Tidak fleksibel, Enggan berinovasi, Rentan terhadap kritik',
                'recommended_careers' => 'Perawat, Guru, Manajer Kantor, Koordinator Acara, Resepsionis',
                'img' => null
            ],

            // Explorers (Penjelajah)
            [
                'type' => 'ISTP',
                'name' => 'Virtuoso',
                'tagline' => 'Eksperimentator yang berani dan praktis, ahli dalam segala jenis alat.',
                'description' => 'ISTP adalah pengrajin yang observan dengan pemahaman tentang mekanika dan minat dalam pemecahan masalah. Mereka suka menjelajah dengan tangan dan mata.',
                'strengths' => 'Optimis, Energik, Kreatif, Praktis, Spontan, Rasional',
                'weaknesses' => 'Keras kepala, Tidak peka, Pribadi, Reserved, Mudah bosan, Tidak suka komitmen',
                'recommended_careers' => 'Mekanik, Insinyur, Pilot, Ilmuwan Forensik, Atlet',
                'img' => null
            ],
            [
                'type' => 'ISFP',
                'name' => 'Petualang',
                'tagline' => 'Seniman yang fleksibel dan menawan, selalu siap menjelajah dan mengalami sesuatu yang baru.',
                'description' => 'ISFP adalah pengasuh lembut yang hidup di saat ini dan menikmati lingkungan mereka dengan antusiasme yang ceria dan santai.',
                'strengths' => 'Menawan, Sensitif terhadap orang lain, Imajinatif, Penuh gairah, Ingin tahu, Artistik',
                'weaknesses' => 'Sangat independen, Tidak dapat diprediksi, Mudah stres, Terlalu kompetitif, Harga diri berfluktuasi',
                'recommended_careers' => 'Seniman, Desainer, Musisi, Koki, Fotografer',
                'img' => null
            ],
            [
                'type' => 'ESTP',
                'name' => 'Pengusaha',
                'tagline' => 'Orang yang cerdas, energik dan sangat perseptif, yang benar-benar menikmati hidup di tepi jurang.',
                'description' => 'ESTP adalah pencari sensasi energik yang terbaik saat memadamkan api. Mereka membawa rasa energi dinamis ke interaksi mereka.',
                'strengths' => 'Berani, Rasional, Praktis, Orisinal, Perseptif, Langsung, Sosial',
                'weaknesses' => 'Tidak peka, Tidak sabar, Rentan risiko, Tidak terstruktur, Mungkin melewatkan gambaran besar',
                'recommended_careers' => 'Penjualan, Pengusaha, Paramedis, Detektif, Marketing',
                'img' => null
            ],
            [
                'type' => 'ESFP',
                'name' => 'Penghibur',
                'tagline' => 'Orang yang spontan, energik dan antusias – hidup tidak pernah membosankan di sekitar mereka.',
                'description' => 'ESFP adalah penghibur yang hidup yang mempesona dan melibatkan orang-orang di sekitar mereka. Mereka spontan, energik, dan menyenangkan.',
                'strengths' => 'Berani, Orisinal, Estetika dan Pertunjukan, Praktis, Pengamat, Keterampilan orang yang luar biasa',
                'weaknesses' => 'Sensitif, Menghindari konflik, Mudah bosan, Perencana jangka panjang yang buruk, Tidak fokus',
                'recommended_careers' => 'Aktor, Perencana Acara, Penjualan, Pramugari, Hubungan Masyarakat',
                'img' => null,
            ],
        ];

        foreach ($mbtiTypes as $typeData) {
            $typeData['img'] = $resolveImgPath($typeData['type']);
            if ($hasLetterMeaningsColumn) {
                $typeData['letter_meanings'] = $buildLetterMeanings($typeData['type']);
            }
            $existing = MbtiType::where('type', $typeData['type'])->first();

            if (!$existing) {
                MbtiType::create($typeData);
                $this->command->info("✅ Created MBTI Type: {$typeData['type']} - {$typeData['name']}");
            } else {
                if ((empty($existing->img) || $existing->img === null) && !empty($typeData['img'])) {
                    $existing->update(['img' => $typeData['img']]);
                    $this->command->info("🖼️  Updated MBTI Type image: {$typeData['type']} -> {$typeData['img']}");
                }
                if ($hasLetterMeaningsColumn) {
                    if ((empty($existing->letter_meanings) || $existing->letter_meanings === null) && !empty($typeData['letter_meanings'])) {
                        $existing->update(['letter_meanings' => $typeData['letter_meanings']]);
                        $this->command->info("🔤 Updated MBTI Type letter meanings: {$typeData['type']}");
                    }
                }
                $this->command->warn("⚠️  MBTI Type {$typeData['type']} already exists, skipping...");
            }
        }

        $this->command->info("✅ MBTI Types seeding completed! Total: 16 types");
    }
}
