<x-app-layout>
    <x-slot name="title">Detail Pasien</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
                Detail Pasien
            </h1>
            <a
                href="{{ route('pendamping.pasien.index') }}"
                class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
            >
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                <span>Kembali ke Daftar</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <x-alert-banner type="status" :message="session('status')" />
            @endif

            @if (session('error'))
                <x-alert-banner type="error" :message="session('error')" />
            @endif

            <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 space-y-1">
                        <p class="text-base font-medium text-slate-600">Nama pasien</p>
                        <h2 class="text-2xl font-semibold text-slate-900">{{ $patient->name }}</h2>
                    </div>

                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 space-y-1">
                        <p class="text-base font-medium text-slate-600">Tanggal lahir</p>
                        <p class="text-lg font-semibold text-slate-900 tabular-nums">
                            {{ $patient->birth_date ? $patient->birth_date->format('d-m-Y') : 'Tidak diisi' }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 pt-2">
                    <a
                        href="{{ route('pendamping.pasien.edit', $patient) }}"
                        class="inline-flex items-center justify-center gap-2 min-h-[52px] px-6 py-3 bg-[#115E59] text-white text-base font-semibold rounded-lg hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                    >
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span>Ubah Data</span>
                    </a>

                    <x-confirm-action
                        :action="route('pendamping.pasien.destroy', $patient)"
                        method="DELETE"
                        button-text="Hapus Pasien"
                        confirm-title="Hapus Data Pasien?"
                        confirm-message="Data pasien ini beserta riwayat terkait akan dihapus. Tindakan ini tidak dapat dibatalkan."
                        confirm-label="Ya, Hapus Pasien"
                        button-class="w-full sm:w-auto min-h-[52px] px-6 py-3"
                    />
                </div>
            </section>

            <x-communication-profile-card
                :profile="$patient->communicationProfile"
                title="Profil Komunikasi Pasien"
            />

            <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-5">
                <h2 class="text-xl font-semibold text-slate-900">
                    Akun Login Pasien
                </h2>

                @if ($patient->account)
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 space-y-1">
                        <p class="text-base font-medium text-slate-600">Email akun pasien</p>
                        <p class="text-lg font-semibold text-slate-900">{{ $patient->account->email }}</p>
                        <p class="text-lg text-slate-700 leading-relaxed pt-1">
                            Pasien dapat masuk menggunakan email ini untuk melihat kunjungan dan mengirim pesan.
                        </p>
                    </div>

                    <hr class="border-slate-200">

                    <form method="POST" action="{{ route('pendamping.pasien.akun.update-password', $patient) }}" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <h3 class="text-xl font-semibold text-slate-900">
                            Atur Ulang Password
                        </h3>

                        <div>
                            <x-input-label for="reset_password" value="Kata Sandi Baru (Minimal 8 karakter)" class="font-semibold" />
                            <x-text-input
                                id="reset_password"
                                name="password"
                                type="password"
                                class="mt-2 block w-full"
                                required
                                autocomplete="new-password"
                            />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="reset_password_confirmation" value="Ulangi Kata Sandi Baru" class="font-semibold" />
                            <x-text-input
                                id="reset_password_confirmation"
                                name="password_confirmation"
                                type="password"
                                class="mt-2 block w-full"
                                required
                                autocomplete="new-password"
                            />
                        </div>

                        <x-primary-button class="w-full sm:w-auto min-h-[52px] px-6 py-3">
                            Atur Ulang Password
                        </x-primary-button>
                    </form>

                    <hr class="border-slate-200">

                    <x-confirm-action
                        :action="route('pendamping.pasien.akun.destroy', $patient)"
                        method="DELETE"
                        button-text="Hapus Akun Pasien"
                        confirm-title="Hapus Akun Login Pasien?"
                        confirm-message="Akun login pasien ini akan dihapus, sedangkan data profil pasien tetap tersimpan."
                        confirm-label="Ya, Hapus Akun"
                        button-class="w-full sm:w-auto min-h-[52px] px-6 py-3"
                    />
                @else
                    <p class="text-lg text-slate-700 leading-relaxed">
                        Pasien belum memiliki akun login. Buat akun agar pasien bisa membaca pesan dan mengirim frasa cepat sendiri.
                    </p>

                    <form method="POST" action="{{ route('pendamping.pasien.akun.store', $patient) }}" class="space-y-4">
                        @csrf

                        <h3 class="text-xl font-semibold text-slate-900">
                            Buat Akun Pasien
                        </h3>

                        <div>
                            <x-input-label for="account_email" value="Email Akun Pasien" class="font-semibold" />
                            <x-text-input
                                id="account_email"
                                name="email"
                                type="email"
                                class="mt-2 block w-full"
                                :value="old('email')"
                                required
                                placeholder="Contoh: pasien1@aksessehat.test"
                            />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="account_password" value="Kata Sandi (Minimal 8 karakter)" class="font-semibold" />
                            <x-text-input
                                id="account_password"
                                name="password"
                                type="password"
                                class="mt-2 block w-full"
                                required
                                autocomplete="new-password"
                            />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="account_password_confirmation" value="Ulangi Kata Sandi" class="font-semibold" />
                            <x-text-input
                                id="account_password_confirmation"
                                name="password_confirmation"
                                type="password"
                                class="mt-2 block w-full"
                                required
                                autocomplete="new-password"
                            />
                        </div>

                        <x-primary-button class="w-full sm:w-auto min-h-[52px] px-6 py-3">
                            Buat Akun Pasien
                        </x-primary-button>
                    </form>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
