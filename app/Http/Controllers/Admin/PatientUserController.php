<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserAccountRequest;
use App\Http\Requests\Admin\UpdateUserAccountRequest;
use App\Models\Message;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PatientUserController extends Controller
{
    /**
     * @return array<string, string>
     */
    private function meta(): array
    {
        return [
            'key' => 'pasien',
            'label' => 'Pasien',
            'routeBase' => 'admin.pasien',
        ];
    }

    public function index(): View
    {
        $accounts = User::query()
            ->where('role', 'pasien')
            ->with('patientProfile')
            ->orderBy('name')
            ->get();

        return view('admin.accounts.index', [
            'accounts' => $accounts,
            'meta' => $this->meta(),
        ]);
    }

    public function create(): View
    {
        return view('admin.accounts.create', [
            'meta' => $this->meta(),
            'patients' => Patient::query()->whereNull('user_id')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreUserAccountRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $account = new User([
                'name' => $request->validated('name'),
                'email' => $request->validated('email'),
                'password' => Hash::make($request->validated('password')),
            ]);
            $account->role = 'pasien';
            $account->email_verified_at = now();
            $account->save();

            if ($request->validated('patient_id')) {
                Patient::query()
                    ->whereKey($request->validated('patient_id'))
                    ->whereNull('user_id')
                    ->update(['user_id' => $account->id]);
            }
        });

        return redirect()
            ->route('admin.pasien.index')
            ->with('status', 'Akun pasien berhasil ditambahkan.');
    }

    public function edit(User $pasien): View
    {
        abort_unless($pasien->role === 'pasien', 404);

        return view('admin.accounts.edit', [
            'account' => $pasien,
            'meta' => $this->meta(),
            'patients' => collect(),
        ]);
    }

    public function update(UpdateUserAccountRequest $request, User $pasien): RedirectResponse
    {
        abort_unless($pasien->role === 'pasien', 404);

        $pasien->name = $request->validated('name');
        $pasien->email = $request->validated('email');

        if ($request->filled('password')) {
            $pasien->password = Hash::make($request->validated('password'));
        }

        $pasien->save();

        return redirect()
            ->route('admin.pasien.index')
            ->with('status', 'Akun pasien berhasil diperbarui.');
    }

    public function destroy(User $pasien): RedirectResponse
    {
        abort_unless($pasien->role === 'pasien', 404);

        if (Message::query()->where('user_id', $pasien->id)->exists()) {
            return redirect()
                ->route('admin.pasien.index')
                ->with('error', 'Akun pasien ini sudah punya riwayat pesan, sehingga tidak dapat dihapus.');
        }

        DB::transaction(function () use ($pasien): void {
            Patient::query()->where('user_id', $pasien->id)->update(['user_id' => null]);
            $pasien->delete();
        });

        return redirect()
            ->route('admin.pasien.index')
            ->with('status', 'Akun pasien berhasil dihapus. Data pasiennya tetap tersimpan.');
    }
}
