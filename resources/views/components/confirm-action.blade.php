@props([
    'action',
    'method' => 'POST',
    'buttonText',
    'confirmTitle' => 'Konfirmasi Tindakan',
    'confirmMessage' => 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
    'confirmLabel' => 'Ya, Lanjutkan',
    'cancelLabel' => 'Batal',
    'buttonClass' => 'w-full sm:w-auto min-h-[48px] px-5 py-3',
])

<div x-data="{ open: false }" @keydown.escape.window="open = false" class="inline-block w-full sm:w-auto">
    <form x-ref="confirmForm" method="POST" action="{{ $action }}" class="inline">
        @csrf
        @if (strtoupper($method) !== 'POST')
            @method($method)
        @endif

        {{-- Tombol buka dialog saat JS aktif --}}
        <button
            type="button"
            hidden
            :hidden="false"
            x-show="true"
            style="display: none;"
            @click="open = true; $nextTick(() => $refs.cancelBtn?.focus())"
            class="inline-flex items-center justify-center gap-2 {{ $buttonClass }} bg-rose-700 border border-transparent rounded-lg font-semibold text-base text-white hover:bg-rose-800 active:bg-rose-900 focus:outline-none focus-visible:ring-4 focus-visible:ring-rose-600 focus-visible:ring-offset-2 transition-colors duration-150"
        >
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <span>{{ $buttonText }}</span>
        </button>

        {{-- Fallback submit langsung bila JS nonaktif --}}
        <noscript>
            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 {{ $buttonClass }} bg-rose-700 border border-transparent rounded-lg font-semibold text-base text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-rose-600 focus-visible:ring-offset-2"
            >
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <span>{{ $buttonText }}</span>
            </button>
        </noscript>
    </form>

    {{-- Dialog konfirmasi di dalam halaman --}}
    <div
        x-show="open"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-labelledby="confirm-title-{{ md5($action . $buttonText) }}"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/75"
    >
        <div
            @click.outside="open = false"
            class="w-full max-w-md bg-white border-2 border-slate-700 rounded-2xl p-6 space-y-5"
        >
            <div class="flex items-start gap-3">
                <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-rose-50 border-2 border-rose-700 text-rose-800 shrink-0">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                    </svg>
                </span>
                <div class="space-y-1.5">
                    <h3 id="confirm-title-{{ md5($action . $buttonText) }}" class="text-xl font-bold text-slate-900">
                        {{ $confirmTitle }}
                    </h3>
                    <p class="text-base text-slate-800 leading-relaxed">
                        {{ $confirmMessage }}
                    </p>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-2">
                <button
                    type="button"
                    x-ref="cancelBtn"
                    @click="open = false"
                    class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 bg-white border-2 border-slate-700 rounded-lg text-base font-semibold text-slate-900 hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                >
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    <span>{{ $cancelLabel }}</span>
                </button>

                <button
                    type="button"
                    @click="$refs.confirmForm.submit()"
                    class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 bg-rose-700 border border-transparent rounded-lg text-base font-semibold text-white hover:bg-rose-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-rose-600 focus-visible:ring-offset-2"
                >
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ $confirmLabel }}</span>
                </button>
            </div>
        </div>
    </div>
</div>
