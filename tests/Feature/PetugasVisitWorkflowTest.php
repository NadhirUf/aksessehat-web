<?php

namespace Tests\Feature;

use App\Models\Hospital;
use App\Models\Message;
use App\Models\Patient;
use App\Models\PhraseTemplate;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Models\Visit;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetugasVisitWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_petugas_only_sees_visits_from_own_hospital_and_gets_403_for_other_hospitals(): void
    {
        $hospitalA = $this->createHospital('RS Fiktif Alpha');
        $hospitalB = $this->createHospital('RS Fiktif Beta');

        $petugasA = User::factory()->create([
            'role' => 'petugas',
            'hospital_id' => $hospitalA->id,
        ]);

        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patientA = $this->createPatientFor($pendamping, 'Pasien RS Alpha');
        $patientB = $this->createPatientFor($pendamping, 'Pasien RS Beta');

        $visitToday = $this->createVisit($patientA, $hospitalA, Visit::STATUS_TERJADWAL, now()->addHours(2));
        $visitOther = $this->createVisit($patientB, $hospitalB, Visit::STATUS_TERJADWAL, now()->addHours(3));

        $sr = new ServiceRequest(['type' => 'juru_bahasa_isyarat']);
        $sr->visit_id = $visitToday->id;
        $sr->status = ServiceRequest::STATUS_DIMINTA;
        $sr->save();

        $this->actingAs($petugasA)
            ->get(route('petugas.dashboard'))
            ->assertOk()
            ->assertSee('Kunjungan Terjadwal Hari Ini')
            ->assertSee('1')
            ->assertSee('Buka Profil & Layanan')
            ->assertDontSee('&amp;amp;', false);

        $this->actingAs($petugasA)
            ->get(route('petugas.kunjungan.index'))
            ->assertOk()
            ->assertSee('Pasien RS Alpha')
            ->assertSee('Buka Profil & Layanan')
            ->assertDontSee('&amp;amp;', false)
            ->assertDontSee('Pasien RS Beta');

        $this->actingAs($petugasA)
            ->get(route('petugas.kunjungan.index', ['status' => Visit::STATUS_SELESAI]))
            ->assertOk()
            ->assertDontSee('Pasien RS Alpha');

        $this->actingAs($petugasA)
            ->get(route('petugas.kunjungan.show', $visitToday))
            ->assertOk()
            ->assertSee('Pasien RS Alpha')
            ->assertSee('Profil Komunikasi Pasien')
            ->assertSee('Bahasa Isyarat (BISINDO)');

        $this->actingAs($petugasA)
            ->get(route('petugas.kunjungan.show', $visitOther))
            ->assertForbidden();
    }

    public function test_petugas_without_hospital_id_sees_empty_state_without_error(): void
    {
        $hospital = $this->createHospital('RS Fiktif Gamma');
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patient = $this->createPatientFor($pendamping, 'Pasien Tersembunyi');
        $visit = $this->createVisit($patient, $hospital);

        $petugasNoHospital = User::factory()->create([
            'role' => 'petugas',
            'hospital_id' => null,
        ]);

        $this->actingAs($petugasNoHospital)
            ->get(route('petugas.dashboard'))
            ->assertOk()
            ->assertSee('belum terhubung ke rumah sakit');

        $this->actingAs($petugasNoHospital)
            ->get(route('petugas.kunjungan.index'))
            ->assertOk()
            ->assertSee('Akun Anda belum terhubung ke rumah sakit')
            ->assertDontSee('Pasien Tersembunyi');

        $this->actingAs($petugasNoHospital)
            ->get(route('petugas.kunjungan.show', $visit))
            ->assertForbidden();
    }

    public function test_service_request_status_transitions_must_be_sequential_and_cannot_skip_reverse_or_change_cancelled(): void
    {
        $hospital = $this->createHospital('RS Fiktif Transisi');
        $petugas = User::factory()->create([
            'role' => 'petugas',
            'hospital_id' => $hospital->id,
        ]);
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patient = $this->createPatientFor($pendamping, 'Pasien Transisi');
        $visit = $this->createVisit($patient, $hospital);

        $sr = new ServiceRequest(['type' => 'juru_bahasa_isyarat']);
        $sr->visit_id = $visit->id;
        $sr->status = ServiceRequest::STATUS_DIMINTA;
        $sr->save();

        // Tidak boleh loncat diminta -> selesai
        $this->actingAs($petugas)
            ->patch(route('petugas.layanan.action', $sr), ['action' => 'selesaikan'])
            ->assertForbidden();
        $this->assertSame(ServiceRequest::STATUS_DIMINTA, $sr->fresh()->status);

        // diminta -> diproses (input status bebas diabaikan)
        $this->actingAs($petugas)
            ->patch(route('petugas.layanan.action', $sr), [
                'action' => 'proses',
                'status' => ServiceRequest::STATUS_SELESAI,
            ])
            ->assertRedirect(route('petugas.kunjungan.show', $visit));
        $sr->refresh();
        $this->assertSame(ServiceRequest::STATUS_DIPROSES, $sr->status);
        $this->assertSame($petugas->id, $sr->handled_by);

        // Tidak boleh mundur/mengulang proses dari diproses
        $this->actingAs($petugas)
            ->patch(route('petugas.layanan.action', $sr), ['action' => 'proses'])
            ->assertForbidden();

        // diproses -> selesai
        $this->actingAs($petugas)
            ->patch(route('petugas.layanan.action', $sr), ['action' => 'selesaikan'])
            ->assertRedirect(route('petugas.kunjungan.show', $visit));
        $this->assertSame(ServiceRequest::STATUS_SELESAI, $sr->fresh()->status);

        // Tidak boleh mundur dari selesai
        $this->actingAs($petugas)
            ->patch(route('petugas.layanan.action', $sr), ['action' => 'proses'])
            ->assertForbidden();

        // Permintaan berstatus dibatalkan tidak boleh diubah
        $cancelled = new ServiceRequest(['type' => 'kursi_roda']);
        $cancelled->visit_id = $visit->id;
        $cancelled->status = ServiceRequest::STATUS_DIBATALKAN;
        $cancelled->save();

        $this->actingAs($petugas)
            ->patch(route('petugas.layanan.action', $cancelled), ['action' => 'proses'])
            ->assertForbidden();
        $this->actingAs($petugas)
            ->patch(route('petugas.layanan.action', $cancelled), ['action' => 'selesaikan'])
            ->assertForbidden();
        $this->assertSame(ServiceRequest::STATUS_DIBATALKAN, $cancelled->fresh()->status);
    }

    public function test_petugas_can_complete_scheduled_visit_but_not_cancelled_visit(): void
    {
        $hospital = $this->createHospital('RS Fiktif Selesai');
        $petugas = User::factory()->create([
            'role' => 'petugas',
            'hospital_id' => $hospital->id,
        ]);
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patient = $this->createPatientFor($pendamping, 'Pasien Selesai');

        $scheduledVisit = $this->createVisit($patient, $hospital, Visit::STATUS_TERJADWAL);
        $cancelledVisit = $this->createVisit($patient, $hospital, Visit::STATUS_DIBATALKAN);

        $this->actingAs($petugas)
            ->patch(route('petugas.kunjungan.complete', $scheduledVisit))
            ->assertRedirect(route('petugas.kunjungan.show', $scheduledVisit));
        $this->assertSame(Visit::STATUS_SELESAI, $scheduledVisit->fresh()->status);

        $this->actingAs($petugas)
            ->patch(route('petugas.kunjungan.complete', $cancelledVisit))
            ->assertForbidden();
        $this->assertSame(Visit::STATUS_DIBATALKAN, $cancelledVisit->fresh()->status);
    }

    public function test_petugas_can_send_text_and_quick_phrase_messages_and_sender_cannot_be_spoofed(): void
    {
        $hospital = $this->createHospital('RS Fiktif Pesan');
        $petugas = User::factory()->create([
            'role' => 'petugas',
            'hospital_id' => $hospital->id,
        ]);
        $impersonatedUser = User::factory()->create(['role' => 'admin']);
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patient = $this->createPatientFor($pendamping, 'Pasien Pesan');
        $visit = $this->createVisit($patient, $hospital);

        $phrase = PhraseTemplate::create([
            'category' => 'umum',
            'text' => 'Silakan menuju ruang periksa nomor 2.',
            'is_active' => true,
        ]);

        // Kirim pesan teks biasa dengan mencoba memaksa user_id lain
        $this->actingAs($petugas)
            ->post(route('petugas.kunjungan.pesan.store', $visit), [
                'body' => 'Dokter siap menerima Anda.',
                'user_id' => $impersonatedUser->id,
            ])
            ->assertRedirect(route('petugas.kunjungan.show', $visit));

        // Kirim frasa cepat tanpa mengisi body manual
        $this->actingAs($petugas)
            ->post(route('petugas.kunjungan.pesan.store', $visit), [
                'phrase_template_id' => $phrase->id,
                'user_id' => $impersonatedUser->id,
            ])
            ->assertRedirect(route('petugas.kunjungan.show', $visit));

        $messages = Message::where('visit_id', $visit->id)->orderBy('id')->get();
        $this->assertCount(2, $messages);
        $this->assertSame($petugas->id, $messages[0]->user_id);
        $this->assertSame('Dokter siap menerima Anda.', $messages[0]->body);
        $this->assertSame($petugas->id, $messages[1]->user_id);
        $this->assertSame($phrase->id, $messages[1]->phrase_template_id);
        $this->assertSame('Silakan menuju ruang periksa nomor 2.', $messages[1]->body);
    }

    public function test_pendamping_and_admin_receive_403_on_petugas_routes(): void
    {
        $hospital = $this->createHospital('RS Fiktif Proteksi');
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $admin = User::factory()->create(['role' => 'admin']);
        $patient = $this->createPatientFor($pendamping, 'Pasien Proteksi');
        $visit = $this->createVisit($patient, $hospital);

        $sr = new ServiceRequest(['type' => 'kursi_roda']);
        $sr->visit_id = $visit->id;
        $sr->status = ServiceRequest::STATUS_DIMINTA;
        $sr->save();

        foreach ([$pendamping, $admin] as $user) {
            $this->actingAs($user)->get(route('petugas.kunjungan.index'))->assertForbidden();
            $this->actingAs($user)->get(route('petugas.kunjungan.show', $visit))->assertForbidden();
            $this->actingAs($user)->patch(route('petugas.kunjungan.complete', $visit))->assertForbidden();
            $this->actingAs($user)->patch(route('petugas.layanan.action', $sr), ['action' => 'proses'])->assertForbidden();
            $this->actingAs($user)->post(route('petugas.kunjungan.pesan.store', $visit), ['body' => 'Tes'])->assertForbidden();
        }
    }

    public function test_database_seeder_is_idempotent_when_run_twice(): void
    {
        $this->seed(DatabaseSeeder::class);
        $firstCounts = [
            'hospitals' => Hospital::count(),
            'users' => User::count(),
            'patients' => Patient::count(),
            'visits' => Visit::count(),
            'service_requests' => ServiceRequest::count(),
            'phrases' => PhraseTemplate::count(),
        ];

        $this->seed(DatabaseSeeder::class);

        $this->assertSame($firstCounts['hospitals'], Hospital::count());
        $this->assertSame($firstCounts['users'], User::count());
        $this->assertSame($firstCounts['patients'], Patient::count());
        $this->assertSame($firstCounts['visits'], Visit::count());
        $this->assertSame($firstCounts['service_requests'], ServiceRequest::count());
        $this->assertSame($firstCounts['phrases'], PhraseTemplate::count());

        $petugas = User::where('email', 'petugas@aksessehat.test')->firstOrFail();
        $firstHospital = Hospital::orderBy('id')->firstOrFail();
        $this->assertSame($firstHospital->id, $petugas->hospital_id);
        $this->assertSame(2, Visit::where('hospital_id', $firstHospital->id)->count());
        $this->assertSame(1, Visit::where('hospital_id', '!=', $firstHospital->id)->count());
    }

    private function createHospital(string $name): Hospital
    {
        return Hospital::create([
            'name' => $name,
            'address' => 'Jl. Fiktif No. 20',
            'city' => 'Semarang',
        ]);
    }

    private function createPatientFor(User $pendamping, string $name): Patient
    {
        $patient = new Patient([
            'name' => $name,
            'birth_date' => '1991-06-20',
        ]);
        $patient->created_by = $pendamping->id;
        $patient->save();

        $patient->caregivers()->syncWithoutDetaching([$pendamping->id]);

        $patient->communicationProfile()->create([
            'disability_types' => ['tuli'],
            'preferred_methods' => ['bisindo', 'tulisan'],
            'needs_interpreter' => true,
            'needs_companion' => false,
            'notes' => 'Catatan fiktif pasien.',
        ]);

        return $patient;
    }

    private function createVisit(
        Patient $patient,
        Hospital $hospital,
        string $status = Visit::STATUS_TERJADWAL,
        ?\Illuminate\Support\Carbon $scheduledAt = null
    ): Visit {
        $visit = new Visit([
            'hospital_id' => $hospital->id,
            'department' => 'Poli THT',
            'scheduled_at' => $scheduledAt ?? now()->addDay(),
            'notes' => 'Catatan kunjungan fiktif.',
        ]);
        $visit->patient_id = $patient->id;
        $visit->status = $status;
        $visit->save();

        return $visit;
    }
}
