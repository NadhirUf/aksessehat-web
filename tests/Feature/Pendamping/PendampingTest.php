<?php

namespace Tests\Feature\Pendamping;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PendampingTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    private function validInput(array $override = []): array
    {
        return array_merge([
            'name' => 'Pasien Uji',
            'birth_date' => '1999-01-02',
            'disability_types' => ['tuli'],
            'preferred_methods' => ['bisindo', 'tulisan'],
            'needs_interpreter' => '1',
            'notes' => 'Data fiktif.',
        ], $override);
    }

    private function makePatient(User $caregiver, string $name = 'Pasien Milik A'): Patient
    {
        $patient = new Patient(['name' => $name, 'birth_date' => '1990-03-04']);
        $patient->created_by = $caregiver->id;
        $patient->save();

        $patient->caregivers()->attach($caregiver->id);
        $patient->communicationProfile()->create([
            'disability_types' => ['tuli'],
            'preferred_methods' => ['tulisan'],
            'needs_interpreter' => false,
            'needs_companion' => false,
            'notes' => null,
        ]);

        return $patient;
    }

    // ---------- Akses per peran ----------

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get('/pendamping/dashboard')->assertRedirect('/login');
    }

    public function test_pendamping_bisa_membuka_dashboard(): void
    {
        $this->actingAs($this->user('pendamping'))
            ->get('/pendamping/dashboard')
            ->assertOk();
    }

    public function test_peran_lain_mendapat_403_di_area_pendamping(): void
    {
        foreach (['admin', 'petugas'] as $role) {
            $this->actingAs($this->user($role))
                ->get('/pendamping/dashboard')
                ->assertForbidden();

            $this->actingAs($this->user($role))
                ->get('/pendamping/pasien')
                ->assertForbidden();
        }
    }

    // ---------- CRUD pasien ----------

    public function test_pendamping_bisa_menambah_pasien_beserta_profil(): void
    {
        $pendamping = $this->user('pendamping');

        $response = $this->actingAs($pendamping)
            ->post('/pendamping/pasien', $this->validInput());

        $patient = Patient::where('name', 'Pasien Uji')->firstOrFail();

        $response->assertRedirect(route('pendamping.patients.show', $patient));
        $this->assertSame($pendamping->id, (int) $patient->created_by);
        $this->assertTrue($patient->caregivers()->where('users.id', $pendamping->id)->exists());
        $this->assertNotNull($patient->communicationProfile);
        $this->assertSame(['bisindo', 'tulisan'], $patient->communicationProfile->preferred_methods);
        $this->assertTrue((bool) $patient->communicationProfile->needs_interpreter);
        $this->assertFalse((bool) $patient->communicationProfile->needs_companion);
    }

    public function test_created_by_dari_input_diabaikan(): void
    {
        $pendamping = $this->user('pendamping');
        $lain = $this->user('pendamping');

        $this->actingAs($pendamping)
            ->post('/pendamping/pasien', $this->validInput(['created_by' => $lain->id]));

        $patient = Patient::where('name', 'Pasien Uji')->firstOrFail();
        $this->assertSame($pendamping->id, (int) $patient->created_by);
    }

    public function test_form_kosong_menampilkan_pesan_indonesia(): void
    {
        $this->actingAs($this->user('pendamping'))
            ->post('/pendamping/pasien', [])
            ->assertSessionHasErrors([
                'name' => 'Nama wajib diisi.',
                'birth_date' => 'Tanggal lahir wajib diisi.',
                'disability_types' => 'Pilih minimal satu jenis disabilitas.',
                'preferred_methods' => 'Pilih minimal satu cara berkomunikasi.',
            ]);
    }

    public function test_pilihan_di_luar_daftar_ditolak(): void
    {
        $this->actingAs($this->user('pendamping'))
            ->post('/pendamping/pasien', $this->validInput(['disability_types' => ['asal']]))
            ->assertSessionHasErrors('disability_types.0');
    }

    public function test_pendamping_bisa_melihat_dan_mengubah_pasien_sendiri(): void
    {
        $pendamping = $this->user('pendamping');
        $patient = $this->makePatient($pendamping);

        $this->actingAs($pendamping)
            ->get("/pendamping/pasien/{$patient->id}")
            ->assertOk()
            ->assertSee('Pasien Milik A');

        $this->actingAs($pendamping)
            ->put("/pendamping/pasien/{$patient->id}", $this->validInput(['name' => 'Nama Baru']))
            ->assertRedirect(route('pendamping.patients.show', $patient));

        $patient->refresh();
        $this->assertSame('Nama Baru', $patient->name);
        $this->assertSame(['bisindo', 'tulisan'], $patient->communicationProfile->preferred_methods);
    }

    public function test_pendamping_bisa_menghapus_pasien_sendiri(): void
    {
        $pendamping = $this->user('pendamping');
        $patient = $this->makePatient($pendamping);

        $this->actingAs($pendamping)
            ->delete("/pendamping/pasien/{$patient->id}")
            ->assertRedirect(route('pendamping.patients.index'));

        $this->assertDatabaseMissing('patients', ['id' => $patient->id]);
    }

    // ---------- Isolasi pendamping A dan B ----------

    public function test_pendamping_b_tidak_bisa_mengakses_pasien_milik_a(): void
    {
        $a = $this->user('pendamping');
        $b = $this->user('pendamping');
        $patient = $this->makePatient($a);

        $this->actingAs($b)->get("/pendamping/pasien/{$patient->id}")->assertForbidden();
        $this->actingAs($b)->get("/pendamping/pasien/{$patient->id}/edit")->assertForbidden();
        $this->actingAs($b)
            ->put("/pendamping/pasien/{$patient->id}", $this->validInput(['name' => 'Diubah B']))
            ->assertForbidden();
        $this->actingAs($b)->delete("/pendamping/pasien/{$patient->id}")->assertForbidden();

        $this->assertSame('Pasien Milik A', $patient->fresh()->name);
    }

    public function test_daftar_pasien_hanya_menampilkan_pasien_terhubung(): void
    {
        $a = $this->user('pendamping');
        $b = $this->user('pendamping');
        $this->makePatient($a, 'Pasien Milik A');
        $this->makePatient($b, 'Pasien Milik B');

        $this->actingAs($a)->get('/pendamping/pasien')
            ->assertOk()
            ->assertSee('Pasien Milik A')
            ->assertDontSee('Pasien Milik B');
    }

    // ---------- role dan hospital_id ----------

    public function test_role_dan_hospital_id_tidak_masuk_fillable(): void
    {
        $fillable = (new User)->getFillable();

        $this->assertNotContains('role', $fillable);
        $this->assertNotContains('hospital_id', $fillable);
    }

    public function test_role_tidak_bisa_diubah_lewat_ubah_profil(): void
    {
        $pendamping = $this->user('pendamping');

        $this->actingAs($pendamping)->patch('/profile', [
            'name' => 'Nama Baru',
            'email' => $pendamping->email,
            'role' => 'admin',
            'hospital_id' => 1,
        ]);

        $pendamping->refresh();
        $this->assertSame('pendamping', $pendamping->role);
        $this->assertNull($pendamping->hospital_id);
    }
}
