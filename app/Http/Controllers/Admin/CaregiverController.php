<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserAccountRequest;
use App\Http\Requests\Admin\UpdateUserAccountRequest;
use App\Models\Message;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class CaregiverController extends Controller
{
    /**
     * @return array<string, string>
     */
    private function meta(): array
    {
        return [
            'key' => 'pendamping',
            'label' => 'Pendamping',
            'routeBase' => 'admin.pendamping',
        ];
    }

    public function index(): View
    {
        $accounts = User::query()
            ->where('role', 'pendamping')
            ->withCount('patients')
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
            'patients' => collect(),
        ]);
    }

    public function store(StoreUserAccountRequest $request): RedirectResponse
    {
        $account = new User([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => Hash::make($request->validated('password')),
        ]);
        $account->role = 'pendamping';
        $account->email_verified_at = now();
        $account->save();

        return redirect()
            ->route('admin.pendamping.index')
            ->with('status', 'Akun pendamping berhasil ditambahkan.');
    }

    public function edit(User $pendamping): View
    {
        abort_unless($pendamping->role === 'pendamping', 404);

        return view('admin.accounts.edit', [
            'account' => $pendamping,
            'meta' => $this->meta(),
            'patients' => collect(),
        ]);
    }

    public function update(UpdateUserAccountRequest $request, User $pendamping): RedirectResponse
    {
        abort_unless($pendamping->role === 'pendamping', 404);

        $pendamping->name = $request->validated('name');
        $pendamping->email = $request->validated('email');

        if ($request->filled('password')) {
            $pendamping->password = Hash::make($request->validated('password'));
        }

        $pendamping->save();

        return redirect()
            ->route('admin.pendamping.index')
            ->with('status', 'Akun pendamping berhasil diperbarui.');
    }

    public function destroy(User $pendamping): RedirectResponse
    {
        abort_unless($pendamping->role === 'pendamping', 404);

        $hasData = $pendamping->patients()->exists()
            || Patient::query()->where('created_by', $pendamping->id)->exists()
            || Message::query()->where('user_id', $pendamping->id)->exists();

        if ($hasData) {
            return redirect()
                ->route('admin.pendamping.index')
                ->with('error', 'Akun pendamping ini masih punya data pasien atau pesan, sehingga tidak dapat dihapus.');
        }

        $pendamping->delete();

        return redirect()
            ->route('admin.pendamping.index')
            ->with('status', 'Akun pendamping berhasil dihapus.');
    }
}
