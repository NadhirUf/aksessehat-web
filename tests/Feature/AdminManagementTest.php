<?php

namespace Tests\Feature;

use App\Models\Hospital;
use App\Models\Patient;
use App\Models\PhraseTemplate;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_shows_counts_and_management_links(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $hospital = $this->createHospital('RS Fiktif Dashboard');
        User::factory()->create(['role' => 'petugas', 'hospital_id' => $hospital->id]);
        $pendamping = User::factory()->create(['role' => 'pendamping']);

        $patient = new Patient(['name' => 'Pasien Fiktif']);
        $patient->created_by = $pendamping->id;
        $patient->save();

        $visit = new Visit([
            'hospital_id' => $hospital->id,
            'department' => 'Poli Umum',
            'scheduled_at' => now()->addDay(),
        ]);
        $visit->patient_id = $patient->id;
        $visit->status = Visit::STATUS_TERJADWAL;
        $visit->save();

        PhraseTemplate::create([
            'category' => 'umum',
            'text' => 'Tolong tunggu sebentar.',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertViewHas('hospitalCount', 1);
        $response->assertViewHas('petugasCount', 1);
        $response->assertViewHas('pendampingCount', 1);
        $response->assertViewHas('visitCount', 1);
        $response->assertSee(route('admin.rumah-sakit.index'));
        $response->assertSee(route('admin.petugas.index'));
        $response->assertSee(route('admin.frasa.index'));
    }

    public function test_admin_can_crud_hospital_and_facilities(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.rumah-sakit.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.rumah-sakit.create'))->assertOk();

        $createResponse = $this->actingAs($admin)->post(route('admin.rumah-sakit.store'), [
            'name' => 'RS Fiktif Baru',
            'address' => 'Jl. Fiktif No. 10',
            'city' => 'Surakarta',
            'phone' => '0271-111222',
            'facilities' => [
                ['name' => 'Jalur landai (ramp)', 'is_available' => '1'],
                ['name' => 'Juru bahasa isyarat tersedia', 'is_available' => '0'],
                ['name' => '', 'is_available' => '1'],
            ],
        ]);

        $createResponse->assertRedirect(route('admin.rumah-sakit.index'));

        $hospital = Hospital::query()->where('name', 'RS Fiktif Baru')->firstOrFail();
        $this->assertDatabaseHas('hospital_facilities', [
            'hospital_id' => $hospital->id,
            'name' => 'Jalur landai (ramp)',
            'is_available' => true,
        ]);
        $this->assertDatabaseHas('hospital_facilities', [
            'hospital_id' => $hospital->id,
            'name' => 'Juru bahasa isyarat tersedia',
            'is_available' => false,
        ]);
        $this->assertSame(2, $hospital->facilities()->count());

        $this->actingAs($admin)->get(route('admin.rumah-sakit.edit', $hospital))->assertOk();

        $updateResponse = $this->actingAs($admin)->put(route('admin.rumah-sakit.update', $hospital), [
            'name' => 'RS Fiktif Diubah',
            'address' => 'Jl. Fiktif No. 20',
            'city' => 'Semarang',
            'phone' => '024-333444',
            'facilities' => [
                ['name' => 'Loket prioritas', 'is_available' => '1'],
            ],
        ]);

        $updateResponse->assertRedirect(route('admin.rumah-sakit.index'));
        $this->assertDatabaseHas('hospitals', [
            'id' => $hospital->id,
            'name' => 'RS Fiktif Diubah',
            'city' => 'Semarang',
        ]);
        $this->assertSame(1, $hospital->facilities()->count());
        $this->assertDatabaseHas('hospital_facilities', [
            'hospital_id' => $hospital->id,
            'name' => 'Loket prioritas',
            'is_available' => true,
        ]);

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.rumah-sakit.destroy', $hospital));
        $deleteResponse->assertRedirect(route('admin.rumah-sakit.index'));
        $this->assertDatabaseMissing('hospitals', ['id' => $hospital->id]);
    }

    public function test_hospital_with_visits_or_staff_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $hospitalWithStaff = $this->createHospital('RS Ada Petugas');
        User::factory()->create(['role' => 'petugas', 'hospital_id' => $hospitalWithStaff->id]);

        $staffDeleteResponse = $this->actingAs($admin)
            ->delete(route('admin.rumah-sakit.destroy', $hospitalWithStaff));

        $staffDeleteResponse->assertRedirect(route('admin.rumah-sakit.index'));
        $staffDeleteResponse->assertSessionHas('error');
        $this->assertDatabaseHas('hospitals', ['id' => $hospitalWithStaff->id]);

        $hospitalWithVisit = $this->createHospital('RS Ada Kunjungan');
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patient = new Patient(['name' => 'Pasien Fiktif RS']);
        $patient->created_by = $pendamping->id;
        $patient->save();

        $visit = new Visit([
            'hospital_id' => $hospitalWithVisit->id,
            'department' => 'Poli THT',
            'scheduled_at' => now()->addDay(),
        ]);
        $visit->patient_id = $patient->id;
        $visit->status = Visit::STATUS_TERJADWAL;
        $visit->save();

        $visitDeleteResponse = $this->actingAs($admin)
            ->delete(route('admin.rumah-sakit.destroy', $hospitalWithVisit));

        $visitDeleteResponse->assertRedirect(route('admin.rumah-sakit.index'));
        $visitDeleteResponse->assertSessionHas('error');
        $this->assertDatabaseHas('hospitals', ['id' => $hospitalWithVisit->id]);
    }

    public function test_admin_can_crud_petugas_and_role_cannot_be_forced(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $hospitalA = $this->createHospital('RS Fiktif Petugas A');
        $hospitalB = $this->createHospital('RS Fiktif Petugas B');

        $this->actingAs($admin)->get(route('admin.petugas.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.petugas.create'))->assertOk();

        $createResponse = $this->actingAs($admin)->post(route('admin.petugas.store'), [
            'name' => 'Petugas Fiktif Satu',
            'email' => 'petugas1@aksessehat.test',
            'hospital_id' => $hospitalA->id,
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'admin',
        ]);

        $createResponse->assertRedirect(route('admin.petugas.index'));

        $staff = User::query()->where('email', 'petugas1@aksessehat.test')->firstOrFail();
        $this->assertSame('petugas', $staff->role);
        $this->assertSame($hospitalA->id, $staff->hospital_id);
        $this->assertTrue(Hash::check('rahasia123', $staff->password));

        $this->actingAs($admin)->get(route('admin.petugas.edit', $staff))->assertOk();

        $updateResponse = $this->actingAs($admin)->put(route('admin.petugas.update', $staff), [
            'name' => 'Petugas Fiktif Diubah',
            'email' => 'petugas1@aksessehat.test',
            'hospital_id' => $hospitalB->id,
            'password' => '',
            'password_confirmation' => '',
            'role' => 'admin',
        ]);

        $updateResponse->assertRedirect(route('admin.petugas.index'));

        $staff->refresh();
        $this->assertSame('Petugas Fiktif Diubah', $staff->name);
        $this->assertSame('petugas', $staff->role);
        $this->assertSame($hospitalB->id, $staff->hospital_id);
        $this->assertTrue(Hash::check('rahasia123', $staff->password));

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.petugas.destroy', $staff));
        $deleteResponse->assertRedirect(route('admin.petugas.index'));
        $this->assertDatabaseMissing('users', ['id' => $staff->id]);
    }

    public function test_petugas_validation_enforces_unique_email_and_min_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $hospital = $this->createHospital('RS Validasi Petugas');
        $existing = User::factory()->create([
            'role' => 'petugas',
            'email' => 'terpakai@aksessehat.test',
            'hospital_id' => $hospital->id,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.petugas.store'), [
            'name' => 'Petugas Gagal',
            'email' => $existing->email,
            'hospital_id' => 999999,
            'password' => '1234567',
            'password_confirmation' => '1234567',
        ]);

        $response->assertSessionHasErrors(['email', 'hospital_id', 'password']);
        $this->assertSame(
            'Email sudah terdaftar.',
            session('errors')->first('email')
        );
        $this->assertSame(
            'Kata sandi minimal 8 karakter.',
            session('errors')->first('password')
        );
    }

    public function test_admin_cannot_delete_or_demote_self(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $hospital = $this->createHospital('RS Uji Diri');

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.petugas.destroy', $admin));
        $deleteResponse->assertRedirect(route('admin.petugas.index'));
        $deleteResponse->assertSessionHas('error');
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => 'admin',
        ]);

        $updateResponse = $this->actingAs($admin)->put(route('admin.petugas.update', $admin), [
            'name' => 'Admin Turun',
            'email' => $admin->email,
            'hospital_id' => $hospital->id,
        ]);
        $updateResponse->assertRedirect(route('admin.petugas.index'));
        $updateResponse->assertSessionHas('error');
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => 'admin',
            'hospital_id' => null,
        ]);
    }

    public function test_admin_can_crud_phrase_templates(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.frasa.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.frasa.create'))->assertOk();

        $createResponse = $this->actingAs($admin)->post(route('admin.frasa.store'), [
            'category' => 'bantuan',
            'text' => 'Tolong tulis pertanyaan Anda.',
            'is_active' => '1',
        ]);

        $createResponse->assertRedirect(route('admin.frasa.index'));

        $phrase = PhraseTemplate::query()->where('text', 'Tolong tulis pertanyaan Anda.')->firstOrFail();
        $this->assertSame('bantuan', $phrase->category);
        $this->assertTrue($phrase->is_active);

        $this->actingAs($admin)->get(route('admin.frasa.edit', $phrase))->assertOk();

        $updateResponse = $this->actingAs($admin)->put(route('admin.frasa.update', $phrase), [
            'category' => 'pemahaman',
            'text' => 'Tolong tulis pelan-pelan.',
            'is_active' => '0',
        ]);

        $updateResponse->assertRedirect(route('admin.frasa.index'));

        $phrase->refresh();
        $this->assertSame('pemahaman', $phrase->category);
        $this->assertSame('Tolong tulis pelan-pelan.', $phrase->text);
        $this->assertFalse($phrase->is_active);

        $deleteResponse = $this->actingAs($admin)->delete(route('admin.frasa.destroy', $phrase));
        $deleteResponse->assertRedirect(route('admin.frasa.index'));
        $this->assertDatabaseMissing('phrase_templates', ['id' => $phrase->id]);
    }

    public function test_pendamping_and_petugas_receive_403_on_all_admin_routes(): void
    {
        $hospital = $this->createHospital('RS Akses Ditolak');
        $staff = User::factory()->create(['role' => 'petugas', 'hospital_id' => $hospital->id]);
        $phrase = PhraseTemplate::create([
            'category' => 'umum',
            'text' => 'Frasa uji akses.',
            'is_active' => true,
        ]);

        $petugas = User::factory()->create(['role' => 'petugas', 'hospital_id' => $hospital->id]);
        $pendamping = User::factory()->create(['role' => 'pendamping']);

        $routes = [
            ['GET', route('admin.dashboard')],
            ['GET', route('admin.rumah-sakit.index')],
            ['GET', route('admin.rumah-sakit.create')],
            ['POST', route('admin.rumah-sakit.store')],
            ['GET', route('admin.rumah-sakit.edit', $hospital)],
            ['PUT', route('admin.rumah-sakit.update', $hospital)],
            ['DELETE', route('admin.rumah-sakit.destroy', $hospital)],
            ['GET', route('admin.petugas.index')],
            ['GET', route('admin.petugas.create')],
            ['POST', route('admin.petugas.store')],
            ['GET', route('admin.petugas.edit', $staff)],
            ['PUT', route('admin.petugas.update', $staff)],
            ['DELETE', route('admin.petugas.destroy', $staff)],
            ['GET', route('admin.frasa.index')],
            ['GET', route('admin.frasa.create')],
            ['POST', route('admin.frasa.store')],
            ['GET', route('admin.frasa.edit', $phrase)],
            ['PUT', route('admin.frasa.update', $phrase)],
            ['DELETE', route('admin.frasa.destroy', $phrase)],
        ];

        foreach ([$pendamping, $petugas] as $user) {
            foreach ($routes as [$method, $url]) {
                $this->actingAs($user)->call($method, $url)->assertForbidden();
            }
        }
    }

    private function createHospital(string $name): Hospital
    {
        return Hospital::create([
            'name' => $name,
            'address' => 'Jl. Contoh No. 1',
            'city' => 'Surakarta',
        ]);
    }
}
