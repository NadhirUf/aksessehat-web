<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HospitalController extends Controller
{
    public function index(Request $request): View
    {
        $hospitals = Hospital::withCount('facilities')
            ->when($request->query('q'), function ($query, $q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")->orWhere('city', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('hospitals.index', compact('hospitals'));
    }

    public function create(): View
    {
        return view('hospitals.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $hospital = Hospital::create($this->validated($request));

        return redirect()->route('hospitals.show', $hospital)
            ->with('status', 'Rumah sakit berhasil ditambahkan.');
    }

    public function show(Hospital $hospital): View
    {
        $hospital->load('facilities');

        return view('hospitals.show', compact('hospital'));
    }

    public function edit(Hospital $hospital): View
    {
        return view('hospitals.edit', compact('hospital'));
    }

    public function update(Request $request, Hospital $hospital): RedirectResponse
    {
        $hospital->update($this->validated($request));

        return redirect()->route('hospitals.show', $hospital)
            ->with('status', 'Data rumah sakit berhasil diperbarui.');
    }

    public function destroy(Hospital $hospital): RedirectResponse
    {
        if ($hospital->visits()->exists() || $hospital->staff()->exists()) {
            return redirect()->route('hospitals.index')
                ->with('error', 'Rumah sakit tidak bisa dihapus karena masih punya kunjungan atau petugas.');
        }

        $hospital->delete();

        return redirect()->route('hospitals.index')
            ->with('status', 'Rumah sakit berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);
    }
}
