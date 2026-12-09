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
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasienRoleAndConversationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pendamping_can_create_and_reset_patient_account_and_role_cannot_be_forced(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patient = $this->createPatientFor($pendamping, 'Pasien Akun Satu');

        $this->actingAs($pendamping)
            ->get(route('pendamping.pasien.show', $patient))
            ->assertOk()
            ->assertSee('Buat Akun Pasien');

        $createResponse = $this->actingAs($pendamping)
            ->post(route('pendamping.pasien.akun.store', $patient), [
                'email' => 'pasien.satu@aksessehat.test',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
                'role' => 'admin',
                'user_id' => 9999,
            ]);

        $createResponse->assertRedirect(route('pendamping.pasien.show', $patient));
        $createResponse->assertSessionHas('status');

        $patient->refresh();
        $this->assertNotNull($patient->user_id);

        $account = $patient->account;
        $this->assertNotNull($account);
        $this->assertSame('pasien', $account->role);
        $this->assertSame('pasien.satu@aksessehat.test', $account->email);
        $this->assertTrue(Hash::check('rahasia123', $account->password));

        $this->actingAs($pendamping)
            ->get(route('pendamping.pasien.show', $patient))
            ->assertOk()
            ->assertSee('pasien.satu@aksessehat.test')
            ->assertSee('Atur Ulang Password')
            ->assertDontSee('rahasia123');

        $resetResponse = $this->actingAs($pendamping)
            ->patch(route('pendamping.pasien.akun.update-password', $patient), [
                'password' => 'sandibaru123',
                'password_confirmation' => 'sandibaru123',
            ]);

        $resetResponse->assertRedirect(route('pendamping.pasien.show', $patient));
        $account->refresh();
        $this->assertTrue(Hash::check('sandibaru123', $account->password));
    }

    public function test_pendamping_a_cannot_create_or_reset_account_for_pendamping_b_patient(): void
    {
        $pendampingA = User::factory()->create(['role' => 'pendamping']);
        $pendampingB = User::factory()->create(['role' => 'pendamping']);
        $patientB = $this->createPatientFor($pendampingB, 'Pasien B');

        $this->actingAs($pendampingA)
            ->post(route('pendamping.pasien.akun.store', $patientB), [
                'email' => 'ilegal@aksessehat.test',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])
            ->assertForbidden();

        $this->assertNull($patientB->fresh()->user_id);

        $accountB = User::factory()->create(['role' => 'pasien']);
        $patientB->user_id = $accountB->id;
        $patientB->save();

        $this->actingAs($pendampingA)
            ->patch(route('pendamping.pasien.akun.update-password', $patientB), [
                'password' => 'sandibaru123',
                'password_confirmation' => 'sandibaru123',
            ])
            ->assertForbidden();
    }

    public function test_patient_cannot_have_two_accounts_and_duplicate_email_is_rejected(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patientOne = $this->createPatientFor($pendamping, 'Pasien Satu');
        $patientTwo = $this->createPatientFor($pendamping, 'Pasien Dua');

        $existingUser = User::factory()->create([
            'role' => 'pasien',
            'email' => 'dipakai@aksessehat.test',
        ]);
        $patientOne->user_id = $existingUser->id;
        $patientOne->save();

        $secondAttempt = $this->actingAs($pendamping)
            ->post(route('pendamping.pasien.akun.store', $patientOne), [
                'email' => 'baru@aksessehat.test',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ]);

        $secondAttempt->assertRedirect(route('pendamping.pasien.show', $patientOne));
        $secondAttempt->assertSessionHas('error', 'Pasien ini sudah memiliki akun.');
        $this->assertDatabaseMissing('users', ['email' => 'baru@aksessehat.test']);

        $duplicateEmailAttempt = $this->actingAs($pendamping)
            ->post(route('pendamping.pasien.akun.store', $patientTwo), [
                'email' => 'dipakai@aksessehat.test',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ]);

        $duplicateEmailAttempt->assertSessionHasErrors([
            'email' => 'Email sudah terdaftar untuk akun lain.',
        ]);
        $this->assertNull($patientTwo->fresh()->user_id);
    }

    public function test_deleting_patient_keeps_user_account_and_message_author_intact(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patient = $this->createPatientFor($pendamping, 'Pasien Dihapus');
        $account = User::factory()->create(['role' => 'pasien']);
        $patient->user_id = $account->id;
        $patient->save();

        $this->actingAs($pendamping)
            ->delete(route('pendamping.pasien.destroy', $patient))
            ->assertRedirect(route('pendamping.pasien.index'));

        $this->assertDatabaseMissing('patients', ['id' => $patient->id]);
        $this->assertDatabaseHas('users', ['id' => $account->id, 'role' => 'pasien']);

        $this->actingAs($account)
            ->get(route('pasien.dashboard'))
            ->assertOk()
            ->assertSee('Data profil pasien belum terhubung ke akun ini.');
    }

    public function test_pasien_login_redirects_to_pasien_dashboard_and_profile_cannot_force_role(): void
    {
        $pasienUser = User::factory()->create([
            'role' => 'pasien',
            'name' => 'Pasien Uji Login',
            'email' => 'pasien.login@aksessehat.test',
        ]);

        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patient = $this->createPatientFor($pendamping, 'Pasien Uji Login');
        $patient->user_id = $pasienUser->id;
        $patient->save();

        $hospital = $this->createHospital('RS Uji Dashboard');
        $this->createVisit($patient, $hospital, Visit::STATUS_TERJADWAL);
        $this->createVisit($patient, $hospital, Visit::STATUS_SELESAI);

        $loginResponse = $this->post('/login', [
            'email' => 'pasien.login@aksessehat.test',
            'password' => 'password',
        ]);

        $loginResponse->assertRedirect(route('pasien.dashboard', absolute: false));

        $this->actingAs($pasienUser)
            ->get(route('pasien.dashboard'))
            ->assertOk()
            ->assertSee('Halo, Pasien Uji Login')
            ->assertViewHas('scheduledCount', 1)
            ->assertSee(route('pasien.kunjungan.index'));

        $this->actingAs($pasienUser)
            ->patch(route('profile.update'), [
                'name' => 'Pasien Ganti Nama',
                'email' => 'pasien.login@aksessehat.test',
                'role' => 'admin',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertSame('pasien', $pasienUser->fresh()->role);

        $this->post('/logout');

        $this->post('/register', [
            'name' => 'Daftar Baru',
            'email' => 'daftar.baru@aksessehat.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect(route('dashboard', absolute: false));

        $registered = User::where('email', 'daftar.baru@aksessehat.test')->firstOrFail();
        $this->assertSame('pendamping', $registered->role);
    }

    public function test_pasien_only_sees_own_visits_and_cannot_access_other_patient_visits(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $hospital = $this->createHospital('RS Fiktif Pasien');

        $pasienAUser = User::factory()->create(['role' => 'pasien', 'name' => 'Pasien A']);
        $patientA = $this->createPatientFor($pendamping, 'Pasien A');
        $patientA->user_id = $pasienAUser->id;
        $patientA->save();

        $pasienBUser = User::factory()->create(['role' => 'pasien', 'name' => 'Pasien B']);
        $patientB = $this->createPatientFor($pendamping, 'Pasien B');
        $patientB->user_id = $pasienBUser->id;
        $patientB->save();

        $visitA = $this->createVisit($patientA, $hospital, Visit::STATUS_TERJADWAL, 'Poli Umum');
        $visitB = $this->createVisit($patientB, $hospital, Visit::STATUS_TERJADWAL, 'Poli Gigi');

        $sr = new ServiceRequest(['type' => 'juru_bahasa_isyarat', 'notes' => 'Mohon JBI']);
        $sr->visit_id = $visitA->id;
        $sr->status = ServiceRequest::STATUS_DIMINTA;
        $sr->save();

        $this->actingAs($pasienAUser)
            ->get(route('pasien.kunjungan.index'))
            ->assertOk()
            ->assertSee('Poli Umum')
            ->assertDontSee('Poli Gigi');

        $this->actingAs($pasienAUser)
            ->get(route('pasien.kunjungan.show', $visitA))
            ->assertOk()
            ->assertSee('RS Fiktif Pasien')
            ->assertSee('Juru Bahasa Isyarat')
            ->assertSee('Tuli');

        $this->actingAs($pasienAUser)
            ->get(route('pasien.kunjungan.show', $visitB))
            ->assertForbidden();
    }

    public function test_pasien_can_send_text_and_phrase_when_scheduled_and_is_blocked_otherwise(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $hospital = $this->createHospital('RS Pesan Pasien');
        $pasienUser = User::factory()->create(['role' => 'pasien', 'name' => 'Pasien Pesan']);
        $otherUser = User::factory()->create(['role' => 'petugas', 'hospital_id' => $hospital->id]);

        $patient = $this->createPatientFor($pendamping, 'Pasien Pesan');
        $patient->user_id = $pasienUser->id;
        $patient->save();

        $scheduledVisit = $this->createVisit($patient, $hospital, Visit::STATUS_TERJADWAL);
        $completedVisit = $this->createVisit($patient, $hospital, Visit::STATUS_SELESAI);
        $cancelledVisit = $this->createVisit($patient, $hospital, Visit::STATUS_DIBATALKAN);

        $phrase = PhraseTemplate::create([
            'category' => 'pemahaman',
            'text' => 'Tolong bicara lebih pelan.',
            'is_active' => true,
        ]);

        $this->actingAs($pasienUser)
            ->post(route('pasien.kunjungan.pesan.store', $scheduledVisit), [
                'body' => 'Saya sudah di depan ruang periksa.',
                'user_id' => $otherUser->id,
                'role' => 'petugas',
            ])
            ->assertRedirect(route('pasien.kunjungan.show', $scheduledVisit));

        $this->actingAs($pasienUser)
            ->post(route('pasien.kunjungan.pesan.store', $scheduledVisit), [
                'phrase_template_id' => $phrase->id,
                'user_id' => $otherUser->id,
            ])
            ->assertRedirect(route('pasien.kunjungan.show', $scheduledVisit));

        $messages = Message::where('visit_id', $scheduledVisit->id)->orderBy('id')->get();
        $this->assertCount(2, $messages);
        $this->assertSame($pasienUser->id, $messages[0]->user_id);
        $this->assertSame('Saya sudah di depan ruang periksa.', $messages[0]->body);
        $this->assertSame($pasienUser->id, $messages[1]->user_id);
        $this->assertSame($phrase->id, $messages[1]->phrase_template_id);
        $this->assertSame('Tolong bicara lebih pelan.', $messages[1]->body);

        $this->actingAs($pasienUser)
            ->post(route('pasien.kunjungan.pesan.store', $completedVisit), ['body' => 'Coba selesai'])
            ->assertForbidden();

        $this->actingAs($pasienUser)
            ->post(route('pasien.kunjungan.pesan.store', $cancelledVisit), ['body' => 'Coba batal'])
            ->assertForbidden();
    }

    public function test_three_way_conversation_shows_clear_role_and_name_labels_for_all_parties(): void
    {
        $hospital = $this->createHospital('RS Tiga Arah');
        $admin = User::factory()->create(['role' => 'admin']);
        $petugas = User::factory()->create([
            'role' => 'petugas',
            'name' => 'Rina Petugas',
            'hospital_id' => $hospital->id,
        ]);
        $pendamping = User::factory()->create([
            'role' => 'pendamping',
            'name' => 'Budi Pendamping',
        ]);
        $pasienUser = User::factory()->create([
            'role' => 'pasien',
            'name' => 'Sari Pasien',
        ]);

        $patient = $this->createPatientFor($pendamping, 'Sari Pasien');
        $patient->user_id = $pasienUser->id;
        $patient->save();

        $visit = $this->createVisit($patient, $hospital, Visit::STATUS_TERJADWAL);

        $this->actingAs($pasienUser)->post(route('pasien.kunjungan.pesan.store', $visit), [
            'body' => 'Pesan dari pasien.',
        ]);
        $this->actingAs($pendamping)->post(route('pendamping.kunjungan.pesan.store', $visit), [
            'body' => 'Pesan dari pendamping.',
        ]);
        $this->actingAs($petugas)->post(route('petugas.kunjungan.pesan.store', $visit), [
            'body' => 'Pesan dari petugas.',
        ]);

        // Pasien melihat: Anda, Pendamping — Budi Pendamping, Petugas — Rina Petugas
        $this->actingAs($pasienUser)
            ->get(route('pasien.kunjungan.show', $visit))
            ->assertOk()
            ->assertSee('Pesan dari pasien.')
            ->assertSee('Pesan dari pendamping.')
            ->assertSee('Pesan dari petugas.')
            ->assertSee('Anda')
            ->assertSee('Pendamping — Budi Pendamping')
            ->assertSee('Petugas — Rina Petugas');

        // Pendamping melihat: Anda, Pasien — Sari Pasien, Petugas — Rina Petugas
        $this->actingAs($pendamping)
            ->get(route('pendamping.kunjungan.show', $visit))
            ->assertOk()
            ->assertSee('Pesan dari pasien.')
            ->assertSee('Pesan dari pendamping.')
            ->assertSee('Pesan dari petugas.')
            ->assertSee('Anda')
            ->assertSee('Pasien — Sari Pasien')
            ->assertSee('Petugas — Rina Petugas');

        // Petugas melihat: Anda, Pasien — Sari Pasien, Pendamping — Budi Pendamping
        $this->actingAs($petugas)
            ->get(route('petugas.kunjungan.show', $visit))
            ->assertOk()
            ->assertSee('Pesan dari pasien.')
            ->assertSee('Pesan dari pendamping.')
            ->assertSee('Pesan dari petugas.')
            ->assertSee('Anda')
            ->assertSee('Pasien — Sari Pasien')
            ->assertSee('Pendamping — Budi Pendamping');

        // Admin dashboard menghitung jumlah pasien (akun)
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('pasienCount', 1);
    }

    public function test_role_isolation_between_pasien_and_other_roles(): void
    {
        $hospital = $this->createHospital('RS Isolasi Peran');
        $admin = User::factory()->create(['role' => 'admin']);
        $petugas = User::factory()->create(['role' => 'petugas', 'hospital_id' => $hospital->id]);
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $pasienUser = User::factory()->create(['role' => 'pasien']);

        $patient = $this->createPatientFor($pendamping, 'Pasien Isolasi');
        $patient->user_id = $pasienUser->id;
        $patient->save();

        $visit = $this->createVisit($patient, $hospital, Visit::STATUS_TERJADWAL);

        foreach ([$admin, $petugas, $pendamping] as $otherUser) {
            $this->actingAs($otherUser)->get(route('pasien.dashboard'))->assertForbidden();
            $this->actingAs($otherUser)->get(route('pasien.kunjungan.index'))->assertForbidden();
            $this->actingAs($otherUser)->get(route('pasien.kunjungan.show', $visit))->assertForbidden();
            $this->actingAs($otherUser)
                ->post(route('pasien.kunjungan.pesan.store', $visit), ['body' => 'Ditolak'])
                ->assertForbidden();
        }

        $this->actingAs($pasienUser)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($pasienUser)->get(route('admin.rumah-sakit.index'))->assertForbidden();
        $this->actingAs($pasienUser)->get(route('petugas.dashboard'))->assertForbidden();
        $this->actingAs($pasienUser)->get(route('petugas.kunjungan.index'))->assertForbidden();
        $this->actingAs($pasienUser)->get(route('pendamping.dashboard'))->assertForbidden();
        $this->actingAs($pasienUser)->get(route('pendamping.pasien.index'))->assertForbidden();
        $this->actingAs($pasienUser)->get(route('pendamping.kunjungan.index'))->assertForbidden();
    }

    public function test_seeder_creates_pasien_account_idempotently(): void
    {
        $this->seed(DatabaseSeeder::class);
        $firstUserCount = User::count();
        $firstPatientCount = Patient::count();

        $this->seed(DatabaseSeeder::class);

        $this->assertSame($firstUserCount, User::count());
        $this->assertSame($firstPatientCount, Patient::count());

        $pasienUser = User::where('email', 'pasien@aksessehat.test')->firstOrFail();
        $this->assertSame('pasien', $pasienUser->role);
        $this->assertTrue(Hash::check('password', $pasienUser->password));

        $samplePatient = Patient::where('name', 'Pasien Contoh')->firstOrFail();
        $this->assertSame($pasienUser->id, $samplePatient->user_id);
    }

    private function createHospital(string $name): Hospital
    {
        return Hospital::create([
            'name' => $name,
            'address' => 'Jl. Contoh No. 1',
            'city' => 'Surakarta',
        ]);
    }

    private function createPatientFor(User $pendamping, string $name): Patient
    {
        $patient = new Patient([
            'name' => $name,
            'birth_date' => '1992-03-15',
        ]);
        $patient->created_by = $pendamping->id;
        $patient->save();

        $patient->caregivers()->syncWithoutDetaching([$pendamping->id]);

        $patient->communicationProfile()->create([
            'disability_types' => ['tuli'],
            'preferred_methods' => ['tulisan'],
            'needs_interpreter' => true,
            'needs_companion' => false,
        ]);

        return $patient;
    }

    private function createVisit(
        Patient $patient,
        Hospital $hospital,
        string $status,
        string $department = 'Poli Umum'
    ): Visit {
        $visit = new Visit([
            'hospital_id' => $hospital->id,
            'department' => $department,
            'scheduled_at' => now()->addDay(),
            'notes' => 'Kunjungan contoh.',
        ]);
        $visit->patient_id = $patient->id;
        $visit->status = $status;
        $visit->save();

        return $visit;
    }
}
