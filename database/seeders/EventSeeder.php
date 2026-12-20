<?php

namespace Database\Seeders;

use App\Jobs\GenerateCertificatePdfJob;
use App\Models\Category;
use App\Models\Event;
use App\Models\Question;
use App\Models\Registration;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $demoSpeaker = User::where('email', 'bambang@portabkn.id')->firstOrFail();
        $demoParticipant = User::where('email', 'peserta@portabkn.id')->firstOrFail();
        $otherParticipants = User::where('role', 'peserta')
            ->where('id', '!=', $demoParticipant->id)
            ->get();

        $prefixes = ['Webinar', 'Sosialisasi', 'Pelatihan', 'Bimbingan Teknis'];
        $topics = [
            'Sistem Merit & Manajemen Talenta ASN',
            'Transformasi Digital Layanan SIASN',
            'Pengusulan Kenaikan Pangkat Periode 2026',
            'Penyusunan SKP Berbasis Kinerja',
            'Strategi Rekrutmen CASN & PPPK',
            'Pemutakhiran Data Mandiri & Arsip Digital',
            'Integrasi API Kepegawaian Daerah',
            'Etika Pelayanan Publik BerAKHLAK',
            'Analisis Beban Kerja & Formasi ASN',
            'Layanan Pensiun Otomatis & TASPEN',
        ];
        $locations = [
            'YouTube Live BKN (Online)',
            'Zoom Webinar (Online)',
            'Auditorium BKN Pusat & Zoom Hybrid',
            'Gedung Diklat BKN, Jakarta Timur',
        ];

        $createdEvents = [];

        // 12 kegiatan dinamis menggunakan Faker loop (persis FoodSeeder & PostSeeder)
        for ($i = 1; $i <= 12; $i++) {
            $isCompleted = $i > 10;

            // Pastikan narasumber demo punya jadwal pasti, sisanya acak via inRandomOrder()
            $speakerId = ($i <= 2 || $i === 11)
                ? $demoSpeaker->id
                : User::where('role', 'narasumber')->inRandomOrder()->value('id');

            $event = Event::create([
                'category_id' => Category::inRandomOrder()->value('id'),
                'speaker_id' => $speakerId,
                'title' => $faker->randomElement($prefixes).' '.$topics[($i - 1) % count($topics)],
                'description' => $faker->paragraph(2),
                'location' => $faker->randomElement($locations),
                'event_date' => $isCompleted
                    ? now()->subDays($faker->numberBetween(3, 12))->setTime(9, 0)
                    : now()->addDays($i * 3)->setTime(9, 0),
                'quota' => $faker->randomElement([50, 80, 100, 150, 200]),
                'image_url' => "https://picsum.photos/seed/portabkn-{$i}/800/420",
                'webinar_url' => 'https://www.youtube.com/watch?v=M7lc1UVf-VE',
                'material_url' => "https://drive.google.com/file/d/materi-portabkn-{$i}/view",
                'status' => $isCompleted ? 'completed' : 'open',
            ]);

            $createdEvents[] = $event;
        }

        // Pre-registrasi peserta demo: 1 event selesai (hadir + PDF siap unduh) & 2 event aktif
        $completedReg = Registration::create([
            'user_id' => $demoParticipant->id,
            'event_id' => $createdEvents[10]->id,
            'nik' => $demoParticipant->nik ?? '3174012345670001',
            'attended' => true,
            'attendance_method' => 'online_token',
            'attended_at' => now()->subDays(3),
            'certificate_code' => 'PBKN-2026-0001',
            'certificate_status' => 'processing',
        ]);
        GenerateCertificatePdfJob::dispatchSync($completedReg->id);

        for ($i = 0; $i < 2; $i++) {
            Registration::create([
                'user_id' => $demoParticipant->id,
                'event_id' => $createdEvents[$i]->id,
                'nik' => $demoParticipant->nik ?? '3174012345670001',
                'attended' => false,
                'certificate_status' => 'none',
            ]);
        }

        // Registrasi dinamis peserta lain menggunakan inRandomOrder() (seperti PostSeeder)
        $certSeq = 2;
        foreach ($otherParticipants as $participant) {
            $randomEvents = Event::inRandomOrder()->take(3)->get();
            foreach ($randomEvents as $targetEvent) {
                $isCompleted = $targetEvent->status === 'completed';

                Registration::firstOrCreate(
                    ['user_id' => $participant->id, 'event_id' => $targetEvent->id],
                    [
                        'nik' => $participant->nik ?? $faker->numerify('32##############'),
                        'attended' => $isCompleted,
                        'attendance_method' => $isCompleted ? 'manual' : null,
                        'attended_at' => $isCompleted ? now()->subDays(2) : null,
                        'certificate_code' => $isCompleted ? 'PBKN-2026-'.str_pad((string) $certSeq++, 4, '0', STR_PAD_LEFT) : null,
                        'certificate_status' => $isCompleted ? 'processing' : 'none',
                    ]
                );
            }
        }

        // 4 pertanyaan Q&A awal (2 sudah dijawab, 2 menunggu jawaban) dengan Faker loop
        for ($i = 1; $i <= 4; $i++) {
            Question::create([
                'event_id' => $createdEvents[0]->id,
                'user_id' => $i % 2 === 1
                    ? $demoParticipant->id
                    : $otherParticipants->random()->id,
                'question' => rtrim($faker->sentence(9), '.').'?',
                'answer' => $i <= 2 ? $faker->sentence(14) : null,
                'answered_at' => $i <= 2 ? now()->subHours(4 - $i) : null,
            ]);
        }
    }
}
