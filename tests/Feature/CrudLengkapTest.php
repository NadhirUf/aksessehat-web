<?php

namespace Tests\Feature;

use App\Models\Hospital;
use App\Models\Message;
use App\Models\Patient;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudLengkapTest extends TestCase
{
    use RefreshDatabase;

    // ------------------------------------------------------------------ admin: akun pendamping

    public function test_admin_can_crud_pendamping_account_and_role_cannot_be_forced(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.pendamping.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pendamping.create'))->assertOk();

        $this->actingAs($admin)->post(route('admin.pendamping.store'), [
            'name' => 'Pendamping Baru',
            'email' => 'pendamping.baru@aksessehat.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect(route('admin.pendamping.index'));

        $account = User::query()->where('email', 'pendamping.baru@aksessehat.test')->firstOrFail();
        $this->assertSame('pendamping', $account->role);

        $this->actingAs($admin)->get(route('admin.pendamping.edit', $account))->assertOk();

        $this->actingAs($admin)->put(route('admin.pendamping.update', $account), [
            'name' => 'Pendamping Diubah',
            'email' => 'pendamping.baru@aksessehat.test',
            'role' => 'admin',
        ])->assertRedirect(route('admin.pendamping.index'));

        $account->refresh();
        $this->assertSame('Pendamping Diubah', $account->name);
        $this->assertSame('pendamping', $account->role);

        $this->actingAs($admin)->delete(route('admin.pendamping.destroy', $account))
            ->assertRedirect(route('admin.pendamping.index'));
        $this->assertDatabaseMissing('users', ['id' => $account->id]);
    }

    public function test_admin_pendamping_validation_and_protected_delete(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $this->makePatient($pendamping);

        $this->actingAs($admin)->post(route('admin.pendamping.store'), [
            'name' => 'Duplikat',
            'email' => $pendamping->email,
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ])->assertSessionHasErrors(['email', 'password']);

        $this->actingAs($admin)->delete(route('admin.pendamping.destroy', $pendamping))
            ->assertRedirect(route('admin.pendamping.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $pendamping->id]);

        // Akun lain (bukan pendamping) tidak bisa dikelola lewat rute ini.
        $petugas = User::factory()->create(['role' => 'petugas']);
        $this->actingAs($admin)->get(route('admin.pendamping.edit', $petugas))->assertNotFound();
        $this->actingAs($admin)->delete(route('admin.pendamping.destroy', $petugas))->assertNotFound();
    }

    // ------------------------------------------------------------------ admin: akun pasien

    public function test_admin_can_crud_pasien_account_and_link_patient(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $patient = $this->makePatient($pendamping);

        $this->actingAs($admin)->get(route('admin.pasien.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pasien.create'))->assertOk()->assertSee($patient->name);

        $this->actingAs($admin)->post(route('admin.pasien.store'), [
            'name' => 'Akun Pasien Baru',
            'email' => 'pasien.baru@aksessehat.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'patient_id' => $patient->id,
            'role' => 'admin',
        ])->assertRedirect(route('admin.pasien.index'));

        $account = User::query()->where('email', 'pasien.baru@aksessehat.test')->firstOrFail();
        $this->assertSame('pasien', $account->role);
        $this->assertSame($account->id, (int) $patient->fresh()->user_id);

        // Data pasien yang sudah punya akun tidak bisa dihubungkan lagi.
        $this->actingAs($admin)->post(route('admin.pasien.store'), [
            'name' => 'Akun Kedua',
            'email' => 'pasien.kedua@aksessehat.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'patient_id' => $patient->id,
        ])->assertSessionHasErrors('patient_id');

        $this->actingAs($admin)->get(route('admin.pasien.edit', $account))->assertOk();
        $this->actingAs($admin)->put(route('admin.pasien.update', $account), [
            'name' => 'Akun Pasien Diubah',
            'email' => 'pasien.baru@aksessehat.test',
            'password' => 'passwordbaru1',
            'password_confirmation' => 'passwordbaru1',
        ])->assertRedirect(route('admin.pasien.index'));

        $account->refresh();
        $this->assertSame('Akun Pasien Diubah', $account->name);
        $this->assertSame('pasien', $account->role);

        $this->actingAs($admin)->delete(route('admin.pasien.destroy', $account))
            ->assertRedirect(route('admin.pasien.index'));
        $this->assertDatabaseMissing('users', ['id' => $account->id]);
        $this->assertDatabaseHas('patients', ['id' => $patient->id, 'user_id' => null]);
    }

    public function test_admin_cannot_delete_pasien_account_with_messages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $account = User::factory()->create(['role' => 'pasien']);
        $patient = $this->makePatient($pendamping, $account);
        $visit = $this->makeVisit($patient, $this->makeHospital(), Visit::STATUS_TERJADWAL);

        Message::createForVisit($visit, $account, null, 'Halo dari pasien.');

        $this->actingAs($admin)->delete(route('admin.pasien.destroy', $account))
            ->assertRedirect(route('admin.pasien.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $account->id]);
        $this->assertSame($account->id, (int) $patient->fresh()->user_id);
    }

    public function test_non_admin_roles_receive_403_on_new_admin_routes(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $pasien = User::factory()->create(['role' => 'pasien']);
        $petugas = User::factory()->create(['role' => 'petugas']);

        $routes = [
            ['GET', route('admin.pendamping.index')],
            ['GET', route('admin.pendamping.create')],
            ['POST', route('admin.pendamping.store')],
            ['GET', route('admin.pendamping.edit', $pendamping)],
            ['PUT', route('admin.pendamping.update', $pendamping)],
            ['DELETE', route('admin.pendamping.destroy', $pendamping)],
            ['GET', route('admin.pasien.index')],
            ['GET', route('admin.pasien.create')],
            ['POST', route('admin.pasien.store')],
            ['GET', route('admin.pasien.edit', $pasien)],
            ['PUT', route('admin.pasien.update', $pasien)],
            ['DELETE', route('admin.pasien.destroy', $pasien)],
        ];

        foreach ([$pendamping, $pasien, $petugas] as $user) {
            foreach ($routes as [$method, $url]) {
                $this->actingAs($user)->call($method, $url)->assertForbidden();
            }
        }
    }

    // ------------------------------------------------------------------ pendamping: hapus kunjungan

    public function test_pendamping_can_delete_only_cancelled_visit_without_messages(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $other = User::factory()->create(['role' => 'pendamping']);
        $hospital = $this->makeHospital();
        $patient = $this->makePatient($pendamping);

        // Kunjungan masih terjadwal: tidak boleh dihapus.
        $scheduled = $this->makeVisit($patient, $hospital, Visit::STATUS_TERJADWAL);
        $this->actingAs($pendamping)->delete(route('pendamping.kunjungan.destroy', $scheduled))->assertForbidden();
        $this->assertDatabaseHas('visits', ['id' => $scheduled->id]);

        // Dibatalkan tetapi punya riwayat pesan: ditolak dengan pesan galat.
        $withMessage = $this->makeVisit($patient, $hospital, Visit::STATUS_TERJADWAL);
        Message::createForVisit($withMessage, $pendamping, null, 'Pesan penting.');
        $withMessage->status = Visit::STATUS_DIBATALKAN;
        $withMessage->save();

        $this->actingAs($pendamping)->delete(route('pendamping.kunjungan.destroy', $withMessage))
            ->assertRedirect(route('pendamping.kunjungan.show', $withMessage))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('visits', ['id' => $withMessage->id]);

        // Dibatalkan dan tanpa pesan: boleh dihapus, termasuk permintaan layanannya.
        $cancelled = $this->makeVisit($patient, $hospital, Visit::STATUS_DIBATALKAN);
        $request = $this->makeServiceRequest($cancelled, ServiceRequest::STATUS_DIMINTA);

        $this->actingAs($other)->delete(route('pendamping.kunjungan.destroy', $cancelled))->assertForbidden();

        $this->actingAs($pendamping)->delete(route('pendamping.kunjungan.destroy', $cancelled))
            ->assertRedirect(route('pendamping.kunjungan.index'));
        $this->assertDatabaseMissing('visits', ['id' => $cancelled->id]);
        $this->assertDatabaseMissing('service_requests', ['id' => $request->id]);
    }

    // ------------------------------------------------------------------ pendamping: ubah permintaan layanan

    public function test_pendamping_can_update_requested_service_request_only(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $other = User::factory()->create(['role' => 'pendamping']);
        $hospital = $this->makeHospital();
        $patient = $this->makePatient($pendamping);
        $visit = $this->makeVisit($patient, $hospital, Visit::STATUS_TERJADWAL);
        $request = $this->makeServiceRequest($visit, ServiceRequest::STATUS_DIMINTA);

        $this->actingAs($pendamping)->get(route('pendamping.layanan.edit', $request))->assertOk();

        $this->actingAs($pendamping)->put(route('pendamping.layanan.update', $request), [
            'type' => 'teks_besar',
            'notes' => 'Catatan baru',
            'status' => ServiceRequest::STATUS_SELESAI,
        ])->assertRedirect(route('pendamping.kunjungan.show', $visit));

        $request->refresh();
        $this->assertSame('teks_besar', $request->type);
        $this->assertSame('Catatan baru', $request->notes);
        $this->assertSame(ServiceRequest::STATUS_DIMINTA, $request->status);

        $this->actingAs($pendamping)->put(route('pendamping.layanan.update', $request), [
            'type' => 'tidak_ada',
        ])->assertSessionHasErrors('type');

        $this->actingAs($other)->get(route('pendamping.layanan.edit', $request))->assertForbidden();
        $this->actingAs($other)->put(route('pendamping.layanan.update', $request), ['type' => 'kursi_roda'])->assertForbidden();

        $request->status = ServiceRequest::STATUS_DIPROSES;
        $request->save();
        $this->actingAs($pendamping)->get(route('pendamping.layanan.edit', $request))->assertForbidden();
        $this->actingAs($pendamping)->put(route('pendamping.layanan.update', $request), ['type' => 'kursi_roda'])->assertForbidden();
    }

    // ------------------------------------------------------------------ pendamping: hapus akun pasien

    public function test_pendamping_can_delete_patient_account_but_keeps_patient_data(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $other = User::factory()->create(['role' => 'pendamping']);
        $account = User::factory()->create(['role' => 'pasien']);
        $patient = $this->makePatient($pendamping, $account);

        $this->actingAs($other)->delete(route('pendamping.pasien.akun.destroy', $patient))->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $account->id]);

        $this->actingAs($pendamping)->delete(route('pendamping.pasien.akun.destroy', $patient))
            ->assertRedirect(route('pendamping.pasien.show', $patient))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('users', ['id' => $account->id]);
        $this->assertDatabaseHas('patients', ['id' => $patient->id, 'user_id' => null]);

        // Tanpa akun: pesan galat, tidak error.
        $this->actingAs($pendamping)->delete(route('pendamping.pasien.akun.destroy', $patient))
            ->assertSessionHas('error');
    }

    public function test_pendamping_cannot_delete_patient_account_with_messages(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $account = User::factory()->create(['role' => 'pasien']);
        $patient = $this->makePatient($pendamping, $account);
        $visit = $this->makeVisit($patient, $this->makeHospital(), Visit::STATUS_TERJADWAL);
        Message::createForVisit($visit, $account, null, 'Halo.');

        $this->actingAs($pendamping)->delete(route('pendamping.pasien.akun.destroy', $patient))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $account->id]);
        $this->assertSame($account->id, (int) $patient->fresh()->user_id);
    }

    // ------------------------------------------------------------------ pasien: permintaan layanan sendiri

    public function test_pasien_can_create_update_and_cancel_own_service_request(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $account = User::factory()->create(['role' => 'pasien']);
        $patient = $this->makePatient($pendamping, $account);
        $visit = $this->makeVisit($patient, $this->makeHospital(), Visit::STATUS_TERJADWAL);

        $this->actingAs($account)->get(route('pasien.kunjungan.show', $visit))
            ->assertOk()
            ->assertSee(route('pasien.kunjungan.layanan.store', $visit));

        $this->actingAs($account)->post(route('pasien.kunjungan.layanan.store', $visit), [
            'type' => 'juru_bahasa_isyarat',
            'notes' => 'Butuh JBI di poli.',
            'status' => ServiceRequest::STATUS_SELESAI,
        ])->assertRedirect(route('pasien.kunjungan.show', $visit));

        $request = ServiceRequest::query()->where('visit_id', $visit->id)->firstOrFail();
        $this->assertSame('juru_bahasa_isyarat', $request->type);
        $this->assertSame(ServiceRequest::STATUS_DIMINTA, $request->status);

        $this->actingAs($account)->get(route('pasien.layanan.edit', $request))->assertOk();
        $this->actingAs($account)->put(route('pasien.layanan.update', $request), [
            'type' => 'kursi_roda',
            'notes' => 'Ganti kebutuhan.',
        ])->assertRedirect(route('pasien.kunjungan.show', $visit));
        $this->assertSame('kursi_roda', $request->fresh()->type);

        $this->actingAs($account)->patch(route('pasien.layanan.cancel', $request))
            ->assertRedirect(route('pasien.kunjungan.show', $visit));
        $this->assertSame(ServiceRequest::STATUS_DIBATALKAN, $request->fresh()->status);

        // Setelah dibatalkan tidak bisa diubah lagi.
        $this->actingAs($account)->get(route('pasien.layanan.edit', $request))->assertForbidden();
        $this->actingAs($account)->put(route('pasien.layanan.update', $request), ['type' => 'kursi_roda'])->assertForbidden();
    }

    public function test_pasien_service_request_is_limited_to_own_open_visits(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $account = User::factory()->create(['role' => 'pasien']);
        $otherAccount = User::factory()->create(['role' => 'pasien']);
        $hospital = $this->makeHospital();

        $patient = $this->makePatient($pendamping, $account);
        $otherPatient = $this->makePatient($pendamping, $otherAccount, 'Pasien Lain');

        $ownVisit = $this->makeVisit($patient, $hospital, Visit::STATUS_TERJADWAL);
        $otherVisit = $this->makeVisit($otherPatient, $hospital, Visit::STATUS_TERJADWAL);
        $cancelledVisit = $this->makeVisit($patient, $hospital, Visit::STATUS_DIBATALKAN);
        $otherRequest = $this->makeServiceRequest($otherVisit, ServiceRequest::STATUS_DIMINTA);
        $processing = $this->makeServiceRequest($ownVisit, ServiceRequest::STATUS_DIPROSES);

        $payload = ['type' => 'kursi_roda'];

        // Kunjungan pasien lain.
        $this->actingAs($account)->post(route('pasien.kunjungan.layanan.store', $otherVisit), $payload)->assertForbidden();
        $this->actingAs($account)->get(route('pasien.layanan.edit', $otherRequest))->assertForbidden();
        $this->actingAs($account)->put(route('pasien.layanan.update', $otherRequest), $payload)->assertForbidden();
        $this->actingAs($account)->patch(route('pasien.layanan.cancel', $otherRequest))->assertForbidden();

        // Kunjungan sendiri tetapi sudah dibatalkan.
        $this->actingAs($account)->post(route('pasien.kunjungan.layanan.store', $cancelledVisit), $payload)->assertForbidden();

        // Permintaan yang sudah diproses petugas tidak bisa diubah atau dibatalkan pasien.
        $this->actingAs($account)->put(route('pasien.layanan.update', $processing), $payload)->assertForbidden();
        $this->actingAs($account)->patch(route('pasien.layanan.cancel', $processing))->assertForbidden();
        $this->assertSame(ServiceRequest::STATUS_DIPROSES, $processing->fresh()->status);

        $this->assertSame(0, ServiceRequest::query()->where('visit_id', $cancelledVisit->id)->count());
        $this->assertSame(1, ServiceRequest::query()->where('visit_id', $otherVisit->id)->count());
    }

    public function test_other_roles_receive_403_on_pasien_service_request_routes(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $admin = User::factory()->create(['role' => 'admin']);
        $account = User::factory()->create(['role' => 'pasien']);
        $patient = $this->makePatient($pendamping, $account);
        $visit = $this->makeVisit($patient, $this->makeHospital(), Visit::STATUS_TERJADWAL);
        $request = $this->makeServiceRequest($visit, ServiceRequest::STATUS_DIMINTA);

        foreach ([$pendamping, $admin] as $user) {
            $this->actingAs($user)->post(route('pasien.kunjungan.layanan.store', $visit), ['type' => 'kursi_roda'])->assertForbidden();
            $this->actingAs($user)->get(route('pasien.layanan.edit', $request))->assertForbidden();
            $this->actingAs($user)->put(route('pasien.layanan.update', $request), ['type' => 'kursi_roda'])->assertForbidden();
            $this->actingAs($user)->patch(route('pasien.layanan.cancel', $request))->assertForbidden();
        }
    }

    // ------------------------------------------------------------------ helpers

    private function makeHospital(): Hospital
    {
        return Hospital::create([
            'name' => 'RS Uji '.uniqid(),
            'address' => 'Jl. Contoh No. 1',
            'city' => 'Surakarta',
        ]);
    }

    private function makePatient(User $pendamping, ?User $account = null, string $name = 'Pasien Uji'): Patient
    {
        $patient = new Patient(['name' => $name]);
        $patient->created_by = $pendamping->id;

        if ($account !== null) {
            $patient->user_id = $account->id;
        }

        $patient->save();
        $patient->caregivers()->attach($pendamping->id);

        return $patient;
    }

    private function makeVisit(Patient $patient, Hospital $hospital, string $status): Visit
    {
        $visit = new Visit([
            'hospital_id' => $hospital->id,
            'department' => 'Poli Umum',
            'scheduled_at' => now()->addDay(),
        ]);
        $visit->patient_id = $patient->id;
        $visit->status = $status;
        $visit->save();

        return $visit;
    }

    private function makeServiceRequest(Visit $visit, string $status): ServiceRequest
    {
        $request = new ServiceRequest(['type' => 'kursi_roda', 'notes' => 'Catatan awal']);
        $request->visit_id = $visit->id;
        $request->status = $status;
        $request->save();

        return $request;
    }
}
