@props([
    'visit',
    'phraseTemplates',
    'action',
    'canSend' => false,
    'title' => 'Percakapan Tertulis',
    'emptyText' => 'Belum ada pesan untuk kunjungan ini.',
    'placeholder' => 'Tulis pesan singkat dan jelas...',
])

@php
    $availableCategories = $phraseTemplates
        ->pluck('category')
        ->unique()
        ->values();
@endphp

<section id="percakapan-tertulis" class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-3">
            <svg class="w-6 h-6 text-[#115E59] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2v10z" />
            </svg>
            <h2 class="text-xl font-bold text-slate-900">
                {{ $title }}
            </h2>
        </div>

        <a
            href="{{ url()->current() }}#percakapan-tertulis"
            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-4 py-2 rounded-lg bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
        >
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <span>Muat Ulang Pesan</span>
        </a>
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
                <div class="{{ $isOwn ? 'ms-auto bg-teal-50 border-2 border-[#115E59]' : 'me-auto bg-slate-100 border-2 border-slate-400' }} w-full sm:w-[86%] rounded-xl p-4 space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-base font-semibold {{ $isOwn ? 'text-[#115E59]' : 'text-slate-800' }}">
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
        <form method="POST" action="{{ $action }}" class="space-y-6 pt-4 border-t border-[#E2E8F0]">
            @csrf

            @if ($phraseTemplates->isNotEmpty())
                <div
                    x-data="{
                        selectedCategory: 'semua',
                        categories: @js(array_merge(['semua'], $availableCategories->all())),
                        moveCategory(delta) {
                            const idx = this.categories.indexOf(this.selectedCategory);
                            const nextIdx = (idx + delta + this.categories.length) % this.categories.length;
                            this.selectedCategory = this.categories[nextIdx];
                            this.$nextTick(() => {
                                const el = this.$refs['cat_' + this.selectedCategory];
                                if (el) el.focus();
                            });
                        }
                    }"
                    class="space-y-4"
                >
                    <p class="text-lg font-bold text-slate-900">
                        Pilih frasa cepat (langsung kirim)
                    </p>

                    @if ($availableCategories->count() > 1)
                        <div
                            role="tablist"
                            aria-label="Filter kategori frasa cepat"
                            class="flex flex-wrap gap-2"
                        >
                            <button
                                type="button"
                                x-ref="cat_semua"
                                role="tab"
                                :aria-selected="(selectedCategory === 'semua').toString()"
                                :tabindex="selectedCategory === 'semua' ? 0 : -1"
                                @click="selectedCategory = 'semua'"
                                @keydown.arrow-right.prevent="moveCategory(1)"
                                @keydown.arrow-left.prevent="moveCategory(-1)"
                                :class="selectedCategory === 'semua'
                                    ? 'bg-[#115E59] text-white border-[#115E59]'
                                    : 'bg-white text-slate-900 border-slate-300 hover:bg-slate-100'"
                                class="inline-flex items-center gap-1.5 min-h-[48px] px-4 py-2 rounded-lg border-2 text-base font-semibold focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                            >
                                <span>Semua</span>
                            </button>

                            @foreach ($availableCategories as $cat)
                                <button
                                    type="button"
                                    x-ref="cat_{{ $cat }}"
                                    role="tab"
                                    :aria-selected="(selectedCategory === '{{ $cat }}').toString()"
                                    :tabindex="selectedCategory === '{{ $cat }}' ? 0 : -1"
                                    @click="selectedCategory = '{{ $cat }}'"
                                    @keydown.arrow-right.prevent="moveCategory(1)"
                                    @keydown.arrow-left.prevent="moveCategory(-1)"
                                    :class="selectedCategory === '{{ $cat }}'
                                        ? 'bg-[#115E59] text-white border-[#115E59]'
                                        : 'bg-white text-slate-900 border-slate-300 hover:bg-slate-100'"
                                    class="inline-flex items-center gap-1.5 min-h-[48px] px-4 py-2 rounded-lg border-2 text-base font-semibold focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                                >
                                    <span>{{ \App\Models\PhraseTemplate::CATEGORIES[$cat] ?? ucfirst($cat) }}</span>
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ($phraseTemplates as $phrase)
                            <button
                                type="submit"
                                name="phrase_template_id"
                                value="{{ $phrase->id }}"
                                formnovalidate
                                x-show="selectedCategory === 'semua' || selectedCategory === '{{ $phrase->category }}'"
                                class="flex flex-col items-start justify-center gap-1 text-left min-h-[56px] px-4 py-3 bg-[#FAFAF8] border-2 border-[#115E59] rounded-xl text-slate-900 hover:bg-teal-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                            >
                                <span class="text-base font-semibold text-[#115E59]">
                                    {{ \App\Models\PhraseTemplate::CATEGORIES[$phrase->category] ?? ucfirst($phrase->category) }}
                                </span>
                                <span class="text-lg font-bold leading-snug">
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
                    class="mt-2 block w-full min-h-[108px] text-lg px-4 py-3 border-2 border-slate-500 rounded-lg shadow-sm text-slate-900 bg-white placeholder:text-slate-500 focus:border-[#115E59] focus:ring-2 focus:ring-[#115E59]"
                    placeholder="{{ $placeholder }}"
                >{{ old('body') }}</textarea>
                <x-input-error :messages="$errors->get('body')" class="mt-2" />
            </div>

            <x-primary-button class="w-full sm:w-auto min-h-[52px] px-6 py-3 gap-2">
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z" />
                </svg>
                <span>Kirim Pesan</span>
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
