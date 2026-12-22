<?php

namespace App\Http\Controllers\Pendamping;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pendamping\StorePatientAccountRequest;
use App\Http\Requests\Pendamping\UpdatePatientAccountPasswordRequest;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

class PatientAccountController extends Controller
{
    public function store(StorePatientAccountRequest $request, Patient $patient): RedirectResponse
    {
        Gate::authorize('update', $patient);

        $created = DB::transaction(function () use ($request, $patient): bool {
            $freshPatient = Patient::query()->lockForUpdate()->findOrFail($patient->id);

            if ($freshPatient->user_id !== null) {
                return false;
            }

            $account = new User([
                'name' => $freshPatient->name,
                'email' => $request->validated('email'),
                'password' => Hash::make($request->validated('password')),
            ]);
            $account->role = 'pasien';
            $account->email_verified_at = now();
            $account->save();

            $freshPatient->user_id = $account->id;
            $freshPatient->save();

            return true;
        });

        if (! $created) {
            return redirect()
                ->route('pendamping.pasien.show', $patient)
                ->with('error', 'Pasien ini sudah memiliki akun.');
        }

        return redirect()
            ->route('pendamping.pasien.show', $patient)
            ->with('status', 'Akun pasien berhasil dibuat.');
    }

    public function updatePassword(UpdatePatientAccountPasswordRequest $request, Patient $patient): RedirectResponse
    {
        Gate::authorize('update', $patient);

        $account = $patient->account;

        if (! $account) {
            return redirect()
                ->route('pendamping.pasien.show', $patient)
                ->with('error', 'Pasien ini belum memiliki akun.');
        }

        $account->password = Hash::make($request->validated('password'));
        $account->save();

        return redirect()
            ->route('pendamping.pasien.show', $patient)
            ->with('status', 'Kata sandi akun pasien berhasil diatur ulang.');
    }

    public function destroy(Patient $patient): RedirectResponse
    {
        Gate::authorize('update', $patient);

        $account = $patient->account;

        if (! $account) {
            return redirect()
                ->route('pendamping.pasien.show', $patient)
                ->with('error', 'Pasien ini belum memiliki akun.');
        }

        if (\App\Models\Message::query()->where('user_id', $account->id)->exists()) {
            return redirect()
                ->route('pendamping.pasien.show', $patient)
                ->with('error', 'Akun pasien ini sudah punya riwayat pesan, sehingga tidak dapat dihapus.');
        }

        DB::transaction(function () use ($patient, $account): void {
            $patient->user_id = null;
            $patient->save();
            $account->delete();
        });

        return redirect()
            ->route('pendamping.pasien.show', $patient)
            ->with('status', 'Akun pasien berhasil dihapus.');
    }
}
