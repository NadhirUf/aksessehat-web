<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WelcomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_welcome_page_with_login_and_register_links(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(route('login'), false);
        $response->assertSee(route('register'), false);
        $response->assertSee('Daftar sebagai Pendamping');
        $response->assertSee('Sudah punya akun? Masuk');
        $response->assertSee('Profil komunikasi');
        $response->assertSee('Permintaan layanan sebelum datang');
        $response->assertSee('Chat tertulis dengan Frasa Cepat');
        $response->assertSee('Ukuran teks normal');
        $response->assertSee('Ukuran teks lebih besar');
        $response->assertDontSee('Buka Dashboard');
        $response->assertDontSee(route('dashboard'), false);
    }

    public function test_authenticated_users_of_all_roles_see_dashboard_link_on_welcome_page(): void
    {
        $roles = ['admin', 'petugas', 'pendamping', 'pasien'];

        foreach ($roles as $role) {
            $user = User::factory()->create(['role' => $role]);

            $response = $this->actingAs($user)->get('/');

            $response->assertOk();
            $response->assertSee(route('dashboard'), false);
            $response->assertSee('Buka Dashboard');
            $response->assertDontSee('Daftar sebagai Pendamping');
            $response->assertDontSee('Sudah punya akun? Masuk');
        }
    }
}
