<?php

namespace Tests\Feature;

use App\Models\Hospital;
use App\Models\Patient;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PendampingVisitAndServiceRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_pendamping_can_create_view_update_and_cancel_visit_for_own_patient(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patient = $this->createPatientFor($pendamping, 'Rina Fiktif');
        $hospital = $this->createHospital('RS Fiktif Utama');

        $this->actingAs($pendamping)
            ->get(route('pendamping.kunjungan.create'))
            ->assertOk()
            ->assertSee('Rina Fiktif');

        $scheduled = now()->addDays(2)->format('Y-m-d\TH:i');

        $createResponse = $this->actingAs($pendamping)->post(route('pendamping.kunjungan.store'), [
            'patient_id' => $patient->id,
            'hospital_id' => $hospital->id,
            'department' => 'Poli THT',
            'scheduled_at' => $scheduled,
            'notes' => 'Butuh komunikasi tulisan.',
            'status' => Visit::STATUS_SELESAI, // Harus diabaikan, status awal wajib terjadwal
        ]);

        $visit = Visit::where('patient_id', $patient->id)->first();
        $this->assertNotNull($visit);
        $createResponse->assertRedirect(route('pendamping.kunjungan.show', $visit));

        $this->assertSame(Visit::STATUS_TERJADWAL, $visit->status);
        $this->assertSame('Poli THT', $visit->department);
        $this->assertSame('Butuh komunikasi tulisan.', $visit->notes);

        $this->actingAs($pendamping)
            ->get(route('pendamping.kunjungan.index'))
            ->assertOk()
            ->assertSee('Rina Fiktif')
            ->assertSee('RS Fiktif Utama');

        $this->actingAs($pendamping)
            ->get(route('pendamping.kunjungan.show', $visit))
            ->assertOk()
            ->assertSee('Poli THT');

        $newScheduled = now()->addDays(5)->format('Y-m-d\TH:i');

        $updateResponse = $this->actingAs($pendamping)->put(route('pendamping.kunjungan.update', $visit), [
            'patient_id' => $patient->id,
            'hospital_id' => $hospital->id,
            'department' => 'Poli Umum',
            'scheduled_at' => $newScheduled,
            'notes' => 'Jadwal digeser.',
            'status' => Visit::STATUS_SELESAI, // Harus diabaikan
        ]);

        $updateResponse->assertRedirect(route('pendamping.kunjungan.show', $visit));
        $visit->refresh();
        $this->assertSame('Poli Umum', $visit->department);
        $this->assertSame(Visit::STATUS_TERJADWAL, $visit->status);

        $cancelResponse = $this->actingAs($pendamping)->patch(route('pendamping.kunjungan.cancel', $visit));
        $cancelResponse->assertRedirect(route('pendamping.kunjungan.show', $visit));
        $this->assertSame(Visit::STATUS_DIBATALKAN, $visit->fresh()->status);

        // Kunjungan yang sudah selesai tidak boleh diubah atau dibatalkan
        $completedVisit = $this->createVisitFor($patient, $hospital, Visit::STATUS_SELESAI);
        $this->actingAs($pendamping)->get(route('pendamping.kunjungan.edit', $completedVisit))->assertForbidden();
        $this->actingAs($pendamping)->patch(route('pendamping.kunjungan.cancel', $completedVisit))->assertForbidden();
    }

    public function test_pendamping_cannot_create_visit_for_another_pendampings_patient(): void
    {
        $pendampingA = User::factory()->create(['role' => 'pendamping']);
        $pendampingB = User::factory()->create(['role' => 'pendamping']);
        $patientB = $this->createPatientFor($pendampingB, 'Pasien Milik B');
        $hospital = $this->createHospital('RS Fiktif Kedua');

        $response = $this->actingAs($pendampingA)
            ->from(route('pendamping.kunjungan.create'))
            ->post(route('pendamping.kunjungan.store'), [
                'patient_id' => $patientB->id,
                'hospital_id' => $hospital->id,
                'department' => 'Poli Umum',
                'scheduled_at' => now()->addDay()->format('Y-m-d\TH:i'),
                'notes' => 'Coba buat kunjungan.',
            ]);

        $response->assertRedirect(route('pendamping.kunjungan.create'));
        $response->assertSessionHasErrors([
            'patient_id' => 'Pasien yang dipilih bukan pasien milik Anda.',
        ]);
        $this->assertDatabaseCount('visits', 0);
    }

    public function test_pendamping_a_cannot_view_update_or_cancel_visit_of_pendamping_b(): void
    {
        $pendampingA = User::factory()->create(['role' => 'pendamping']);
        $pendampingB = User::factory()->create(['role' => 'pendamping']);

        $patientA = $this->createPatientFor($pendampingA, 'Pasien A');
        $patientB = $this->createPatientFor($pendampingB, 'Pasien B');
        $hospital = $this->createHospital('RS Fiktif Ketiga');

        $visitB = $this->createVisitFor($patientB, $hospital);

        $this->actingAs($pendampingA)
            ->get(route('pendamping.kunjungan.index'))
            ->assertOk()
            ->assertDontSee('Pasien B');

        $this->actingAs($pendampingA)
            ->get(route('pendamping.kunjungan.show', $visitB))
            ->assertForbidden();

        $this->actingAs($pendampingA)
            ->get(route('pendamping.kunjungan.edit', $visitB))
            ->assertForbidden();

        $this->actingAs($pendampingA)
            ->put(route('pendamping.kunjungan.update', $visitB), [
                'patient_id' => $patientA->id,
                'hospital_id' => $hospital->id,
                'department' => 'Poli Diubah',
                'scheduled_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
            ])
            ->assertForbidden();

        $this->actingAs($pendampingA)
            ->patch(route('pendamping.kunjungan.cancel', $visitB))
            ->assertForbidden();

        $this->assertSame(Visit::STATUS_TERJADWAL, $visitB->fresh()->status);
    }

    public function test_pendamping_can_request_and_cancel_service_request_but_cannot_force_status(): void
    {
        $pendampingA = User::factory()->create(['role' => 'pendamping']);
        $pendampingB = User::factory()->create(['role' => 'pendamping']);
        $hospital = $this->createHospital('RS Fiktif Layanan');

        $patientA = $this->createPatientFor($pendampingA, 'Pasien Layanan A');
        $patientB = $this->createPatientFor($pendampingB, 'Pasien Layanan B');

        $visitA = $this->createVisitFor($patientA, $hospital);
        $visitB = $this->createVisitFor($patientB, $hospital);

        $createResponse = $this->actingAs($pendampingA)->post(route('pendamping.kunjungan.layanan.store', $visitA), [
            'type' => 'juru_bahasa_isyarat',
            'notes' => 'Mohon bantuan dari lobi.',
            'status' => ServiceRequest::STATUS_SELESAI, // Harus diabaikan
        ]);

        $createResponse->assertRedirect(route('pendamping.kunjungan.show', $visitA));
        $serviceRequest = ServiceRequest::where('visit_id', $visitA->id)->first();
        $this->assertNotNull($serviceRequest);
        $this->assertSame('juru_bahasa_isyarat', $serviceRequest->type);
        $this->assertSame(ServiceRequest::STATUS_DIMINTA, $serviceRequest->status);

        // Pendamping A bisa membatalkan saat status masih diminta
        $this->actingAs($pendampingA)
            ->patch(route('pendamping.layanan.cancel', $serviceRequest))
            ->assertRedirect(route('pendamping.kunjungan.show', $visitA));
        $this->assertSame(ServiceRequest::STATUS_DIBATALKAN, $serviceRequest->fresh()->status);

        // Tidak bisa membatalkan jika status sudah diproses
        $inProgressRequest = new ServiceRequest([
            'type' => 'kursi_roda',
            'notes' => 'Dipakai dari pintu depan.',
        ]);
        $inProgressRequest->visit_id = $visitA->id;
        $inProgressRequest->status = ServiceRequest::STATUS_DIPROSES;
        $inProgressRequest->save();

        $this->actingAs($pendampingA)
            ->patch(route('pendamping.layanan.cancel', $inProgressRequest))
            ->assertForbidden();
        $this->assertSame(ServiceRequest::STATUS_DIPROSES, $inProgressRequest->fresh()->status);

        // Pendamping A tidak bisa mengajukan atau membatalkan permintaan untuk kunjungan Pendamping B
        $this->actingAs($pendampingA)
            ->post(route('pendamping.kunjungan.layanan.store', $visitB), [
                'type' => 'kursi_roda',
            ])
            ->assertForbidden();

        $requestB = new ServiceRequest(['type' => 'teks_besar']);
        $requestB->visit_id = $visitB->id;
        $requestB->status = ServiceRequest::STATUS_DIMINTA;
        $requestB->save();

        $this->actingAs($pendampingA)
            ->patch(route('pendamping.layanan.cancel', $requestB))
            ->assertForbidden();
        $this->assertSame(ServiceRequest::STATUS_DIMINTA, $requestB->fresh()->status);
    }

    public function test_visit_scheduled_in_the_past_is_rejected(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patient = $this->createPatientFor($pendamping, 'Pasien Jadwal');
        $hospital = $this->createHospital('RS Fiktif Jadwal');

        $response = $this->actingAs($pendamping)
            ->from(route('pendamping.kunjungan.create'))
            ->post(route('pendamping.kunjungan.store'), [
                'patient_id' => $patient->id,
                'hospital_id' => $hospital->id,
                'department' => 'Poli Gigi',
                'scheduled_at' => now()->subHour()->format('Y-m-d\TH:i'),
            ]);

        $response->assertRedirect(route('pendamping.kunjungan.create'));
        $response->assertSessionHasErrors([
            'scheduled_at' => 'Jadwal kunjungan tidak boleh di masa lalu.',
        ]);
        $this->assertDatabaseCount('visits', 0);
    }

    public function test_admin_and_petugas_receive_403_on_pendamping_visit_and_service_request_routes(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patient = $this->createPatientFor($pendamping, 'Pasien Akses');
        $hospital = $this->createHospital('RS Fiktif Akses');
        $visit = $this->createVisitFor($patient, $hospital);

        $serviceRequest = new ServiceRequest(['type' => 'lainnya']);
        $serviceRequest->visit_id = $visit->id;
        $serviceRequest->status = ServiceRequest::STATUS_DIMINTA;
        $serviceRequest->save();

        $admin = User::factory()->create(['role' => 'admin']);
        $petugas = User::factory()->create(['role' => 'petugas', 'hospital_id' => $hospital->id]);

        foreach ([$admin, $petugas] as $user) {
            $this->actingAs($user)->get(route('pendamping.kunjungan.index'))->assertForbidden();
            $this->actingAs($user)->get(route('pendamping.kunjungan.create'))->assertForbidden();
            $this->actingAs($user)->post(route('pendamping.kunjungan.store'), [])->assertForbidden();
            $this->actingAs($user)->get(route('pendamping.kunjungan.show', $visit))->assertForbidden();
            $this->actingAs($user)->get(route('pendamping.kunjungan.edit', $visit))->assertForbidden();
            $this->actingAs($user)->put(route('pendamping.kunjungan.update', $visit), [])->assertForbidden();
            $this->actingAs($user)->patch(route('pendamping.kunjungan.cancel', $visit))->assertForbidden();
            $this->actingAs($user)->post(route('pendamping.kunjungan.layanan.store', $visit), [])->assertForbidden();
            $this->actingAs($user)->patch(route('pendamping.layanan.cancel', $serviceRequest))->assertForbidden();
        }
    }

    private function createHospital(string $name): Hospital
    {
        return Hospital::create([
            'name' => $name,
            'address' => 'Jl. Fiktif No. 10',
            'city' => 'Surakarta',
        ]);
    }

    private function createPatientFor(User $pendamping, string $name): Patient
    {
        $patient = new Patient([
            'name' => $name,
            'birth_date' => '1993-03-15',
        ]);
        $patient->created_by = $pendamping->id;
        $patient->save();

        $patient->caregivers()->syncWithoutDetaching([$pendamping->id]);

        return $patient;
    }

    private function createVisitFor(Patient $patient, Hospital $hospital, string $status = Visit::STATUS_TERJADWAL): Visit
    {
        $visit = new Visit([
            'hospital_id' => $hospital->id,
            'department' => 'Poli Umum',
            'scheduled_at' => now()->addDays(2),
            'notes' => 'Kunjungan fiktif.',
        ]);
        $visit->patient_id = $patient->id;
        $visit->status = $status;
        $visit->save();

        return $visit;
    }
}
