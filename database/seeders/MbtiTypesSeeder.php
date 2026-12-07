<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MbtiType;

class MbtiTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'type' => 'ISTJ',
                'name' => 'The Inspector',
                'tagline' => 'Bertanggung jawab, terorganisir, dan dapat diandalkan',
                'description' => 'ISTJ adalah tipe yang serius dan formal, serta sangat mementingkan tradisi. Mereka adalah individu yang bertanggung jawab, praktis, dan detail-oriented. ISTJ bekerja dengan tekun untuk mencapai tujuan mereka dan sangat dapat diandalkan.',
                'strengths' => "Sangat bertanggung jawab dan dapat diandalkan\nTerorganisir dan efisien\nPraktis dan logis\nDetail-oriented dan teliti\nKonsisten dan dapat diprediksi",
                'weaknesses' => "Cenderung kaku dan tidak fleksibel\nSulit beradaptasi dengan perubahan\nKurang ekspresif secara emosional\nTerlalu fokus pada detail kecil\nKurang terbuka dengan ide-ide baru",
                'recommended_careers' => 'Akuntan, Auditor, Pengacara, Manajer Operasional, Insinyur, Analis Bisnis, Administrator',
                'img' => null
            ],
            [
                'type' => 'ISFJ',
                'name' => 'The Protector',
                'tagline' => 'Peduli, setia, dan selalu siap membantu',
                'description' => 'ISFJ adalah pelindung yang hangat dan perhatian. Mereka sangat peduli dengan orang lain dan berkomitmen untuk membantu mereka yang membutuhkan. ISFJ bekerja di balik layar untuk memastikan semua orang baik-baik saja.',
                'strengths' => "Sangat perhatian dan peduli\nSetia dan dapat dipercaya\nTeliti dan detail-oriented\nBertanggung jawab dan terorganisir\nSabar dan mendukung",
                'weaknesses' => "Terlalu altruistik, mengabaikan kebutuhan sendiri\nSulit mengatakan tidak\nResisten terhadap perubahan\nTerlalu sensitif terhadap kritik\nCenderung memendam perasaan",
                'recommended_careers' => 'Perawat, Guru, Konselor, Pekerja Sosial, Pustakawan, Administrator Kantor, HR Specialist',
                'img' => null
            ],
            [
                'type' => 'INFJ',
                'name' => 'The Counselor',
                'tagline' => 'Idealis, visioner, dan penuh wawasan',
                'description' => 'INFJ adalah tipe kepribadian yang paling langka. Mereka adalah idealis dengan visi yang kuat tentang bagaimana dunia seharusnya. INFJ memiliki pemahaman mendalam tentang orang lain dan berkomitmen untuk membuat perbedaan positif.',
                'strengths' => "Memiliki wawasan mendalam tentang orang lain\nIdealis dengan nilai-nilai yang kuat\nKreatif dan imajinatif\nDedikasi tinggi terhadap tujuan\nEmpati dan pengertian",
                'weaknesses' => "Terlalu perfeksionis\nSangat sensitif terhadap kritik\nCenderung burnout karena terlalu idealis\nSulit mengekspresikan kebutuhan sendiri\nMudah merasa frustrasi dengan realita",
                'recommended_careers' => 'Psikolog, Konselor, Penulis, Seniman, Aktivis Sosial, HR Manager, Coach',
                'img' => null
            ],
            [
                'type' => 'INTJ',
                'name' => 'The Mastermind',
                'tagline' => 'Strategis, inovatif, dan independen',
                'description' => 'INTJ adalah pemikir strategis dengan visi jangka panjang. Mereka sangat independen, analitis, dan selalu mencari cara untuk meningkatkan sistem dan proses. INTJ percaya diri dalam kemampuan mereka dan tidak takut tantangan.',
                'strengths' => "Pemikir strategis dan visioner\nSangat analitis dan logis\nIndependen dan percaya diri\nInovatif dan kreatif\nDeterminasi tinggi untuk mencapai tujuan",
                'weaknesses' => "Terlalu kritis dan judgemental\nKurang peka terhadap emosi orang lain\nCenderung arogansi\nSulit bekerja dalam tim\nTerlalu perfeksionis",
                'recommended_careers' => 'Software Engineer, Arsitek Sistem, Scientist, Profesor, Konsultan Strategis, Entrepreneur, Analis',
                'img' => null
            ],
            [
                'type' => 'ISTP',
                'name' => 'The Craftsman',
                'tagline' => 'Praktis, fleksibel, dan problem solver',
                'description' => 'ISTP adalah pemecah masalah yang praktis dan hands-on. Mereka senang mengeksplorasi bagaimana sesuatu bekerja dan mahir dalam menggunakan alat dan teknologi. ISTP fleksibel dan spontan dalam pendekatan mereka.',
                'strengths' => "Sangat praktis dan hands-on\nMahir memecahkan masalah teknis\nFleksibel dan adaptif\nTenang dalam situasi krisis\nLogis dan objektif",
                'weaknesses' => "Sulit mengekspresikan emosi\nCenderung insensitif terhadap perasaan orang lain\nMudah bosan dengan rutinitas\nKurang perencanaan jangka panjang\nTerlalu berisiko dan impulsif",
                'recommended_careers' => 'Mekanik, Pilot, Teknisi, Insinyur, Programmer, Atlet, Paramedis',
                'img' => null
            ],
            [
                'type' => 'ISFP',
                'name' => 'The Composer',
                'tagline' => 'Artistik, sensitif, dan hidup di saat ini',
                'description' => 'ISFP adalah seniman yang sensitif dan perhatian. Mereka menghargai keindahan dan harmoni, serta hidup sepenuhnya di saat ini. ISFP hangat dan peduli, dengan apresiasi mendalam terhadap estetika.',
                'strengths' => "Sangat artistik dan kreatif\nPeka terhadap keindahan dan estetika\nFleksibel dan spontan\nPeduli dan mendukung\nHidup di saat ini",
                'weaknesses' => "Terlalu sensitif terhadap kritik\nSulit membuat keputusan jangka panjang\nCenderung menghindar dari konflik\nKurang struktur dan organisasi\nMudah kewalahan oleh stress",
                'recommended_careers' => 'Desainer, Seniman, Musisi, Fotografer, Chef, Terapis, Dekorator Interior',
                'img' => null
            ],
            [
                'type' => 'INFP',
                'name' => 'The Healer',
                'tagline' => 'Idealis, empatik, dan penuh makna',
                'description' => 'INFP adalah idealis yang dipandu oleh nilai-nilai dan keyakinan mereka yang kuat. Mereka mencari makna dan autentisitas dalam segala yang mereka lakukan. INFP sangat empatik dan peduli dengan pertumbuhan pribadi.',
                'strengths' => "Sangat empatik dan pengertian\nIdealis dengan nilai kuat\nKreatif dan imajinatif\nBerdedikasi pada hal yang bermakna\nFleksibel dan open-minded",
                'weaknesses' => "Terlalu idealis dan tidak realistis\nSangat sensitif terhadap kritik\nSulit membuat keputusan praktis\nCenderung terlalu pribadi\nMudah merasa kewalahan",
                'recommended_careers' => 'Penulis, Konselor, Psikolog, Seniman, Guru, Pekerja Sosial, Pustakawan',
                'img' => null
            ],
            [
                'type' => 'INTP',
                'name' => 'The Architect',
                'tagline' => 'Logis, inovatif, dan pencari pengetahuan',
                'description' => 'INTP adalah pemikir analitis yang selalu mencari pemahaman mendalam. Mereka sangat logis, inovatif, dan senang mengeksplorasi ide-ide abstrak. INTP adalah problem solver yang kreatif dengan rasa ingin tahu yang tinggi.',
                'strengths' => "Sangat logis dan analitis\nInovatif dan kreatif\nIndependen dan objektif\nPemikir kritis yang tajam\nFleksibel dan open-minded",
                'weaknesses' => "Sulit mengekspresikan emosi\nCenderung overthink\nKurang perhatian pada detail praktis\nSulit menyelesaikan proyek\nInsensitif terhadap perasaan orang lain",
                'recommended_careers' => 'Scientist, Programmer, Filsuf, Matematikawan, Profesor, Arsitek, Analyst',
                'img' => null
            ],
            [
                'type' => 'ESTP',
                'name' => 'The Dynamo',
                'tagline' => 'Energik, spontan, dan action-oriented',
                'description' => 'ESTP adalah penggemar aksi yang energik dan spontan. Mereka hidup di saat ini dan senang mengambil risiko. ESTP sangat praktis, adaptif, dan mahir dalam menangani situasi yang dinamis.',
                'strengths' => "Sangat energik dan aktif\nPraktis dan action-oriented\nAdaptif dan fleksibel\nTenang dalam krisis\nSosial dan persuasif",
                'weaknesses' => "Impulsif dan berisiko\nKurang perencanaan jangka panjang\nMudah bosan dengan rutinitas\nInsensitif terhadap perasaan orang lain\nCenderung tidak sabar",
                'recommended_careers' => 'Entrepreneur, Sales, Marketing, Paramedis, Polisi, Atlet, Event Planner',
                'img' => null
            ],
            [
                'type' => 'ESFP',
                'name' => 'The Performer',
                'tagline' => 'Antusias, spontan, dan entertainer alami',
                'description' => 'ESFP adalah entertainer yang lahir dengan energi dan antusiasme yang menular. Mereka mencintai kehidupan dan orang-orang di sekitar mereka. ESFP spontan, fun-loving, dan selalu mencari cara untuk membuat orang lain bahagia.',
                'strengths' => "Sangat sosial dan ramah\nAntusias dan energik\nPraktis dan realistis\nFleksibel dan spontan\nPeduli dan mendukung",
                'weaknesses' => "Sulit fokus pada tugas jangka panjang\nMudah bosan\nHindari konflik\nTerlalu impulsif\nKesulitan dengan perencanaan",
                'recommended_careers' => 'Event Planner, Actor, Sales, Guru, Designer, PR Specialist, Entertainer',
                'img' => null
            ],
            [
                'type' => 'ENFP',
                'name' => 'The Champion',
                'tagline' => 'Antusias, kreatif, dan penuh kemungkinan',
                'description' => 'ENFP adalah individu yang antusias dan kreatif dengan imajinasi yang kuat. Mereka melihat kehidupan penuh dengan kemungkinan dan selalu mencari koneksi yang bermakna. ENFP hangat, energik, dan inspiratif.',
                'strengths' => "Sangat antusias dan energik\nKreatif dan imajinatif\nSangat sosial dan ramah\nOpen-minded dan fleksibel\nInspirasi bagi orang lain",
                'weaknesses' => "Mudah bosan dan terdistraksi\nKesulitan dengan follow-through\nTerlalu optimis\nSangat sensitif terhadap kritik\nKurang fokus pada detail",
                'recommended_careers' => 'Konselor, Guru, Penulis, PR Specialist, Psikolog, Entrepreneur, Coach',
                'img' => null
            ],
            [
                'type' => 'ENTP',
                'name' => 'The Visionary',
                'tagline' => 'Inovatif, argumentatif, dan quick-witted',
                'description' => 'ENTP adalah inovator yang cerdas dengan kemampuan luar biasa untuk berpikir cepat. Mereka senang berdebat dan mengeksplorasi ide-ide baru. ENTP kreatif, karismatik, dan selalu menantang status quo.',
                'strengths' => "Sangat inovatif dan kreatif\nCerdas dan quick-witted\nKarismatik dan persuasif\nFleksibel dan adaptif\nBerani mengambil risiko",
                'weaknesses' => "Argumentatif dan kontroversial\nKesulitan dengan follow-through\nInsensitif terhadap emosi orang lain\nMudah bosan\nTerlalu berisiko",
                'recommended_careers' => 'Entrepreneur, Konsultan, Lawyer, Scientist, Inventor, Marketing Strategist, Engineer',
                'img' => null
            ],
            [
                'type' => 'ESTJ',
                'name' => 'The Supervisor',
                'tagline' => 'Terorganisir, praktis, dan natural leader',
                'description' => 'ESTJ adalah administrator yang terorganisir dan efisien. Mereka adalah pemimpin alami yang percaya pada tradisi, aturan, dan struktur. ESTJ bertanggung jawab, dapat diandalkan, dan berorientasi pada hasil.',
                'strengths' => "Sangat terorganisir dan efisien\nLeader alami\nPraktis dan realistis\nBertanggung jawab dan dapat diandalkan\nTegas dalam pengambilan keputusan",
                'weaknesses' => "Terlalu kaku dan infleksibel\nKurang terbuka dengan ide baru\nBisa terlalu kontroling\nInsensitif terhadap perasaan orang lain\nTerlalu fokus pada hasil",
                'recommended_careers' => 'Manager, Administrator, CEO, Pengacara, Hakim, Banker, Polisi',
                'img' => null
            ],
            [
                'type' => 'ESFJ',
                'name' => 'The Provider',
                'tagline' => 'Peduli, sosial, dan selalu membantu',
                'description' => 'ESFJ adalah caregiver yang hangat dan peduli. Mereka sangat sosial, bertanggung jawab, dan selalu siap membantu orang lain. ESFJ menghargai harmoni dan tradisi, serta bekerja keras untuk menciptakan lingkungan yang positif.',
                'strengths' => "Sangat peduli dan mendukung\nSosial dan ramah\nTerorganisir dan bertanggung jawab\nPraktis dan realistis\nSetia dan dapat dipercaya",
                'weaknesses' => "Terlalu mengkhawatirkan pendapat orang lain\nKesulitan dengan perubahan\nTerlalu altruistik\nSangat sensitif terhadap kritik\nSulit mengatakan tidak",
                'recommended_careers' => 'Guru, Perawat, Event Planner, HR Manager, Pekerja Sosial, Receptionist, Customer Service',
                'img' => null
            ],
            [
                'type' => 'ENFJ',
                'name' => 'The Teacher',
                'tagline' => 'Karismatik, inspiratif, dan natural mentor',
                'description' => 'ENFJ adalah pemimpin karismatik dan inspiratif. Mereka memiliki kemampuan luar biasa untuk memahami dan memotivasi orang lain. ENFJ idealis, empatik, dan berkomitmen untuk membantu orang lain mencapai potensi mereka.',
                'strengths' => "Sangat karismatik dan inspiratif\nEmpatik dan pengertian\nLeader alami\nSangat sosial dan komunikatif\nDedikasi tinggi untuk membantu orang lain",
                'weaknesses' => "Terlalu idealis\nSangat sensitif terhadap kritik\nCenderung terlalu altruistik\nKesulitan dengan konflik\nMudah overwhelmed",
                'recommended_careers' => 'Guru, Konselor, Coach, HR Manager, Politisi, Psikolog, Event Planner',
                'img' => null
            ],
            [
                'type' => 'ENTJ',
                'name' => 'The Commander',
                'tagline' => 'Tegas, strategis, dan born leader',
                'description' => 'ENTJ adalah pemimpin yang lahir dengan visi strategis yang kuat. Mereka sangat tegas, efisien, dan berorientasi pada tujuan. ENTJ percaya diri, karismatik, dan tidak takut mengambil keputusan sulit.',
                'strengths' => "Leader alami yang kuat\nStrategis dan visioner\nSangat efisien dan terorganisir\nPercaya diri dan tegas\nBerani mengambil risiko",
                'weaknesses' => "Terlalu dominan dan kontroling\nInsensitif terhadap emosi orang lain\nTidak sabar dan intoleran\nTerlalu kritis\nKesulitan dengan work-life balance",
                'recommended_careers' => 'CEO, Executive, Lawyer, Entrepreneur, Consultant, Judge, Manager',
                'img' => null
            ]
        ];

        foreach ($types as $type) {
            MbtiType::updateOrCreate(
                ['type' => $type['type']],
                $type
            );
        }
    }
}
