<?php

namespace Tests\Feature;

use App\Models\Hospital;
use App\Models\Message;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PetugasCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function hospital(): Hospital
    {
        return Hospital::create([
            'name' => 'RS Uji Sehat',
            'address' => 'Jalan Uji 1',
            'city' => 'Surakarta',
        ]);
    }

    /** @return array{name: string, email: string, hospital_id: int, password: string, password_confirmation: string} */
    private function validInput(Hospital $hospital, array $overrides = []): array
    {
        return array_merge([
            'name' => 'Petugas Uji',
            'email' => 'petugas-uji@example.test',
            'hospital_id' => $hospital->id,
            'password' => 'password-rahasia',
            'password_confirmation' => 'password-rahasia',
        ], $overrides);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/petugas')->assertRedirect('/login');
    }

    public function test_non_admin_cannot_manage_petugas(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'pendamping']))
            ->get('/petugas')
            ->assertForbidden();
    }

    public function test_admin_can_list_only_petugas_accounts(): void
    {
        $hospital = $this->hospital();
        User::factory()->create(['name' => 'Petugas Terlihat', 'role' => 'petugas', 'hospital_id' => $hospital->id]);
        User::factory()->create(['name' => 'Pendamping Tersembunyi', 'role' => 'pendamping']);

        $this->actingAs($this->admin())->get('/petugas')
            ->assertOk()
            ->assertSee('Petugas Terlihat')
            ->assertDontSee('Pendamping Tersembunyi');
    }

    public function test_admin_can_create_petugas_and_role_cannot_be_spoofed(): void
    {
        $hospital = $this->hospital();

        $this->actingAs($this->admin())
            ->post('/petugas', $this->validInput($hospital, ['role' => 'admin']))
            ->assertRedirect(route('petugas.index'));

        $petugas = User::where('email', 'petugas-uji@example.test')->firstOrFail();
        $this->assertSame('petugas', $petugas->role);
        $this->assertSame($hospital->id, $petugas->hospital_id);
        $this->assertTrue(Hash::check('password-rahasia', $petugas->password));
    }

    public function test_create_requires_confirmed_password_and_valid_hospital(): void
    {
        $hospital = $this->hospital();

        $this->actingAs($this->admin())
            ->post('/petugas', $this->validInput($hospital, [
                'hospital_id' => 99999,
                'password_confirmation' => 'berbeda',
            ]))
            ->assertSessionHasErrors(['hospital_id', 'password']);
    }

    public function test_admin_can_update_petugas_without_changing_password_when_blank(): void
    {
        $hospital = $this->hospital();
        $petugas = User::factory()->create([
            'role' => 'petugas',
            'hospital_id' => $hospital->id,
            'password' => 'password-lama',
        ]);
        $oldPassword = $petugas->password;

        $this->actingAs($this->admin())
            ->put(route('petugas.update', $petugas), [
                'name' => 'Nama Petugas Baru',
                'email' => $petugas->email,
                'hospital_id' => $hospital->id,
                'password' => '',
                'password_confirmation' => '',
                'role' => 'admin',
            ])
            ->assertRedirect(route('petugas.show', $petugas));

        $petugas->refresh();
        $this->assertSame('Nama Petugas Baru', $petugas->name);
        $this->assertSame('petugas', $petugas->role);
        $this->assertSame($oldPassword, $petugas->password);
    }

    public function test_admin_can_delete_petugas(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas']);

        $this->actingAs($this->admin())
            ->delete(route('petugas.destroy', $petugas))
            ->assertRedirect(route('petugas.index'));

        $this->assertDatabaseMissing('users', ['id' => $petugas->id]);
    }

    public function test_petugas_account_cannot_be_managed_as_a_different_role(): void
    {
        $admin = $this->admin();
        $pendamping = User::factory()->create(['role' => 'pendamping']);

        $this->actingAs($admin)->get(route('petugas.show', $pendamping))->assertNotFound();
        $this->actingAs($admin)->put(route('petugas.update', $pendamping), [
            'name' => 'Pendamping',
            'email' => $pendamping->email,
            'hospital_id' => $this->hospital()->id,
            'password' => '',
            'password_confirmation' => '',
        ])->assertNotFound();
        $this->actingAs($admin)->delete(route('petugas.destroy', $pendamping))->assertNotFound();
    }

    public function test_admin_cannot_delete_petugas_with_patient_or_message_history(): void
    {
        $admin = $this->admin();
        $petugas = User::factory()->create(['role' => 'petugas']);
        $patient = new Patient(['name' => 'Pasien Riwayat Uji', 'birth_date' => '1990-01-01']);
        $patient->created_by = $petugas->id;
        $patient->save();
        $visit = $patient->visits()->create([
            'hospital_id' => $this->hospital()->id,
            'scheduled_at' => now()->addDay(),
            'status' => 'terjadwal',
        ]);
        $message = new Message(['body' => 'Pesan uji']);
        $message->visit_id = $visit->id;
        $message->user_id = $petugas->id;
        $message->save();

        $this->actingAs($admin)
            ->delete(route('petugas.destroy', $petugas))
            ->assertRedirect(route('petugas.index'))
            ->assertSessionHas('error');

        $this->assertModelExists($petugas);
        $this->assertModelExists($patient);
        $this->assertModelExists($message);
    }
}
