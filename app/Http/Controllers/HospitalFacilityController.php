<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use App\Models\HospitalFacility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HospitalFacilityController extends Controller
{
    public function store(Request $request, Hospital $hospital): RedirectResponse
    {
        $hospital->facilities()->create([
            'name' => $request->validate(['name' => ['required', 'string', 'max:255']])['name'],
            'is_available' => $request->boolean('is_available', true),
        ]);

        return redirect()->route('hospitals.show', $hospital)
            ->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function update(Request $request, Hospital $hospital, HospitalFacility $facility): RedirectResponse
    {
        abort_unless($facility->hospital_id === $hospital->id, 404);

        $data = $request->validate(['name' => ['required', 'string', 'max:255']]);
        $facility->update([
            'name' => $data['name'],
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()->route('hospitals.show', $hospital)
            ->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Hospital $hospital, HospitalFacility $facility): RedirectResponse
    {
        abort_unless($facility->hospital_id === $hospital->id, 404);

        $facility->delete();

        return redirect()->route('hospitals.show', $hospital)
            ->with('status', 'Fasilitas berhasil dihapus.');
    }
}
