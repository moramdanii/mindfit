<?php

namespace Database\Seeders;

use App\Models\MbtiQuestions;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MbtiQuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $questions = [

        // ===== EI (10) =====
        ['question'=>'Saya merasa berenergi saat berada di keramaian','dimension'=>'EI','direction'=>'positive'],
        ['question'=>'Saya mudah memulai percakapan dengan orang baru','dimension'=>'EI','direction'=>'positive'],
        ['question'=>'Saya menikmati bekerja dalam tim','dimension'=>'EI','direction'=>'positive'],
        ['question'=>'Saya senang menjadi pusat perhatian','dimension'=>'EI','direction'=>'positive'],
        ['question'=>'Saya lebih suka aktivitas sosial','dimension'=>'EI','direction'=>'positive'],

        ['question'=>'Saya lebih nyaman menghabiskan waktu sendirian','dimension'=>'EI','direction'=>'negative'],
        ['question'=>'Saya cepat lelah jika terlalu lama bersosialisasi','dimension'=>'EI','direction'=>'negative'],
        ['question'=>'Saya lebih suka menulis daripada berbicara','dimension'=>'EI','direction'=>'negative'],
        ['question'=>'Saya menikmati pekerjaan yang dilakukan sendiri','dimension'=>'EI','direction'=>'negative'],
        ['question'=>'Saya butuh waktu sendiri untuk mengisi energi','dimension'=>'EI','direction'=>'negative'],

        // ===== SN (10) =====
        ['question'=>'Saya fokus pada fakta yang ada','dimension'=>'SN','direction'=>'positive'],
        ['question'=>'Saya lebih memperhatikan detail','dimension'=>'SN','direction'=>'positive'],
        ['question'=>'Saya menyukai hal yang nyata dan konkret','dimension'=>'SN','direction'=>'positive'],
        ['question'=>'Saya percaya pada pengalaman langsung','dimension'=>'SN','direction'=>'positive'],
        ['question'=>'Saya bekerja berdasarkan data','dimension'=>'SN','direction'=>'positive'],

        ['question'=>'Saya sering memikirkan kemungkinan masa depan','dimension'=>'SN','direction'=>'negative'],
        ['question'=>'Saya suka berimajinasi','dimension'=>'SN','direction'=>'negative'],
        ['question'=>'Saya tertarik pada ide abstrak','dimension'=>'SN','direction'=>'negative'],
        ['question'=>'Saya lebih fokus pada gambaran besar','dimension'=>'SN','direction'=>'negative'],
        ['question'=>'Saya sering memikirkan hal yang belum terjadi','dimension'=>'SN','direction'=>'negative'],

        // ===== TF (10) =====
        ['question'=>'Saya membuat keputusan berdasarkan logika','dimension'=>'TF','direction'=>'positive'],
        ['question'=>'Saya mengutamakan keadilan','dimension'=>'TF','direction'=>'positive'],
        ['question'=>'Saya objektif dalam menilai','dimension'=>'TF','direction'=>'positive'],
        ['question'=>'Saya tidak mudah terbawa perasaan','dimension'=>'TF','direction'=>'positive'],
        ['question'=>'Saya fokus pada solusi','dimension'=>'TF','direction'=>'positive'],

        ['question'=>'Saya mempertimbangkan perasaan orang lain','dimension'=>'TF','direction'=>'negative'],
        ['question'=>'Saya mudah terpengaruh emosi','dimension'=>'TF','direction'=>'negative'],
        ['question'=>'Saya mengutamakan empati','dimension'=>'TF','direction'=>'negative'],
        ['question'=>'Saya lebih memilih harmoni','dimension'=>'TF','direction'=>'negative'],
        ['question'=>'Saya sensitif terhadap perasaan orang','dimension'=>'TF','direction'=>'negative'],

        // ===== JP (10) =====
        ['question'=>'Saya menyukai rencana yang teratur','dimension'=>'JP','direction'=>'positive'],
        ['question'=>'Saya membuat jadwal harian','dimension'=>'JP','direction'=>'positive'],
        ['question'=>'Saya tidak suka perubahan mendadak','dimension'=>'JP','direction'=>'positive'],
        ['question'=>'Saya menyelesaikan tugas tepat waktu','dimension'=>'JP','direction'=>'positive'],
        ['question'=>'Saya disiplin dalam bekerja','dimension'=>'JP','direction'=>'positive'],

        ['question'=>'Saya fleksibel terhadap perubahan','dimension'=>'JP','direction'=>'negative'],
        ['question'=>'Saya suka spontanitas','dimension'=>'JP','direction'=>'negative'],
        ['question'=>'Saya sering menunda keputusan','dimension'=>'JP','direction'=>'negative'],
        ['question'=>'Saya menikmati kebebasan tanpa jadwal','dimension'=>'JP','direction'=>'negative'],
        ['question'=>'Saya terbuka pada pilihan baru','dimension'=>'JP','direction'=>'negative'],
        ];

        foreach ($questions as $q) {
            MbtiQuestions::create($q);
        }
    }
}
