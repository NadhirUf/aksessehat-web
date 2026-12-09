@props([
    'visit',
    'phraseTemplates',
    'action',
    'canSend' => false,
    'title' => 'Percakapan Tertulis',
    'emptyText' => 'Belum ada pesan untuk kunjungan ini.',
    'placeholder' => 'Tulis pesan singkat dan jelas...',
])

<section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-6">
    <div class="flex items-center gap-3">
        <svg class="w-6 h-6 text-teal-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2v10z" />
        </svg>
        <h2 class="text-xl font-semibold text-slate-900">
            {{ $title }}
        </h2>
    </div>

    @if ($visit->messages->isEmpty())
        <p class="text-lg text-slate-700 leading-relaxed">
            {{ $emptyText }}
        </p>
    @else
        <div class="space-y-3" aria-label="Riwayat percakapan">
            @foreach ($visit->messages as $message)
                @php
                    $isOwn = (int) $message->user_id === (int) Auth::id();
                @endphp
                <div class="{{ $isOwn ? 'ms-auto bg-teal-50 border-2 border-teal-700' : 'me-auto bg-slate-100 border-2 border-slate-400' }} w-full sm:w-[86%] rounded-xl p-4 space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-base font-semibold {{ $isOwn ? 'text-teal-950' : 'text-slate-800' }}">
                        <span>
                            {{ $message->senderLabelFor(Auth::user()) }}
                        </span>
                        <span class="tabular-nums text-slate-700 font-medium">
                            {{ $message->created_at->format('d-m-Y H:i') }}
                        </span>
                    </div>
                    <p class="text-xl font-normal text-slate-900 leading-relaxed whitespace-pre-line">
                        {{ $message->body }}
                    </p>
                </div>
            @endforeach
        </div>
    @endif

    @if ($canSend)
        <form method="POST" action="{{ $action }}" class="space-y-6 pt-2 border-t border-slate-200">
            @csrf

            @if ($phraseTemplates->isNotEmpty())
                <div class="space-y-3">
                    <p class="text-lg font-semibold text-slate-900">
                        Pilih frasa cepat (langsung kirim)
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ($phraseTemplates as $phrase)
                            <button
                                type="submit"
                                name="phrase_template_id"
                                value="{{ $phrase->id }}"
                                formnovalidate
                                class="flex flex-col items-start justify-center gap-1 text-left min-h-[56px] px-4 py-3 bg-white border-2 border-slate-700 rounded-xl text-slate-900 hover:bg-teal-50 hover:border-teal-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                            >
                                <span class="text-base font-medium text-teal-800">
                                    {{ \App\Models\PhraseTemplate::CATEGORIES[$phrase->category] ?? ucfirst($phrase->category) }}
                                </span>
                                <span class="text-lg font-semibold leading-snug">
                                    {{ $phrase->text }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('phrase_template_id')" class="mt-2" />
                </div>
            @endif

            <div>
                <x-input-label for="body" value="Atau tulis pesan sendiri" class="text-lg font-semibold text-slate-900" />
                <textarea
                    id="body"
                    name="body"
                    rows="3"
                    class="mt-2 block w-full min-h-[108px] text-lg px-4 py-3 border-2 border-slate-500 rounded-lg shadow-sm text-slate-900 bg-white placeholder:text-slate-500 focus:border-teal-700 focus:ring-2 focus:ring-teal-600"
                    placeholder="{{ $placeholder }}"
                >{{ old('body') }}</textarea>
                <x-input-error :messages="$errors->get('body')" class="mt-2" />
            </div>

            <x-primary-button class="w-full sm:w-auto min-h-[52px] px-6 py-3">
                Kirim Pesan
            </x-primary-button>
        </form>
    @else
        <div class="border-2 border-slate-300 bg-slate-100 rounded-xl p-4">
            <p class="text-lg font-medium text-slate-900">
                Pesan tidak dapat dikirim karena kunjungan sudah selesai atau dibatalkan.
            </p>
        </div>
    @endif
</section>
