<?php

namespace Tests\Feature;

use App\Jobs\GenerateCertificatePdfJob;
use App\Livewire\EventQa;
use App\Models\Category;
use App\Models\Event;
use App\Models\Question;
use App\Models\Registration;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PortaBknTest extends TestCase
{
    use RefreshDatabase;

    private function createFixtures(): array
    {
        $category = Category::create([
            'name' => 'Webinar',
            'slug' => 'webinar',
            'badge_color' => 'primary',
        ]);

        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'institution' => 'BKN Pusat',
        ]);

        $speaker = User::create([
            'name' => 'Dr. Speaker Satu',
            'email' => 'speaker@test.local',
            'password' => Hash::make('password'),
            'role' => 'narasumber',
            'institution' => 'Deputi ASN',
        ]);

        $otherSpeaker = User::create([
            'name' => 'Ir. Speaker Dua',
            'email' => 'speaker2@test.local',
            'password' => Hash::make('password'),
            'role' => 'narasumber',
            'institution' => 'Pusat SIASN',
        ]);

        $peserta = User::create([
            'name' => 'Budi Peserta',
            'email' => 'peserta@test.local',
            'password' => Hash::make('password'),
            'role' => 'peserta',
            'institution' => 'Pemprov DKI',
        ]);

        $event = Event::create([
            'category_id' => $category->id,
            'speaker_id' => $speaker->id,
            'title' => 'Webinar Sistem Merit ASN',
            'description' => 'Pembahasan lengkap sistem merit kepegawaian.',
            'location' => 'YouTube Live (Online)',
            'event_date' => now()->addDays(5),
            'quota' => 2,
            'webinar_url' => 'https://www.youtube.com/watch?v=M7lc1UVf-VE',
            'material_url' => 'https://example.com/materi.pdf',
            'status' => 'open',
        ]);

        return compact('category', 'admin', 'speaker', 'otherSpeaker', 'peserta', 'event');
    }

    public function test_public_catalog_filter_search_and_detail_work(): void
    {
        $f = $this->createFixtures();

        $this->get('/')->assertOk()->assertSee('Webinar Sistem Merit ASN');
        $this->get('/?category=webinar')->assertOk()->assertSee('Webinar Sistem Merit ASN');
        $this->get('/?search=Merit')->assertOk()->assertSee('Webinar Sistem Merit ASN');
        $this->get('/?search=TidakAdaEvent')->assertOk()->assertDontSee('Webinar Sistem Merit ASN');

        // Guest tidak boleh melihat iframe YouTube Live
        $this->get(route('events.show', $f['event']))
            ->assertOk()
            ->assertSee('Webinar Sistem Merit ASN')
            ->assertDontSee('https://www.youtube.com/embed/M7lc1UVf-VE');
    }

    public function test_localization_switches_ui_and_validation_messages(): void
    {
        $f = $this->createFixtures();

        // Switch ke English
        $this->from('/')->get(route('lang.switch', 'en'))->assertRedirect('/');
        $this->get('/')->assertOk()->assertSee('Event Catalog');

        // Validasi error muncul dalam bahasa Inggris
        $this->actingAs($f['admin'])
            ->post(route('admin.events.store'), ['title' => ''])
            ->assertSessionHasErrors('title');
        $this->assertStringContainsString('required', session('errors')->first('title'));

        // Switch kembali ke Indonesia
        $this->from('/')->get(route('lang.switch', 'id'))->assertRedirect('/');
        $this->get('/')->assertOk()->assertSee('Katalog Kegiatan');

        // Validasi error muncul dalam bahasa Indonesia
        $this->actingAs($f['admin'])
            ->post(route('admin.events.store'), ['title' => ''])
            ->assertSessionHasErrors('title');
        $this->assertStringContainsString('wajib diisi', session('errors')->first('title'));
    }

    public function test_auth_and_role_middleware_enforce_access_control(): void
    {
        $f = $this->createFixtures();

        $this->get(route('admin.events.index'))->assertRedirect(route('login'));
        $this->get(route('speaker.dashboard'))->assertRedirect(route('login'));
        $this->get(route('registrations.index'))->assertRedirect(route('login'));

        // Peserta ditolak masuk halaman admin & speaker
        $this->actingAs($f['peserta'])
            ->get(route('admin.events.index'))
            ->assertRedirect(route('events.index'))
            ->assertSessionHas('error');

        $this->actingAs($f['peserta'])
            ->get(route('speaker.dashboard'))
            ->assertRedirect(route('events.index'))
            ->assertSessionHas('error');

        // Narasumber tidak bisa lihat peserta event narasumber lain
        $this->actingAs($f['otherSpeaker'])
            ->get(route('speaker.events.participants', $f['event']))
            ->assertRedirect(route('speaker.dashboard'))
            ->assertSessionHas('error');

        // Logout dulu agar menguji pendaftaran sebagai guest
        auth()->logout();

        // Register publik selalu hardcoded role = peserta walau payload mencoba kirim role = admin
        $this->post('/register', [
            'name' => 'Calon Peserta',
            'email' => 'baru@test.local',
            'institution' => 'Pemkot Surabaya',
            'nik' => '3578012345670009',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect('/');

        $newUser = User::where('email', 'baru@test.local')->firstOrFail();
        $this->assertSame('peserta', $newUser->role);
        $this->assertSame('3578012345670009', $newUser->nik);
        $this->assertNotSame('3578012345670009', DB::table('users')->where('id', $newUser->id)->value('nik'));
    }

    public function test_admin_can_perform_full_crud_on_events(): void
    {
        $f = $this->createFixtures();

        // Create (validasi gagal jika kosong)
        $this->actingAs($f['admin'])
            ->post(route('admin.events.store'), ['title' => ''])
            ->assertSessionHasErrors(['title', 'category_id', 'speaker_id', 'description']);

        // Create sukses
        $this->actingAs($f['admin'])
            ->post(route('admin.events.store'), [
                'title' => 'Bimtek Digital Baru',
                'category_id' => $f['category']->id,
                'speaker_id' => $f['speaker']->id,
                'description' => 'Deskripsi bimtek digital untuk pengujian CRUD penuh.',
                'location' => 'Zoom Webinar',
                'event_date' => now()->addDays(10)->format('Y-m-d\TH:i'),
                'quota' => 50,
                'status' => 'open',
            ])
            ->assertRedirect(route('admin.events.index'))
            ->assertSessionHas('success');

        $created = Event::where('title', 'Bimtek Digital Baru')->firstOrFail();
        $this->assertNotEmpty($created->token_secret);

        // Update
        $this->actingAs($f['admin'])
            ->put(route('admin.events.update', $created), [
                'title' => 'Bimtek Digital Diperbarui',
                'category_id' => $f['category']->id,
                'speaker_id' => $f['speaker']->id,
                'description' => 'Deskripsi bimtek digital setelah pembaruan.',
                'location' => 'Auditorium BKN',
                'event_date' => now()->addDays(12)->format('Y-m-d\TH:i'),
                'quota' => 75,
                'status' => 'open',
            ])
            ->assertRedirect(route('admin.events.index'))
            ->assertSessionHas('success');

        $this->assertSame('Bimtek Digital Diperbarui', $created->fresh()->title);

        // Delete
        $this->actingAs($f['admin'])
            ->delete(route('admin.events.destroy', $created))
            ->assertRedirect(route('admin.events.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('events', ['id' => $created->id]);
    }

    public function test_pii_nik_encryption_quota_enforcement_and_cancel_flow(): void
    {
        $f = $this->createFixtures();
        $f['event']->update(['quota' => 1]);

        // NIK tidak 16 digit ditolak
        $this->actingAs($f['peserta'])
            ->post(route('events.register', $f['event']), ['nik' => '12345'])
            ->assertSessionHasErrors('nik');

        // Registrasi valid -> NIK terenkripsi di database
        $this->actingAs($f['peserta'])
            ->post(route('events.register', $f['event']), ['nik' => '3174012345670001'])
            ->assertSessionHas('success');

        $reg = Registration::firstOrFail();
        $rawNik = DB::table('registrations')->where('id', $reg->id)->value('nik');
        $this->assertNotSame('3174012345670001', $rawNik);
        $this->assertSame('3174012345670001', $reg->nik);
        $this->assertSame('3174********0001', $reg->maskedNik());

        // Peserta terdaftar kini melihat iframe YouTube Live
        $this->actingAs($f['peserta'])
            ->get(route('events.show', $f['event']))
            ->assertOk()
            ->assertSee('https://www.youtube.com/embed/M7lc1UVf-VE');

        // Daftar ganda ditolak
        $this->actingAs($f['peserta'])
            ->post(route('events.register', $f['event']), ['nik' => '3174012345670001'])
            ->assertSessionHas('error');

        // Kuota penuh menolak peserta kedua
        $peserta2 = User::create([
            'name' => 'Peserta Kedua',
            'email' => 'peserta2@test.local',
            'password' => Hash::make('password'),
            'role' => 'peserta',
        ]);
        $this->actingAs($peserta2)
            ->post(route('events.register', $f['event']), ['nik' => '3174012345670002'])
            ->assertSessionHas('error');

        // Pembatalan sebelum hadir membebaskan kuota
        $this->actingAs($f['peserta'])
            ->delete(route('events.unregister', $f['event']))
            ->assertSessionHas('success');
        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_hybrid_live_token_o1_and_async_pdf_certificate_queue(): void
    {
        Storage::fake('local');
        Queue::fake();

        $f = $this->createFixtures();

        $reg = Registration::create([
            'user_id' => $f['peserta']->id,
            'event_id' => $f['event']->id,
            'nik' => '3174012345670001',
            'attended' => false,
            'certificate_status' => 'none',
        ]);

        // Sertifikat ditolak sebelum hadir
        $this->actingAs($f['peserta'])
            ->get(route('events.certificate', $f['event']))
            ->assertRedirect(route('events.show', $f['event']))
            ->assertSessionHas('error');

        // Token salah ditolak
        $this->actingAs($f['peserta'])
            ->post(route('events.attend', $f['event']), ['live_token' => '000000'])
            ->assertSessionHas('error');

        // Verifikasi grace-window O(1) (slot -1 juga diterima)
        $this->assertTrue($f['event']->verifyLiveToken($f['event']->currentLiveToken(-1)));

        // Token aktif diterima & mengirim GenerateCertificatePdfJob ke Queue
        $validToken = $f['event']->currentLiveToken(0);
        $this->actingAs($f['peserta'])
            ->post(route('events.attend', $f['event']), ['live_token' => $validToken])
            ->assertSessionHas('success');

        $reg->refresh();
        $this->assertTrue($reg->attended);
        $this->assertSame('online_token', $reg->attendance_method);
        $this->assertSame('processing', $reg->certificate_status);
        $this->assertNotEmpty($reg->certificate_code);

        Queue::assertPushed(GenerateCertificatePdfJob::class, fn ($job) => $job->registrationId === $reg->id);

        // Tidak boleh batal setelah hadir
        $this->actingAs($f['peserta'])
            ->delete(route('events.unregister', $f['event']))
            ->assertSessionHas('error');

        // Jalankan job secara nyata -> menghasilkan binary PDF valid (%PDF-)
        (new GenerateCertificatePdfJob($reg->id))->handle();
        $reg->refresh();

        $this->assertSame('ready', $reg->certificate_status);
        Storage::disk('local')->assertExists($reg->certificate_path);
        $this->assertStringStartsWith('%PDF-', Storage::disk('local')->get($reg->certificate_path));

        // Download PDF & preview HTML berjalan lancar
        $this->actingAs($f['peserta'])
            ->get(route('events.certificate', $f['event']))
            ->assertOk()
            ->assertSee($reg->certificate_code);

        $this->actingAs($f['peserta'])
            ->get(route('events.certificate.pdf', $f['event']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_youtube_embed_parser_and_livewire_qa_module(): void
    {
        $f = $this->createFixtures();

        // Parser YouTube mendukung watch?v=, youtu.be/, dan live/
        $this->assertSame('https://www.youtube.com/embed/M7lc1UVf-VE', $f['event']->youtubeEmbedUrl());
        $f['event']->webinar_url = 'https://youtu.be/M7lc1UVf-VE';
        $this->assertSame('https://www.youtube.com/embed/M7lc1UVf-VE', $f['event']->youtubeEmbedUrl());
        $f['event']->webinar_url = 'https://www.youtube.com/live/M7lc1UVf-VE?si=abc';
        $this->assertSame('https://www.youtube.com/embed/M7lc1UVf-VE', $f['event']->youtubeEmbedUrl());

        // Peserta yang BELUM terdaftar tidak bisa mengirim pertanyaan
        Livewire::actingAs($f['peserta'])
            ->test(EventQa::class, ['event' => $f['event']])
            ->set('questionText', 'Apakah saya bisa bertanya tanpa mendaftar?')
            ->call('askQuestion');
        $this->assertDatabaseCount('questions', 0);

        // Setelah terdaftar, peserta dapat bertanya lewat Livewire
        Registration::create([
            'user_id' => $f['peserta']->id,
            'event_id' => $f['event']->id,
            'nik' => '3174012345670001',
        ]);

        Livewire::actingAs($f['peserta'])
            ->test(EventQa::class, ['event' => $f['event']])
            ->set('questionText', 'Apakah e-Certificate langsung tersedia setelah presensi?')
            ->call('askQuestion')
            ->assertHasNoErrors();

        $question = Question::firstOrFail();
        $this->assertNull($question->answer);

        // Narasumber menjawab pertanyaan lewat Livewire
        Livewire::actingAs($f['speaker'])
            ->test(EventQa::class, ['event' => $f['event']])
            ->set("replyTexts.{$question->id}", 'Ya, sertifikat langsung diproses melalui Queue PDF.')
            ->call('answerQuestion', $question->id)
            ->assertHasNoErrors();

        $this->assertSame('Ya, sertifikat langsung diproses melalui Queue PDF.', $question->fresh()->answer);
    }

    public function test_database_seeder_populates_demo_data_cleanly(): void
    {
        Storage::fake('local');

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('categories', 4);
        $this->assertDatabaseCount('users', 9);
        $this->assertDatabaseCount('events', 12);
        $this->assertDatabaseCount('questions', 4);

        $demoCert = Registration::where('certificate_code', 'PBKN-2026-0001')->firstOrFail();
        $this->assertSame('ready', $demoCert->certificate_status);
        Storage::disk('local')->assertExists($demoCert->certificate_path);

        $demoSpeaker = User::where('email', 'bambang@portabkn.id')->firstOrFail();
        $this->assertGreaterThanOrEqual(2, $demoSpeaker->speakingEvents()->count());
    }

    public function test_admin_can_crud_categories_and_speakers_dynamically(): void
    {
        $f = $this->createFixtures();

        // Non-admin ditolak masuk halaman kelola kategori & narasumber
        $this->actingAs($f['peserta'])
            ->get(route('admin.categories.index'))
            ->assertRedirect(route('events.index'))
            ->assertSessionHas('error');

        $this->actingAs($f['peserta'])
            ->get(route('admin.speakers.index'))
            ->assertRedirect(route('events.index'))
            ->assertSessionHas('error');

        // 1. Admin tambah kategori baru
        $this->actingAs($f['admin'])
            ->post(route('admin.categories.store'), [
                'name' => 'Workshop Kepegawaian',
                'badge_color' => 'success',
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $newCategory = Category::where('name', 'Workshop Kepegawaian')->firstOrFail();
        $this->assertSame('workshop-kepegawaian', $newCategory->slug);

        // Edit kategori baru
        $this->actingAs($f['admin'])
            ->put(route('admin.categories.update', $newCategory), [
                'name' => 'Workshop ASN Modern',
                'badge_color' => 'info',
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');
        $this->assertSame('Workshop ASN Modern', $newCategory->fresh()->name);

        // Kategori yang sedang dipakai event tidak boleh dihapus
        $this->actingAs($f['admin'])
            ->delete(route('admin.categories.destroy', $f['category']))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $f['category']->id]);

        // 2. Admin tambah narasumber baru
        $this->actingAs($f['admin'])
            ->post(route('admin.speakers.store'), [
                'name' => 'Prof. Rina Kartika',
                'email' => 'rina@portabkn.id',
                'institution' => 'Pusat Kajian ASN',
                'password' => 'password123',
            ])
            ->assertRedirect(route('admin.speakers.index'))
            ->assertSessionHas('success');

        $newSpeaker = User::where('email', 'rina@portabkn.id')->firstOrFail();
        $this->assertSame('narasumber', $newSpeaker->role);

        // Edit narasumber baru tanpa ubah password
        $this->actingAs($f['admin'])
            ->put(route('admin.speakers.update', $newSpeaker), [
                'name' => 'Prof. Dr. Rina Kartika',
                'email' => 'rina@portabkn.id',
                'institution' => 'BKN Regional II',
                'password' => '',
            ])
            ->assertRedirect(route('admin.speakers.index'))
            ->assertSessionHas('success');
        $this->assertSame('Prof. Dr. Rina Kartika', $newSpeaker->fresh()->name);

        // Narasumber yang sedang ditugaskan pada event tidak boleh dihapus
        $this->actingAs($f['admin'])
            ->delete(route('admin.speakers.destroy', $f['speaker']))
            ->assertRedirect(route('admin.speakers.index'))
            ->assertSessionHas('error');

        // 3. Buat Event baru memakai Kategori baru & Narasumber baru
        $this->actingAs($f['admin'])
            ->post(route('admin.events.store'), [
                'title' => 'Workshop Dinamis Baru',
                'category_id' => $newCategory->id,
                'speaker_id' => $newSpeaker->id,
                'description' => 'Event dibuat menggunakan kategori dan narasumber yang baru ditambahkan.',
                'location' => 'Zoom Webinar',
                'event_date' => now()->addDays(14)->format('Y-m-d\TH:i'),
                'quota' => 40,
                'status' => 'open',
            ])
            ->assertRedirect(route('admin.events.index'))
            ->assertSessionHas('success');

        $dynamicEvent = Event::where('title', 'Workshop Dinamis Baru')->firstOrFail();
        $this->assertSame($newCategory->id, $dynamicEvent->category_id);
        $this->assertSame($newSpeaker->id, $dynamicEvent->speaker_id);

        // Hapus event dulu, lalu kategori & narasumber baru bisa dihapus bersih
        $dynamicEvent->delete();

        $this->actingAs($f['admin'])
            ->delete(route('admin.categories.destroy', $newCategory))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $newCategory->id]);

        $this->actingAs($f['admin'])
            ->delete(route('admin.speakers.destroy', $newSpeaker))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $newSpeaker->id]);
    }

    public function test_admin_can_upload_and_clean_up_event_poster_image(): void
    {
        $f = $this->createFixtures();

        // File non-gambar harus ditolak validasi
        $this->actingAs($f['admin'])
            ->post(route('admin.events.store'), [
                'title' => 'Event File Salah',
                'category_id' => $f['category']->id,
                'speaker_id' => $f['speaker']->id,
                'description' => 'Menguji penolakan upload file non-gambar.',
                'location' => 'Zoom Webinar',
                'event_date' => now()->addDays(7)->format('Y-m-d\TH:i'),
                'quota' => 30,
                'status' => 'open',
                'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('image');

        // Upload gambar JPEG valid tersimpan di public/images/uploads/ dan otomatis terhapus saat event dihapus
        $fakeJpg = UploadedFile::fake()->createWithContent(
            'poster.jpg',
            file_get_contents(public_path('images/event-webinar.jpg'))
        );

        $uploadedPath = null;

        try {
            $this->actingAs($f['admin'])
                ->post(route('admin.events.store'), [
                    'title' => 'Event Poster Upload',
                    'category_id' => $f['category']->id,
                    'speaker_id' => $f['speaker']->id,
                    'description' => 'Menguji upload poster langsung dari form admin.',
                    'location' => 'Auditorium BKN',
                    'event_date' => now()->addDays(8)->format('Y-m-d\TH:i'),
                    'quota' => 50,
                    'status' => 'open',
                    'image' => $fakeJpg,
                ])
                ->assertRedirect(route('admin.events.index'))
                ->assertSessionHas('success');

            $event = Event::where('title', 'Event Poster Upload')->firstOrFail();
            $uploadedPath = $event->image_url;

            $this->assertStringStartsWith('images/uploads/', $uploadedPath);
            $this->assertTrue(File::exists(public_path($uploadedPath)));

            $this->get(route('events.show', $event))
                ->assertOk()
                ->assertSee($uploadedPath);

            $this->actingAs($f['admin'])
                ->delete(route('admin.events.destroy', $event))
                ->assertRedirect(route('admin.events.index'));

            $this->assertFalse(File::exists(public_path($uploadedPath)));
        } finally {
            if ($uploadedPath && File::exists(public_path($uploadedPath))) {
                File::delete(public_path($uploadedPath));
            }
        }
    }
}
