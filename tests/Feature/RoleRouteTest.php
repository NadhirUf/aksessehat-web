<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleRouteTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save(); // role sengaja tidak fillable

        return $user;
    }

    public function test_dashboard_redirects_by_role(): void
    {
        foreach (['petugas', 'pendamping'] as $role) {
            $this->actingAs($this->userWithRole($role))
                ->get('/dashboard')
                ->assertRedirect(route("$role.dashboard"));
        }
    }

    public function test_each_role_only_opens_its_own_dashboard(): void
    {
        $petugas = $this->userWithRole('petugas');

        $this->actingAs($petugas)->get('/petugas/dashboard')->assertOk();
        $this->actingAs($petugas)->get('/pendamping/dashboard')->assertForbidden();
    }
}