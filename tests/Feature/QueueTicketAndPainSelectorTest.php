<?php

namespace Tests\Feature;

use App\Models\Hospital;
use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QueueTicketAndPainSelectorTest extends TestCase
{
    use RefreshDatabase;

    public function test_visit_automatically_generates_booking_code_qr_token_and_sequential_queue_number(): void
    {
        $hospital = $this->createHospital('RS Antrean Otomatis');
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patient = $this->createPatient($pendamping, 'Budi Antrean');

        $scheduledAt = now()->addDay()->setTime(9, 0);

        $visit1 = $this->createVisit($patient, $hospital, $scheduledAt);
        $visit2 = $this->createVisit($patient, $hospital, $scheduledAt->copy()->addMinutes(30));

        $this->assertNotEmpty($visit1->booking_code);
        $this->assertNotEmpty($visit1->qr_token);
        $this->assertSame(1, $visit1->queue_number);
        $this->assertSame(2, $visit2->queue_number);
        $this->assertSame(Visit::QUEUE_MENUNGGU_CHECKIN, $visit1->queue_status);
    }

    public function test_qr_ticket_and_room_guide_are_accessible_via_google_scan_with_privacy_masking_for_guests(): void
    {
        $hospital = $this->createHospital('RS Scan Publik');
        $hospital->facilities()->create(['name' => 'Juru bahasa isyarat tersedia', 'is_available' => true]);

        $pendamping = User::factory()->create(['name' => 'Siti Pendamping', 'role' => 'pendamping']);
        $pasienUser = User::factory()->create(['name' => 'Yoda Adyuta', 'role' => 'pasien']);
        $patient = $this->createPatient($pendamping, 'Yoda Adyuta', $pasienUser);

        $visit = $this->createVisit($patient, $hospital, now()->addDay()->setTime(8, 0), [
            'department' => 'Klinik Kulit dan Kelamin',
            'doctor_name' => 'dr. Prasetyadi Mawardi, Sp.KK',
            'room_name' => 'Ruang Klinik Kulit 2',
            'guarantor' => 'BPJS Kesehatan',
            'companion_staff_name' => 'Petugas Rina (JBI)',
        ]);

        // Tamu dari Google Scan melihat kode booking, nomor antrian, dokter, ruangan, namun nama disamarkan
        $guestTicket = $this->get(route('ticket.show', $visit->qr_token));
        $guestTicket->assertOk()
            ->assertSee($visit->booking_code)
            ->assertSee('No. Antrian: 1')
            ->assertSee('dr. Prasetyadi Mawardi, Sp.KK')
            ->assertSee('Ruang Klinik Kulit 2')
            ->assertSee('BPJS Kesehatan')
            ->assertSee('Petugas Rina (JBI)')
            ->assertSee('<svg ', false)
            ->assertDontSee('Yoda Adyuta');

        // Halaman panduan menemui dokter & ruangan
        $this->get(route('ticket.guide', $visit->qr_token))
            ->assertOk()
            ->assertSee('Panduan Menuju Dokter &amp; Ruangan', false)
            ->assertSee('Ruang Klinik Kulit 2')
            ->assertSee('dr. Prasetyadi Mawardi, Sp.KK')
            ->assertSee('Petugas Rina (JBI)')
            ->assertSee('Juru bahasa isyarat tersedia: Tersedia');

        // Pasien pemilik tiket melihat nama lengkapnya
        $this->actingAs($pasienUser)
            ->get(route('ticket.show', $visit->qr_token))
            ->assertOk()
            ->assertSee('Yoda Adyuta')
            ->assertSee('Keluarga: Siti Pendamping');
    }

    public function test_petugas_can_manage_queue_status_room_doctor_and_queue_board_reflects_call(): void
    {
        $hospitalA = $this->createHospital('RS Utama Antrean');
        $hospitalB = $this->createHospital('RS Lain Ditolak');
        $petugasA = User::factory()->create(['role' => 'petugas', 'hospital_id' => $hospitalA->id]);
        $petugasB = User::factory()->create(['role' => 'petugas', 'hospital_id' => $hospitalB->id]);
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $pasienUser = User::factory()->create(['role' => 'pasien']);
        $patient = $this->createPatient($pendamping, 'Ani Pasien', $pasienUser);

        $visit = $this->createVisit($patient, $hospitalA, now()->addDay()->setTime(9, 30));

        // Petugas bisa cari lewat kode booking
        $this->actingAs($petugasA)
            ->get(route('petugas.kunjungan.lookup', ['kode' => $visit->booking_code]))
            ->assertRedirect(route('petugas.kunjungan.show', $visit));

        // Petugas mengonfirmasi check-in, mengisi ruangan, dokter, pendamping RS, dan memanggil pasien
        $this->actingAs($petugasA)
            ->patch(route('petugas.kunjungan.queue', $visit), [
                'queue_status' => Visit::QUEUE_DIPANGGIL,
                'room_name' => 'Ruang Poli THT 3',
                'doctor_name' => 'dr. Hendra, Sp.THT-KL',
                'companion_staff_name' => 'Petugas Bagus (JBI)',
            ])
            ->assertRedirect(route('petugas.kunjungan.show', $visit));

        $visit->refresh();
        $this->assertSame(Visit::QUEUE_DIPANGGIL, $visit->queue_status);
        $this->assertSame('Ruang Poli THT 3', $visit->room_name);
        $this->assertSame('dr. Hendra, Sp.THT-KL', $visit->doctor_name);
        $this->assertSame('Petugas Bagus (JBI)', $visit->companion_staff_name);
        $this->assertNotNull($visit->called_at);

        // Layar Antrean Visual RS menampilkan panggilan visual tanpa suara
        $this->get(route('queue.board', $hospitalA))
            ->assertOk()
            ->assertSee('Sedang Dipanggil ke Ruangan')
            ->assertSee($visit->booking_code)
            ->assertSee('Ruang Poli THT 3')
            ->assertSee('dr. Hendra, Sp.THT-KL');

        // Dashboard Pasien juga menampilkan panggilan ruangan & pemilih rasa sakit
        $this->actingAs($pasienUser)
            ->get(route('pasien.dashboard'))
            ->assertOk()
            ->assertSee('Giliran Anda Dipanggil')
            ->assertSee('Ruang Poli THT 3')
            ->assertSee('Laporkan Rasa Sakit / Keluhan ke Dokter')
            ->assertSee('Saya Sudah Tiba di RS');

        // Petugas RS lain, pendamping, dan pasien ditolak mengubah status antrian (403)
        foreach ([$petugasB, $pendamping, $pasienUser] as $unauthorized) {
            $this->actingAs($unauthorized)
                ->patch(route('petugas.kunjungan.queue', $visit), [
                    'queue_status' => Visit::QUEUE_DIPERIKSA,
                ])
                ->assertForbidden();
        }
    }

    private function createHospital(string $name): Hospital
    {
        return Hospital::create([
            'name' => $name,
            'address' => 'Jl. Fiktif No. 1',
            'city' => 'Surakarta',
        ]);
    }

    private function createPatient(User $pendamping, string $name, ?User $pasienUser = null): Patient
    {
        $patient = new Patient(['name' => $name, 'birth_date' => '1995-05-17']);
        $patient->created_by = $pendamping->id;
        $patient->user_id = $pasienUser?->id;
        $patient->save();
        $patient->caregivers()->attach($pendamping->id);
        $patient->communicationProfile()->create([
            'disability_types' => ['tuli'],
            'preferred_methods' => ['bisindo', 'teks_besar'],
            'needs_interpreter' => true,
            'needs_companion' => true,
            'notes' => 'Catatan fiktif.',
        ]);

        return $patient;
    }

    /**
     * @param array<string, mixed> $extra
     */
    private function createVisit(Patient $patient, Hospital $hospital, \Illuminate\Support\Carbon $scheduledAt, array $extra = []): Visit
    {
        $visit = new Visit([
            'hospital_id' => $hospital->id,
            'department' => $extra['department'] ?? 'Poli THT',
            'doctor_name' => $extra['doctor_name'] ?? null,
            'room_name' => $extra['room_name'] ?? null,
            'guarantor' => $extra['guarantor'] ?? 'BPJS Kesehatan',
            'scheduled_at' => $scheduledAt,
            'notes' => 'Catatan fiktif.',
        ]);
        $visit->patient_id = $patient->id;
        $visit->status = Visit::STATUS_TERJADWAL;
        $visit->companion_staff_name = $extra['companion_staff_name'] ?? null;
        $visit->save();

        return $visit;
    }
}
