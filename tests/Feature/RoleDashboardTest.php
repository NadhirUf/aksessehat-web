<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_are_redirected_to_role_dashboard_after_login(): void
    {
        $cases = [
            'admin' => route('admin.dashboard', absolute: false),
            'petugas' => route('petugas.dashboard', absolute: false),
            'pendamping' => route('pendamping.dashboard', absolute: false),
        ];

        foreach ($cases as $role => $expectedPath) {
            $user = User::factory()->create(['role' => $role]);

            $response = $this->post('/login', [
                'email' => $user->email,
                'password' => 'password',
            ]);

            $this->assertAuthenticatedAs($user);
            $response->assertRedirect($expectedPath);

            $this->get($expectedPath)->assertOk();
            $this->post('/logout');
        }
    }

    public function test_users_receive_403_on_other_role_dashboards(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $petugas = User::factory()->create(['role' => 'petugas']);
        $pendamping = User::factory()->create(['role' => 'pendamping']);

        $this->actingAs($pendamping)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($pendamping)->get('/petugas/dashboard')->assertForbidden();

        $this->actingAs($petugas)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($petugas)->get('/pendamping/dashboard')->assertForbidden();

        $this->actingAs($admin)->get('/petugas/dashboard')->assertForbidden();
        $this->actingAs($admin)->get('/pendamping/dashboard')->assertForbidden();
    }

    public function test_default_dashboard_redirects_to_role_dashboard(): void
    {
        $cases = [
            'admin' => route('admin.dashboard', absolute: false),
            'petugas' => route('petugas.dashboard', absolute: false),
            'pendamping' => route('pendamping.dashboard', absolute: false),
        ];

        foreach ($cases as $role => $expectedPath) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)
                ->get('/dashboard')
                ->assertRedirect($expectedPath);
        }
    }
}
