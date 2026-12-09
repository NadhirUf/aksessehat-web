<?php

namespace Tests\Feature;

use App\Models\Hospital;
use App\Models\Message;
use App\Models\Patient;
use App\Models\PhraseTemplate;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PendampingMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_pendamping_can_send_text_and_quick_phrase_messages_on_own_visit(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patient = $this->createPatientFor($pendamping, 'Pasien Pesan A');
        $hospital = $this->createHospital('RS Fiktif Pesan A');
        $visit = $this->createVisit($patient, $hospital);

        $phrase = PhraseTemplate::create([
            'category' => 'bantuan',
            'text' => 'Saya membutuhkan juru bahasa isyarat.',
            'is_active' => true,
        ]);

        // Kirim pesan teks
        $this->actingAs($pendamping)
            ->post(route('pendamping.kunjungan.pesan.store', $visit), [
                'body' => 'Kami sudah tiba di ruang tunggu.',
            ])
            ->assertRedirect(route('pendamping.kunjungan.show', $visit));

        // Kirim frasa cepat
        $this->actingAs($pendamping)
            ->post(route('pendamping.kunjungan.pesan.store', $visit), [
                'phrase_template_id' => $phrase->id,
            ])
            ->assertRedirect(route('pendamping.kunjungan.show', $visit));

        // Pesan kosong ditolak dengan pesan bahasa Indonesia
        $this->actingAs($pendamping)
            ->from(route('pendamping.kunjungan.show', $visit))
            ->post(route('pendamping.kunjungan.pesan.store', $visit), [
                'body' => '',
            ])
            ->assertRedirect(route('pendamping.kunjungan.show', $visit))
            ->assertSessionHasErrors([
                'body' => 'Tulis isi pesan atau pilih frasa cepat terlebih dahulu.',
            ]);

        $messages = Message::where('visit_id', $visit->id)->orderBy('id')->get();
        $this->assertCount(2, $messages);
        $this->assertSame('Kami sudah tiba di ruang tunggu.', $messages[0]->body);
        $this->assertSame($phrase->id, $messages[1]->phrase_template_id);
        $this->assertSame('Saya membutuhkan juru bahasa isyarat.', $messages[1]->body);

        $this->actingAs($pendamping)
            ->get(route('pendamping.kunjungan.show', $visit))
            ->assertOk()
            ->assertSee('Kami sudah tiba di ruang tunggu.')
            ->assertSee('Saya membutuhkan juru bahasa isyarat.')
            ->assertSee('Anda');
    }

    public function test_pendamping_a_cannot_read_or_send_messages_on_pendamping_b_visit(): void
    {
        $pendampingA = User::factory()->create(['role' => 'pendamping']);
        $pendampingB = User::factory()->create(['role' => 'pendamping']);
        $patientB = $this->createPatientFor($pendampingB, 'Pasien B');
        $hospital = $this->createHospital('RS Fiktif B');
        $visitB = $this->createVisit($patientB, $hospital);

        Message::createForVisit($visitB, $pendampingB, null, 'Pesan rahasia pendamping B.');

        $this->actingAs($pendampingA)
            ->get(route('pendamping.kunjungan.show', $visitB))
            ->assertForbidden()
            ->assertDontSee('Pesan rahasia pendamping B.');

        $this->actingAs($pendampingA)
            ->post(route('pendamping.kunjungan.pesan.store', $visitB), [
                'body' => 'Pesan penyusup.',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('messages', [
            'visit_id' => $visitB->id,
            'body' => 'Pesan penyusup.',
        ]);
    }

    public function test_sender_and_visit_cannot_be_spoofed_via_request_input(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $otherUser = User::factory()->create(['role' => 'petugas']);
        $patient = $this->createPatientFor($pendamping, 'Pasien Aman');
        $hospital = $this->createHospital('RS Fiktif Aman');
        $visit = $this->createVisit($patient, $hospital);
        $otherVisit = $this->createVisit($patient, $hospital);

        $this->actingAs($pendamping)
            ->post(route('pendamping.kunjungan.pesan.store', $visit), [
                'body' => 'Pesan asli pendamping.',
                'user_id' => $otherUser->id,
                'visit_id' => $otherVisit->id,
                'role' => 'petugas',
            ])
            ->assertRedirect(route('pendamping.kunjungan.show', $visit));

        $message = Message::where('visit_id', $visit->id)->first();
        $this->assertNotNull($message);
        $this->assertSame($pendamping->id, $message->user_id);
        $this->assertSame($visit->id, $message->visit_id);
        $this->assertDatabaseCount('messages', 1);
    }

    public function test_messages_are_rejected_for_completed_or_cancelled_visits(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patient = $this->createPatientFor($pendamping, 'Pasien Selesai');
        $hospital = $this->createHospital('RS Fiktif Status');

        $completedVisit = $this->createVisit($patient, $hospital, Visit::STATUS_SELESAI);
        $cancelledVisit = $this->createVisit($patient, $hospital, Visit::STATUS_DIBATALKAN);

        Message::createForVisit($completedVisit, $pendamping, null, 'Riwayat sebelum selesai.');

        $this->actingAs($pendamping)
            ->get(route('pendamping.kunjungan.show', $completedVisit))
            ->assertOk()
            ->assertSee('Riwayat sebelum selesai.')
            ->assertSee('Pesan tidak dapat dikirim karena kunjungan sudah selesai atau dibatalkan.')
            ->assertDontSee('Kirim Pesan');

        $this->actingAs($pendamping)
            ->post(route('pendamping.kunjungan.pesan.store', $completedVisit), [
                'body' => 'Coba kirim ke selesai.',
            ])
            ->assertForbidden();

        $this->actingAs($pendamping)
            ->post(route('pendamping.kunjungan.pesan.store', $cancelledVisit), [
                'body' => 'Coba kirim ke batal.',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('messages', 1);
    }

    public function test_two_way_conversation_between_petugas_and_pendamping(): void
    {
        $hospital = $this->createHospital('RS Fiktif Dua Arah');
        $petugas = User::factory()->create([
            'role' => 'petugas',
            'name' => 'Petugas Rina',
            'hospital_id' => $hospital->id,
        ]);
        $pendamping = User::factory()->create([
            'role' => 'pendamping',
            'name' => 'Pendamping Budi',
        ]);
        $patient = $this->createPatientFor($pendamping, 'Pasien Dua Arah');
        $visit = $this->createVisit($patient, $hospital);

        // Petugas mengirim pesan
        $this->actingAs($petugas)
            ->post(route('petugas.kunjungan.pesan.store', $visit), [
                'body' => 'Silakan menuju loket 3.',
            ])
            ->assertRedirect(route('petugas.kunjungan.show', $visit));

        // Pesan petugas tampil di halaman pendamping dengan penanda Petugas
        $this->actingAs($pendamping)
            ->get(route('pendamping.kunjungan.show', $visit))
            ->assertOk()
            ->assertSee('Silakan menuju loket 3.')
            ->assertSee('Petugas — Petugas Rina');

        // Pendamping membalas
        $this->actingAs($pendamping)
            ->post(route('pendamping.kunjungan.pesan.store', $visit), [
                'body' => 'Baik, kami segera ke loket 3.',
            ])
            ->assertRedirect(route('pendamping.kunjungan.show', $visit));

        // Balasan pendamping tampil di halaman petugas
        $this->actingAs($petugas)
            ->get(route('petugas.kunjungan.show', $visit))
            ->assertOk()
            ->assertSee('Baik, kami segera ke loket 3.')
            ->assertSee('Pendamping Budi');
    }

    public function test_admin_and_petugas_receive_403_on_pendamping_message_route(): void
    {
        $hospital = $this->createHospital('RS Fiktif Larang');
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patient = $this->createPatientFor($pendamping, 'Pasien Terlindung');
        $visit = $this->createVisit($patient, $hospital);

        $admin = User::factory()->create(['role' => 'admin']);
        $petugas = User::factory()->create([
            'role' => 'petugas',
            'hospital_id' => $hospital->id,
        ]);

        foreach ([$admin, $petugas] as $user) {
            $this->actingAs($user)
                ->post(route('pendamping.kunjungan.pesan.store', $visit), [
                    'body' => 'Akses tidak sah.',
                ])
                ->assertForbidden();
        }
    }

    private function createHospital(string $name): Hospital
    {
        return Hospital::create([
            'name' => $name,
            'address' => 'Jl. Fiktif No. 30',
            'city' => 'Yogyakarta',
        ]);
    }

    private function createPatientFor(User $pendamping, string $name): Patient
    {
        $patient = new Patient([
            'name' => $name,
            'birth_date' => '1990-05-10',
        ]);
        $patient->created_by = $pendamping->id;
        $patient->save();

        $patient->caregivers()->syncWithoutDetaching([$pendamping->id]);

        return $patient;
    }

    private function createVisit(
        Patient $patient,
        Hospital $hospital,
        string $status = Visit::STATUS_TERJADWAL
    ): Visit {
        $visit = new Visit([
            'hospital_id' => $hospital->id,
            'department' => 'Poli Umum',
            'scheduled_at' => now()->addDay(),
            'notes' => 'Catatan fiktif.',
        ]);
        $visit->patient_id = $patient->id;
        $visit->status = $status;
        $visit->save();

        return $visit;
    }
}
