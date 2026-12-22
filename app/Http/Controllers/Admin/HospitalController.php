<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HospitalRequest;
use App\Models\Hospital;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HospitalController extends Controller
{
    public function index(): View
    {
        $hospitals = Hospital::query()
            ->with('facilities')
            ->withCount(['staff', 'visits'])
            ->orderBy('name')
            ->get();

        return view('admin.hospitals.index', compact('hospitals'));
    }

    public function create(): View
    {
        return view('admin.hospitals.create');
    }

    public function store(HospitalRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $hospital = Hospital::create($this->hospitalAttributes($request));

            $this->syncFacilities($hospital, $request);
        });

        return redirect()
            ->route('admin.rumah-sakit.index')
            ->with('status', 'Rumah sakit berhasil ditambahkan.');
    }

    public function edit(Hospital $hospital): View
    {
        $hospital->load('facilities');

        return view('admin.hospitals.edit', compact('hospital'));
    }

    public function update(HospitalRequest $request, Hospital $hospital): RedirectResponse
    {
        DB::transaction(function () use ($request, $hospital): void {
            $hospital->update($this->hospitalAttributes($request));

            $hospital->facilities()->delete();
            $this->syncFacilities($hospital, $request);
        });

        return redirect()
            ->route('admin.rumah-sakit.index')
            ->with('status', 'Data rumah sakit berhasil diperbarui.');
    }

    public function destroy(Hospital $hospital): RedirectResponse
    {
        $hasVisits = $hospital->visits()->exists();
        $hasStaff = $hospital->staff()->exists();

        if ($hasVisits || $hasStaff) {
            $reason = match (true) {
                $hasVisits && $hasStaff => 'kunjungan dan petugas',
                $hasVisits => 'kunjungan',
                default => 'petugas',
            };

            return redirect()
                ->route('admin.rumah-sakit.index')
                ->with('error', "Rumah sakit tidak dapat dihapus karena masih memiliki {$reason}.");
        }

        $hospital->delete();

        return redirect()
            ->route('admin.rumah-sakit.index')
            ->with('status', 'Rumah sakit berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function hospitalAttributes(HospitalRequest $request): array
    {
        return [
            'name' => $request->validated('name'),
            'address' => $request->validated('address'),
            'city' => $request->validated('city'),
            'phone' => $request->validated('phone'),
            'latitude' => $request->validated('latitude'),
            'longitude' => $request->validated('longitude'),
        ];
    }

    private function syncFacilities(Hospital $hospital, HospitalRequest $request): void
    {
        $facilities = $request->validated('facilities', []);

        if (! is_array($facilities)) {
            return;
        }

        foreach ($facilities as $facility) {
            if (! is_array($facility)) {
                continue;
            }

            $name = trim((string) ($facility['name'] ?? ''));

            if ($name === '') {
                continue;
            }

            $hospital->facilities()->create([
                'name' => $name,
                'is_available' => (bool) ($facility['is_available'] ?? false),
            ]);
        }
    }
}
