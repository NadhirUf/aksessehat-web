<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PhraseTemplateRequest;
use App\Models\PhraseTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PhraseTemplateController extends Controller
{
    public function index(): View
    {
        $phrases = PhraseTemplate::query()
            ->orderBy('category')
            ->orderBy('id')
            ->get();

        return view('admin.phrases.index', compact('phrases'));
    }

    public function create(): View
    {
        return view('admin.phrases.create');
    }

    public function store(PhraseTemplateRequest $request): RedirectResponse
    {
        PhraseTemplate::create([
            'category' => $request->validated('category'),
            'text' => $request->validated('text'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.frasa.index')
            ->with('status', 'Frasa cepat berhasil ditambahkan.');
    }

    public function edit(PhraseTemplate $frasa): View
    {
        return view('admin.phrases.edit', [
            'phrase' => $frasa,
        ]);
    }

    public function update(PhraseTemplateRequest $request, PhraseTemplate $frasa): RedirectResponse
    {
        $frasa->update([
            'category' => $request->validated('category'),
            'text' => $request->validated('text'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.frasa.index')
            ->with('status', 'Frasa cepat berhasil diperbarui.');
    }

    public function destroy(PhraseTemplate $frasa): RedirectResponse
    {
        $frasa->delete();

        return redirect()
            ->route('admin.frasa.index')
            ->with('status', 'Frasa cepat berhasil dihapus.');
    }
}
