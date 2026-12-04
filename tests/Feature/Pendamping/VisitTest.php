<?php

namespace Tests\Feature\Pendamping;

use App\Models\Hospital;
use App\Models\Patient;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    private function makePatient(User $caregiver, string $name = 'Pasien Milik A'): Patient
    {
        $patient = new Patient(['name' => $name, 'birth_date' => '1992-04-10']);
        $patient->created_by = $caregiver->id;
        $patient->save();

        $patient->caregivers()->attach($caregiver->id);

        return $patient;
    }

    private function makeHospital(string $name = 'RS Fiktif Sehat', string $city = 'Surakarta'): Hospital
    {
        $hospital = Hospital::create([
            'name' => $name,
            'address' => 'Jl. Fiktif No. 10',
            'city' => $city,
            'phone' => '0271-123456',
        ]);

        $hospital->facilities()->create([
            'name' => 'Jalur landai (ramp)',
            'is_available' => true,
        ]);

        $hospital->facilities()->create([
            'name' => 'Juru bahasa isyarat tersedia',
            'is_available' => true,
        ]);

        $hospital->facilities()->create([
            'name' => 'Papan huruf timbul',
            'is_available' => false,
        ]);

        return $hospital;
    }

    private function validPayload(Patient $patient, Hospital $hospital, array $override = []): array
    {
        return array_merge([
            'patient_id' => $patient->id,
            'hospital_id' => $hospital->id,
            'department' => 'Poli Umum',
            'scheduled_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'service_requests' => ['juru_bahasa_isyarat', 'komunikasi_tertulis'],
            'notes' => 'Pasien memakai bahasa isyarat BISINDO.',
        ], $override);
    }

    // ---------- Akses per peran ----------

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $pendamping = $this->user('pendamping');
        $patient = $this->makePatient($pendamping);
        $hospital = $this->makeHospital();
        $visit = new Visit([
            'hospital_id' => $hospital->id,
            'department' => 'Poli Umum',
            'scheduled_at' => now()->addDay(),
            'status' => 'terjadwal',
        ]);
        $visit->patient_id = $patient->id;
        $visit->created_by = $pendamping->id;
        $visit->save();

        $this->get('/pendamping/kunjungan')->assertRedirect('/login');
        $this->get('/pendamping/kunjungan/create')->assertRedirect('/login');
        $this->post('/pendamping/kunjungan', [])->assertRedirect('/login');
        $this->get("/pendamping/kunjungan/{$visit->id}")->assertRedirect('/login');
    }

    public function test_peran_lain_mendapat_403_di_halaman_kunjungan(): void
    {
        $pendamping = $this->user('pendamping');
        $patient = $this->makePatient($pendamping);
        $hospital = $this->makeHospital();
        $visit = new Visit([
            'hospital_id' => $hospital->id,
            'department' => 'Poli Umum',
            'scheduled_at' => now()->addDay(),
            'status' => 'terjadwal',
        ]);
        $visit->patient_id = $patient->id;
        $visit->created_by = $pendamping->id;
        $visit->save();

        foreach (['admin', 'petugas'] as $role) {
            $actor = $this->user($role);

            $this->actingAs($actor)->get('/pendamping/kunjungan')->assertForbidden();
            $this->actingAs($actor)->get('/pendamping/kunjungan/create')->assertForbidden();
            $this->actingAs($actor)
                ->post('/pendamping/kunjungan', $this->validPayload($patient, $hospital))
                ->assertForbidden();
            $this->actingAs($actor)->get("/pendamping/kunjungan/{$visit->id}")->assertForbidden();
        }
    }

    // ---------- Daftar, buat, simpan, dan detail kunjungan ----------

    public function test_pendamping_bisa_membuka_form_kunjungan_dengan_pasien_otomatis(): void
    {
        $pendamping = $this->user('pendamping');
        $patient = $this->makePatient($pendamping, 'Pasien Terpilih');
        $hospital = $this->makeHospital('RS Fiktif Sejahtera', 'Yogyakarta');

        $this->actingAs($pendamping)
            ->get(route('pendamping.visits.create', ['patient_id' => $patient->id]))
            ->assertOk()
            ->assertSee('Pasien Terpilih')
            ->assertSee('RS Fiktif Sejahtera (Yogyakarta)')
            ->assertSee('Jalur landai (ramp)');
    }

    public function test_pendamping_bisa_membuat_kunjungan_beserta_service_requests(): void
    {
        $pendamping = $this->user('pendamping');
        $lain = $this->user('pendamping');
        $patient = $this->makePatient($pendamping);
        $hospital = $this->makeHospital();

        $response = $this->actingAs($pendamping)->post(
            '/pendamping/kunjungan',
            $this->validPayload($patient, $hospital, [
                'status' => 'selesai',
                'created_by' => $lain->id,
            ])
        );

        $visit = Visit::firstOrFail();

        $response->assertRedirect(route('pendamping.visits.show', $visit));
        $this->assertSame($patient->id, (int) $visit->patient_id);
        $this->assertSame($hospital->id, (int) $visit->hospital_id);
        $this->assertSame('Poli Umum', $visit->department);
        $this->assertSame('terjadwal', $visit->status);
        $this->assertSame($pendamping->id, (int) $visit->created_by);

        $requests = ServiceRequest::where('visit_id', $visit->id)->orderBy('id')->get();
        $this->assertCount(2, $requests);
        $this->assertSame(['juru_bahasa_isyarat', 'komunikasi_tertulis'], $requests->pluck('type')->all());
        $this->assertSame(['diminta', 'diminta'], $requests->pluck('status')->all());
        $this->assertSame('Pasien memakai bahasa isyarat BISINDO.', $requests->first()->notes);

        $this->actingAs($pendamping)
            ->get(route('pendamping.visits.show', $visit))
            ->assertOk()
            ->assertSee($hospital->name)
            ->assertSee('Poli Umum')
            ->assertSee('Terjadwal')
            ->assertSee('Juru bahasa isyarat')
            ->assertSee('Diminta');
    }

    public function test_pendamping_bisa_membuat_kunjungan_tanpa_permintaan_layanan(): void
    {
        $pendamping = $this->user('pendamping');
        $patient = $this->makePatient($pendamping);
        $hospital = $this->makeHospital();

        $payload = $this->validPayload($patient, $hospital);
        unset($payload['service_requests'], $payload['notes']);

        $this->actingAs($pendamping)
            ->post('/pendamping/kunjungan', $payload)
            ->assertRedirect();

        $visit = Visit::firstOrFail();
        $this->assertSame('terjadwal', $visit->status);
        $this->assertCount(0, $visit->serviceRequests);
    }

    public function test_daftar_kunjungan_urut_tanggal_dan_hanya_pasien_sendiri(): void
    {
        $a = $this->user('pendamping');
        $b = $this->user('pendamping');
        $patientA = $this->makePatient($a, 'Pasien A');
        $patientB = $this->makePatient($b, 'Pasien B');
        $hospital = $this->makeHospital();

        $laterVisit = new Visit([
            'hospital_id' => $hospital->id,
            'department' => 'Poli Mata',
            'scheduled_at' => now()->addDays(5),
            'status' => 'terjadwal',
        ]);
        $laterVisit->patient_id = $patientA->id;
        $laterVisit->created_by = $a->id;
        $laterVisit->save();

        $earlierVisit = new Visit([
            'hospital_id' => $hospital->id,
            'department' => 'Poli THT',
            'scheduled_at' => now()->addDays(1),
            'status' => 'terjadwal',
        ]);
        $earlierVisit->patient_id = $patientA->id;
        $earlierVisit->created_by = $a->id;
        $earlierVisit->save();

        $visitB = new Visit([
            'hospital_id' => $hospital->id,
            'department' => 'Poli Gigi',
            'scheduled_at' => now()->addDays(2),
            'status' => 'terjadwal',
        ]);
        $visitB->patient_id = $patientB->id;
        $visitB->created_by = $b->id;
        $visitB->save();

        $this->actingAs($a)
            ->get('/pendamping/kunjungan')
            ->assertOk()
            ->assertSeeInOrder(['Poli THT', 'Poli Mata'])
            ->assertDontSee('Pasien B')
            ->assertDontSee('Poli Gigi');
    }

    // ---------- Validasi ----------

    public function test_validasi_tanggal_lampau_dan_rumah_sakit_tidak_ada_ditolak(): void
    {
        $pendamping = $this->user('pendamping');
        $patient = $this->makePatient($pendamping);

        $this->actingAs($pendamping)
            ->post('/pendamping/kunjungan', [
                'patient_id' => $patient->id,
                'hospital_id' => 99999,
                'department' => 'Poli Umum',
                'scheduled_at' => now()->subDay()->format('Y-m-d\TH:i'),
                'service_requests' => ['layanan_asal'],
            ])
            ->assertSessionHasErrors([
                'hospital_id' => 'Rumah sakit tidak ditemukan',
                'scheduled_at' => 'Tanggal dan jam tidak boleh di masa lalu',
                'service_requests.0' => 'Pilihan kebutuhan layanan tidak benar',
            ]);
    }

    public function test_form_kosong_menampilkan_pesan_validasi_indonesia(): void
    {
        $this->actingAs($this->user('pendamping'))
            ->post('/pendamping/kunjungan', [])
            ->assertSessionHasErrors([
                'patient_id' => 'Pilih pasien terlebih dahulu',
                'hospital_id' => 'Pilih rumah sakit tujuan',
                'department' => 'Poli tujuan wajib diisi',
                'scheduled_at' => 'Tanggal dan jam kunjungan wajib diisi',
            ]);
    }

    // ---------- Isolasi & VisitPolicy ----------

    public function test_pasien_milik_pendamping_lain_menghasilkan_403(): void
    {
        $a = $this->user('pendamping');
        $b = $this->user('pendamping');
        $patientA = $this->makePatient($a, 'Pasien Milik A');
        $hospital = $this->makeHospital();

        $this->actingAs($b)
            ->post('/pendamping/kunjungan', $this->validPayload($patientA, $hospital))
            ->assertForbidden();

        $this->assertDatabaseCount('visits', 0);

        $visitA = new Visit([
            'hospital_id' => $hospital->id,
            'department' => 'Poli Umum',
            'scheduled_at' => now()->addDay(),
            'status' => 'terjadwal',
        ]);
        $visitA->patient_id = $patientA->id;
        $visitA->created_by = $a->id;
        $visitA->save();

        $this->actingAs($b)
            ->get("/pendamping/kunjungan/{$visitA->id}")
            ->assertForbidden();
    }

    public function test_pendamping_tidak_bisa_mengubah_status_kunjungan_melalui_policy(): void
    {
        $pendamping = $this->user('pendamping');
        $patient = $this->makePatient($pendamping);
        $hospital = $this->makeHospital();

        $visit = new Visit([
            'hospital_id' => $hospital->id,
            'department' => 'Poli Umum',
            'scheduled_at' => now()->addDay(),
            'status' => 'terjadwal',
        ]);
        $visit->patient_id = $patient->id;
        $visit->created_by = $pendamping->id;
        $visit->save();

        $this->assertTrue($pendamping->can('view', $visit));
        $this->assertFalse($pendamping->can('update', $visit));
        $this->assertFalse($pendamping->can('delete', $visit));
    }
}
