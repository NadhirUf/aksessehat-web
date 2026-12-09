<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStaffRequest;
use App\Http\Requests\Admin\UpdateStaffRequest;
use App\Models\Hospital;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(): View
    {
        $staffList = User::query()
            ->where('role', 'petugas')
            ->with('hospital')
            ->orderBy('name')
            ->get();

        return view('admin.staff.index', compact('staffList'));
    }

    public function create(): View
    {
        $hospitals = Hospital::query()->orderBy('name')->get();

        return view('admin.staff.create', compact('hospitals'));
    }

    public function store(StoreStaffRequest $request): RedirectResponse
    {
        $staff = new User([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => Hash::make($request->validated('password')),
        ]);
        $staff->role = 'petugas';
        $staff->hospital_id = (int) $request->validated('hospital_id');
        $staff->email_verified_at = now();
        $staff->save();

        return redirect()
            ->route('admin.petugas.index')
            ->with('status', 'Akun petugas berhasil ditambahkan.');
    }

    public function edit(Request $request, User $petugas): View|RedirectResponse
    {
        if ($redirect = $this->guardManageableStaff($request->user(), $petugas)) {
            return $redirect;
        }

        $hospitals = Hospital::query()->orderBy('name')->get();

        return view('admin.staff.edit', [
            'staff' => $petugas,
            'hospitals' => $hospitals,
        ]);
    }

    public function update(UpdateStaffRequest $request, User $petugas): RedirectResponse
    {
        if ($redirect = $this->guardManageableStaff($request->user(), $petugas)) {
            return $redirect;
        }

        $petugas->name = $request->validated('name');
        $petugas->email = $request->validated('email');

        if ($request->filled('password')) {
            $petugas->password = Hash::make($request->validated('password'));
        }

        $petugas->role = 'petugas';
        $petugas->hospital_id = (int) $request->validated('hospital_id');
        $petugas->save();

        return redirect()
            ->route('admin.petugas.index')
            ->with('status', 'Akun petugas berhasil diperbarui.');
    }

    public function destroy(Request $request, User $petugas): RedirectResponse
    {
        if ($redirect = $this->guardManageableStaff($request->user(), $petugas)) {
            return $redirect;
        }

        $petugas->delete();

        return redirect()
            ->route('admin.petugas.index')
            ->with('status', 'Akun petugas berhasil dihapus.');
    }

    private function guardManageableStaff(User $actor, User $target): ?RedirectResponse
    {
        if ($target->id === $actor->id) {
            return redirect()
                ->route('admin.petugas.index')
                ->with('error', 'Anda tidak dapat menghapus atau mengubah akun Anda sendiri.');
        }

        if ($target->role !== 'petugas') {
            abort(404);
        }

        return null;
    }
}
