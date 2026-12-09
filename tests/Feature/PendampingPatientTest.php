<?php

namespace Tests\Feature;

use App\Models\Hospital;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PendampingPatientTest extends TestCase
{
    use RefreshDatabase;

    public function test_pendamping_can_create_patient_with_communication_profile(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);

        $response = $this->actingAs($pendamping)->post(route('pendamping.pasien.store'), [
            'name' => 'Siti Fiktif',
            'birth_date' => '1992-08-17',
            'disability_types' => ['tuli', 'wicara'],
            'preferred_methods' => ['bisindo', 'tulisan'],
            'needs_interpreter' => '1',
            'needs_companion' => '0',
            'notes' => 'Butuh pencahayaan cukup saat membaca bibir.',
        ]);

        $patient = Patient::where('name', 'Siti Fiktif')->first();
        $this->assertNotNull($patient);
        $response->assertRedirect(route('pendamping.pasien.show', $patient));

        $this->assertSame($pendamping->id, $patient->created_by);
        $this->assertDatabaseHas('caregiver_links', [
            'user_id' => $pendamping->id,
            'patient_id' => $patient->id,
        ]);

        $profile = $patient->communicationProfile;
        $this->assertNotNull($profile);
        $this->assertSame(['tuli', 'wicara'], $profile->disability_types);
        $this->assertSame(['bisindo', 'tulisan'], $profile->preferred_methods);
        $this->assertTrue($profile->needs_interpreter);
        $this->assertFalse($profile->needs_companion);
        $this->assertSame('Butuh pencahayaan cukup saat membaca bibir.', $profile->notes);
    }

    public function test_pendamping_can_view_list_detail_update_and_delete_own_patient(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patient = $this->createPatientFor($pendamping, 'Budi Fiktif');

        $this->actingAs($pendamping)
            ->get(route('pendamping.pasien.index'))
            ->assertOk()
            ->assertSee('Budi Fiktif');

        $this->actingAs($pendamping)
            ->get(route('pendamping.pasien.show', $patient))
            ->assertOk()
            ->assertSee('Budi Fiktif');

        $this->actingAs($pendamping)
            ->get(route('pendamping.pasien.edit', $patient))
            ->assertOk()
            ->assertSee('Budi Fiktif');

        $updateResponse = $this->actingAs($pendamping)->put(route('pendamping.pasien.update', $patient), [
            'name' => 'Budi Diperbarui',
            'birth_date' => '1990-01-10',
            'disability_types' => ['netra'],
            'preferred_methods' => ['teks_besar'],
            'needs_interpreter' => '0',
            'needs_companion' => '1',
            'notes' => 'Gunakan huruf berukuran besar.',
        ]);

        $updateResponse->assertRedirect(route('pendamping.pasien.show', $patient));
        $patient->refresh();
        $this->assertSame('Budi Diperbarui', $patient->name);
        $this->assertSame(['netra'], $patient->communicationProfile->disability_types);
        $this->assertSame(['teks_besar'], $patient->communicationProfile->preferred_methods);
        $this->assertFalse($patient->communicationProfile->needs_interpreter);
        $this->assertTrue($patient->communicationProfile->needs_companion);

        $deleteResponse = $this->actingAs($pendamping)->delete(route('pendamping.pasien.destroy', $patient));
        $deleteResponse->assertRedirect(route('pendamping.pasien.index'));
        $this->assertDatabaseMissing('patients', ['id' => $patient->id]);
    }

    public function test_pendamping_a_cannot_view_update_or_delete_patient_of_pendamping_b(): void
    {
        $pendampingA = User::factory()->create(['role' => 'pendamping']);
        $pendampingB = User::factory()->create(['role' => 'pendamping']);

        $patientB = $this->createPatientFor($pendampingB, 'Pasien Pendamping B');

        $this->actingAs($pendampingA)
            ->get(route('pendamping.pasien.index'))
            ->assertOk()
            ->assertDontSee('Pasien Pendamping B');

        $this->actingAs($pendampingA)
            ->get(route('pendamping.pasien.show', $patientB))
            ->assertForbidden();

        $this->actingAs($pendampingA)
            ->get(route('pendamping.pasien.edit', $patientB))
            ->assertForbidden();

        $this->actingAs($pendampingA)
            ->put(route('pendamping.pasien.update', $patientB), [
                'name' => 'Diubah Paksa',
                'birth_date' => '1991-02-02',
                'disability_types' => ['tuli'],
                'preferred_methods' => ['tulisan'],
                'needs_interpreter' => '0',
                'needs_companion' => '0',
                'notes' => 'Coba ubah.',
            ])
            ->assertForbidden();

        $this->assertSame('Pasien Pendamping B', $patientB->fresh()->name);

        $this->actingAs($pendampingA)
            ->delete(route('pendamping.pasien.destroy', $patientB))
            ->assertForbidden();

        $this->assertDatabaseHas('patients', ['id' => $patientB->id]);
    }

    public function test_non_pendamping_roles_cannot_access_pendamping_patient_routes(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patient = $this->createPatientFor($pendamping, 'Pasien Terlindung');
        $admin = User::factory()->create(['role' => 'admin']);
        $petugas = User::factory()->create(['role' => 'petugas']);

        foreach ([$admin, $petugas] as $user) {
            $this->actingAs($user)->get(route('pendamping.pasien.index'))->assertForbidden();
            $this->actingAs($user)->get(route('pendamping.pasien.create'))->assertForbidden();
            $this->actingAs($user)->get(route('pendamping.pasien.show', $patient))->assertForbidden();
            $this->actingAs($user)->delete(route('pendamping.pasien.destroy', $patient))->assertForbidden();
        }
    }

    public function test_patient_validation_returns_indonesian_error_messages(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);

        $response = $this->actingAs($pendamping)
            ->from(route('pendamping.pasien.create'))
            ->post(route('pendamping.pasien.store'), [
                'name' => '',
                'birth_date' => '2999-01-01',
                'disability_types' => [],
                'preferred_methods' => [],
                'needs_interpreter' => '',
                'needs_companion' => '',
            ]);

        $response->assertRedirect(route('pendamping.pasien.create'));
        $response->assertSessionHasErrors([
            'name' => 'Nama pasien wajib diisi.',
            'birth_date' => 'Tanggal lahir tidak boleh lebih dari hari ini.',
            'disability_types' => 'Pilih minimal satu jenis disabilitas.',
            'preferred_methods' => 'Pilih minimal satu cara komunikasi.',
            'needs_interpreter' => 'Pilih apakah pasien memerlukan juru bahasa.',
            'needs_companion' => 'Pilih apakah pasien memerlukan pendamping.',
        ]);
    }

    public function test_role_and_hospital_id_cannot_be_changed_via_form_input(): void
    {
        $hospital = Hospital::create([
            'name' => 'RS Fiktif Harapan',
            'address' => 'Jl. Contoh No. 1',
            'city' => 'Bandung',
        ]);

        $pendamping = User::factory()->create([
            'role' => 'pendamping',
            'hospital_id' => null,
        ]);

        $this->actingAs($pendamping)->patch(route('profile.update'), [
            'name' => 'Nama Baru',
            'email' => $pendamping->email,
            'role' => 'admin',
            'hospital_id' => $hospital->id,
        ])->assertRedirect('/profile');

        $pendamping->refresh();
        $this->assertSame('pendamping', $pendamping->role);
        $this->assertNull($pendamping->hospital_id);

        $this->post('/logout');

        $this->post('/register', [
            'name' => 'Pengguna Daftar Baru',
            'email' => 'baru@aksessehat.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'admin',
            'hospital_id' => $hospital->id,
        ])->assertRedirect(route('dashboard', absolute: false));

        $registered = User::where('email', 'baru@aksessehat.test')->firstOrFail();
        $this->assertSame('pendamping', $registered->role);
        $this->assertNull($registered->hospital_id);
    }

    private function createPatientFor(User $pendamping, string $name): Patient
    {
        $patient = new Patient([
            'name' => $name,
            'birth_date' => '1994-04-12',
        ]);
        $patient->created_by = $pendamping->id;
        $patient->save();

        $patient->caregivers()->syncWithoutDetaching([$pendamping->id]);

        $patient->communicationProfile()->create([
            'disability_types' => ['tuli'],
            'preferred_methods' => ['bisindo'],
            'needs_interpreter' => true,
            'needs_companion' => false,
            'notes' => 'Profil awal fiktif.',
        ]);

        return $patient;
    }
}
