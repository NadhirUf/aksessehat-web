<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePetugasRequest;
use App\Http\Requests\UpdatePetugasRequest;
use App\Models\Hospital;
use App\Models\Message;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PetugasController extends Controller
{
    public function index(Request $request): View
    {
        $petugas = User::query()
            ->where('role', 'petugas')
            ->with('hospital')
            ->when($request->query('q'), function ($query, $searchTerm): void {
                $query->where(function ($userQuery) use ($searchTerm): void {
                    $userQuery->where('name', 'like', "%{$searchTerm}%")
                        ->orWhere('email', 'like', "%{$searchTerm}%")
                        ->orWhereHas('hospital', fn ($hospitalQuery) => $hospitalQuery->where('name', 'like', "%{$searchTerm}%"));
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('petugas.index', compact('petugas'));
    }

    public function create(): View
    {
        $hospitals = Hospital::query()->orderBy('name')->get();

        return view('petugas.create', compact('hospitals'));
    }

    public function store(StorePetugasRequest $request): RedirectResponse
    {
        $petugas = new User;
        $petugas->forceFill([
            ...$request->petugasData(),
            'role' => 'petugas',
            'email_verified_at' => now(),
        ])->save();

        return redirect()->route('petugas.index')->with('status', 'Akun petugas berhasil ditambahkan.');
    }

    public function show(User $petugas): View
    {
        abort_unless($petugas->role === 'petugas', 404);
        $petugas->load('hospital');

        return view('petugas.show', ['petugas' => $petugas]);
    }

    public function edit(User $petugas): View
    {
        abort_unless($petugas->role === 'petugas', 404);
        $hospitals = Hospital::query()->orderBy('name')->get();

        return view('petugas.edit', ['petugas' => $petugas, 'hospitals' => $hospitals]);
    }

    public function update(UpdatePetugasRequest $request, User $petugas): RedirectResponse
    {
        abort_unless($petugas->role === 'petugas', 404);
        $petugas->forceFill($request->petugasData())->save();

        return redirect()->route('petugas.show', $petugas)->with('status', 'Data petugas berhasil diperbarui.');
    }

    public function destroy(User $petugas): RedirectResponse
    {
        abort_unless($petugas->role === 'petugas', 404);

        if (Message::query()->where('user_id', $petugas->id)->exists() || Patient::query()->where('created_by', $petugas->id)->exists()) {
            return redirect()->route('petugas.index')
                ->with('error', 'Akun petugas masih terkait dengan data pasien atau riwayat pesan sehingga belum bisa dihapus.');
        }

        $petugas->delete();

        return redirect()->route('petugas.index')->with('status', 'Akun petugas berhasil dihapus.');
    }
}
