<?php

namespace Tests\Feature;

use App\Models\Hospital;
use App\Models\Patient;
use App\Models\PhraseTemplate;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UxOverhaulTest extends TestCase
{
    use RefreshDatabase;

    public function test_pendamping_dashboard_displays_guided_steps_upcoming_visits_and_text_controls(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $hospital = Hospital::create(['name' => 'RS Contoh UX', 'address' => 'Jl. Contoh No. 1', 'city' => 'Surabaya', 'is_active' => true]);

        $patient = new Patient(['name' => 'Budi UX']);
        $patient->created_by = $pendamping->id;
        $patient->save();
        $patient->caregivers()->attach($pendamping->id);
        $patient->communicationProfile()->create([
            'disability_types' => ['tuli'],
            'preferred_methods' => ['bisindo', 'teks_besar'],
            'needs_interpreter' => true,
            'needs_companion' => true,
            'notes' => 'Gunakan teks besar.',
        ]);

        $visit = new Visit([
            'hospital_id' => $hospital->id,
            'scheduled_at' => now()->addDay(),
            'department' => 'Poli Umum',
        ]);
        $visit->patient_id = $patient->id;
        $visit->status = Visit::STATUS_TERJADWAL;
        $visit->save();

        $response = $this->actingAs($pendamping)->get(route('pendamping.dashboard'));

        $response->assertOk();
        $response->assertSee('Ukuran teks normal');
        $response->assertSee('Ukuran teks lebih besar');
        $response->assertSee('Panduan 3 Langkah');
        $response->assertSee('Kunjungan Terdekat');
        $response->assertSee('RS Contoh UX');
        $response->assertSee(route('pendamping.kunjungan.show', $visit));
    }

    public function test_pasien_dashboard_displays_upcoming_visit_and_fullscreen_communication_card(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $pasienUser = User::factory()->create(['role' => 'pasien']);
        $hospital = Hospital::create(['name' => 'RS Pasien UX', 'address' => 'Jl. Contoh No. 2', 'city' => 'Bandung', 'is_active' => true]);

        $patient = new Patient(['name' => 'Sari UX']);
        $patient->created_by = $pendamping->id;
        $patient->user_id = $pasienUser->id;
        $patient->save();
        $patient->communicationProfile()->create([
            'disability_types' => ['tuli'],
            'preferred_methods' => ['bisindo'],
            'needs_interpreter' => true,
            'needs_companion' => false,
            'notes' => 'Tulis pesan dengan jelas.',
        ]);

        $visit = new Visit([
            'hospital_id' => $hospital->id,
            'scheduled_at' => now()->addDay(),
            'department' => 'Poli Mata',
        ]);
        $visit->patient_id = $patient->id;
        $visit->status = Visit::STATUS_TERJADWAL;
        $visit->save();

        $response = $this->actingAs($pasienUser)->get(route('pasien.dashboard'));

        $response->assertOk();
        $response->assertSee('Kunjungan Terdekat Saya');
        $response->assertSee('RS Pasien UX');
        $response->assertSee('Kartu Profil Komunikasi Saya');
        $response->assertSee('Perbesar untuk Ditunjukkan');
        $response->assertSee(route('pasien.kunjungan.show', $visit));
    }

    public function test_visit_show_displays_quick_jump_fullscreen_card_category_filter_and_confirm_modal(): void
    {
        $pendamping = User::factory()->create(['role' => 'pendamping']);
        $hospital = Hospital::create(['name' => 'RS Detail UX', 'address' => 'Jl. Contoh No. 3', 'city' => 'Semarang', 'is_active' => true]);

        $patient = new Patient(['name' => 'Andi UX']);
        $patient->created_by = $pendamping->id;
        $patient->save();
        $patient->caregivers()->attach($pendamping->id);
        $patient->communicationProfile()->create([
            'disability_types' => ['tuli'],
            'preferred_methods' => ['bisindo', 'teks_besar'],
            'needs_interpreter' => true,
            'needs_companion' => true,
            'notes' => 'Catatan jelas.',
        ]);

        $visit = new Visit([
            'hospital_id' => $hospital->id,
            'scheduled_at' => now()->addDay(),
            'department' => 'Poli THT',
        ]);
        $visit->patient_id = $patient->id;
        $visit->status = Visit::STATUS_TERJADWAL;
        $visit->save();

        PhraseTemplate::create(['category' => 'keluhan', 'text' => 'Saya merasa pusing.', 'is_active' => true]);
        PhraseTemplate::create(['category' => 'bantuan', 'text' => 'Saya membutuhkan juru bahasa isyarat.', 'is_active' => true]);

        $response = $this->actingAs($pendamping)->get(route('pendamping.kunjungan.show', $visit));

        $response->assertOk();
        $response->assertSee('Lompat cepat di halaman kunjungan');
        $response->assertSee('Perbesar untuk Ditunjukkan');
        $response->assertSee('Muat Ulang Pesan');
        $response->assertSee('Filter kategori frasa cepat');
        $response->assertSee('Batalkan Kunjungan Ini?');
        $response->assertDontSee('return confirm(', false);
    }
}
