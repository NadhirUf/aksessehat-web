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

    public function test_welcome_page_renders_landing_sections_without_forbidden_promises(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('href="#cara-kerja"', false);
        $response->assertSee('Cara Kerja');
        $response->assertSee('Simulasi tampilan, data contoh');
        $response->assertSee('Miskomunikasi di loket');
        $response->assertSee('Cara kerja: Siapa melakukan apa');
        $response->assertDontSee('Segera hadir');
        $response->assertSee('Mengelola data rumah sakit, akun petugas, pendamping, dan pasien, serta Frasa Cepat.');
        $response->assertSee('Mendaftar sendiri; mengelola data pasien dan profil komunikasinya; membuatkan akun pasien; membuat kunjungan; mengajukan permintaan layanan; ikut chat.');
        $response->assertSee('Masuk dengan akun; melihat kunjungannya; mengajukan, mengubah, atau membatalkan permintaan layanan sendiri; ikut chat.');
        $response->assertSee('Akun dibuat admin; melihat profil komunikasi pasien; memproses dan menyelesaikan permintaan layanan; ikut chat.');
        $response->assertSee('Alur 3 langkah layanan');
        $response->assertSee('Siapkan profil komunikasi');
        $response->assertSee('Ajukan kunjungan dan layanan');
        $response->assertSee('Komunikasi tertulis di rumah sakit');
        $response->assertSee('Demo Frasa Cepat mini');
        $response->assertSee('Simulasi tampilan');
        $response->assertSee('Komitmen aksesibilitas');
        $response->assertDontSee('RS terdekat');
        $response->assertDontSee('sensitivitas suara');
        $response->assertDontSee('sensitivitas cahaya');
        $response->assertDontSee('pesan baru');
    }
}
