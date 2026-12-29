<?php

namespace Database\Seeders;

use App\Models\Hospital;
use App\Models\Patient;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $firstHospital = Hospital::query()->orderBy('id')->firstOrFail();
        $otherHospital = Hospital::query()
            ->where('id', '!=', $firstHospital->id)
            ->orderBy('id')
            ->firstOrFail();

        $this->makeUser('Admin Contoh', 'admin@aksessehat.test', 'admin');
        $this->makeUser('Petugas Contoh', 'petugas@aksessehat.test', 'petugas', $firstHospital->id);
        $pendamping = $this->makeUser('Pendamping Contoh', 'pendamping@aksessehat.test', 'pendamping');
        $pasienUser = $this->makeUser('Pasien Contoh', 'pasien@aksessehat.test', 'pasien');

        // Data demo fiktif untuk latihan tim
        $patient = Patient::firstWhere('name', 'Pasien Contoh');

        if (! $patient) {
            $patient = new Patient(['name' => 'Pasien Contoh', 'birth_date' => '1995-05-17']);
            $patient->created_by = $pendamping->id;
            $patient->user_id = $pasienUser->id;
            $patient->save();
        } elseif ((int) $patient->user_id !== (int) $pasienUser->id) {
            $patient->user_id = $pasienUser->id;
            $patient->save();
        }

        $patient->caregivers()->syncWithoutDetaching([$pendamping->id]);

        $patient->communicationProfile()->updateOrCreate([], [
            'disability_types' => ['tuli'],
            'preferred_methods' => ['bisindo', 'tulisan'],
            'needs_interpreter' => true,
            'needs_companion' => false,
            'notes' => 'Data contoh fiktif.',
        ]);

        // 2 kunjungan contoh di RS pertama (besok dan lusa)
        $visitTomorrow = $this->seedVisit(
            $patient,
            $firstHospital,
            'Poli Umum',
            now()->addDay()->setTime(9, 0),
            'Kunjungan contoh besok.',
            [
                'doctor_name' => 'dr. Rina Kusuma, Sp.PD',
                'room_name' => 'Ruang Poli Umum 2 (Lantai 1)',
                'guarantor' => 'BPJS Kesehatan',
                'companion_staff_name' => 'Petugas Contoh (JBI)',
            ]
        );
        $this->seedInterpreterRequest($visitTomorrow);

        $visitDayAfter = $this->seedVisit(
            $patient,
            $firstHospital,
            'Poli THT',
            now()->addDays(2)->setTime(10, 0),
            'Kunjungan contoh lusa.',
            [
                'doctor_name' => 'dr. Hendra Wijaya, Sp.THT-KL',
                'room_name' => 'Ruang Poli THT 1 (Lantai 2)',
                'guarantor' => 'BPJS Kesehatan',
                'companion_staff_name' => 'Petugas Contoh',
            ]
        );
        $this->seedInterpreterRequest($visitDayAfter);

        // 1 kunjungan contoh di RS lain untuk menguji pembatasan akses petugas
        $this->seedVisit(
            $patient,
            $otherHospital,
            'Poli Mata',
            now()->addDays(3)->setTime(11, 0),
            'Kunjungan contoh di RS lain.',
            [
                'doctor_name' => 'dr. Sari Pratama, Sp.M',
                'room_name' => 'Ruang Poli Mata 3 (Lantai 1)',
                'guarantor' => 'Umum / Mandiri',
            ]
        );
    }

    private function makeUser(string $name, string $email, string $role, ?int $hospitalId = null): User
    {
        $user = User::firstOrNew(['email' => $email]);

        $user->forceFill([
            'name' => $name,
            'role' => $role,
            'hospital_id' => $hospitalId,
            'password' => 'password',
            'email_verified_at' => now(),
        ])->save();

        return $user;
    }

    /**
     * @param array<string, string|null> $extra
     */
    private function seedVisit(
        Patient $patient,
        Hospital $hospital,
        string $department,
        Carbon $scheduledAt,
        string $notes,
        array $extra = []
    ): Visit {
        $visit = Visit::query()
            ->where('patient_id', $patient->id)
            ->where('hospital_id', $hospital->id)
            ->where('department', $department)
            ->first();

        if (! $visit) {
            $visit = new Visit;
            $visit->forceFill([
                'patient_id' => $patient->id,
                'hospital_id' => $hospital->id,
                'department' => $department,
                'scheduled_at' => $scheduledAt,
                'status' => Visit::STATUS_TERJADWAL,
                'notes' => $notes,
                ...$extra,
            ])->save();

            return $visit;
        }

        $visit->forceFill([
            'scheduled_at' => $scheduledAt,
            'notes' => $notes,
            'doctor_name' => $visit->doctor_name ?: ($extra['doctor_name'] ?? null),
            'room_name' => $visit->room_name ?: ($extra['room_name'] ?? null),
            'guarantor' => $visit->guarantor ?: ($extra['guarantor'] ?? 'Umum / Mandiri'),
            'companion_staff_name' => $visit->companion_staff_name ?: ($extra['companion_staff_name'] ?? null),
        ])->save();

        return $visit;
    }

    private function seedInterpreterRequest(Visit $visit): void
    {
        $existing = $visit->serviceRequests()
            ->where('type', 'juru_bahasa_isyarat')
            ->first();

        if (! $existing) {
            $request = new ServiceRequest;
            $request->forceFill([
                'visit_id' => $visit->id,
                'type' => 'juru_bahasa_isyarat',
                'status' => ServiceRequest::STATUS_DIMINTA,
                'notes' => 'Permintaan layanan contoh.',
            ])->save();
        }
    }
}
