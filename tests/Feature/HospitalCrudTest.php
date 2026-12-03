<?php

namespace Tests\Feature;

use App\Models\Hospital;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HospitalCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function data(array $override = []): array
    {
        return array_merge([
            'name' => 'RS Contoh Sehat',
            'address' => 'Jl. Contoh No. 1',
            'city' => 'Surakarta',
            'phone' => '0271000000',
        ], $override);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/hospitals')->assertRedirect('/login');
    }

    public function test_non_admin_is_forbidden(): void
    {
        $user = User::factory()->create(['role' => 'pendamping']);

        $this->actingAs($user)->get('/hospitals')->assertForbidden();
    }

    public function test_admin_can_list_hospitals(): void
    {
        Hospital::create($this->data());

        $this->actingAs($this->admin())->get('/hospitals')
            ->assertOk()->assertSee('RS Contoh Sehat');
    }

    public function test_admin_can_create_hospital(): void
    {
        $this->actingAs($this->admin())->post('/hospitals', $this->data())->assertRedirect();

        $this->assertDatabaseHas('hospitals', ['name' => 'RS Contoh Sehat', 'city' => 'Surakarta']);
    }

    public function test_create_requires_name(): void
    {
        $this->actingAs($this->admin())->post('/hospitals', $this->data(['name' => '']))
            ->assertSessionHasErrors('name');
    }

    public function test_admin_can_update_hospital(): void
    {
        $hospital = Hospital::create($this->data());

        $this->actingAs($this->admin())
            ->put("/hospitals/{$hospital->id}", $this->data(['name' => 'RS Baru']))
            ->assertRedirect();

        $this->assertDatabaseHas('hospitals', ['id' => $hospital->id, 'name' => 'RS Baru']);
    }

    public function test_admin_can_delete_hospital(): void
    {
        $hospital = Hospital::create($this->data());

        $this->actingAs($this->admin())->delete("/hospitals/{$hospital->id}")->assertRedirect();

        $this->assertDatabaseMissing('hospitals', ['id' => $hospital->id]);
    }

    public function test_admin_can_manage_facilities(): void
    {
        $admin = $this->admin();
        $hospital = Hospital::create($this->data());

        $this->actingAs($admin)
            ->post("/hospitals/{$hospital->id}/facilities", ['name' => 'IGD 24 Jam', 'is_available' => '1'])
            ->assertRedirect();
        $facility = $hospital->facilities()->firstOrFail();

        $this->actingAs($admin)
            ->put("/hospitals/{$hospital->id}/facilities/{$facility->id}", ['name' => 'IGD 24 Jam'])
            ->assertRedirect();
        $this->assertDatabaseHas('hospital_facilities', [
            'id' => $facility->id, 'name' => 'IGD 24 Jam', 'is_available' => false,
        ]);

        $this->actingAs($admin)
            ->delete("/hospitals/{$hospital->id}/facilities/{$facility->id}")
            ->assertRedirect();
        $this->assertDatabaseMissing('hospital_facilities', ['id' => $facility->id]);
    }
}
