<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">Masuk</h1>
        <p class="mt-2 text-base sm:text-lg text-slate-700">Masuk sebagai pendamping atau petugas rumah sakit</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-base sm:text-lg font-semibold text-slate-900">Email</label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username"
                   class="mt-2 block w-full min-h-12 px-4 py-3 text-base sm:text-lg text-slate-900 bg-white border-2 border-slate-800 rounded-xl focus:border-[#24553F] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div x-data="{ showPassword: false }">
            <label for="password" class="block text-base sm:text-lg font-semibold text-slate-900">Kata sandi</label>
            <div class="mt-2 flex items-stretch gap-2">
                <input id="password"
                       type="password"
                       x-bind:type="showPassword ? 'text' : 'password'"
                       name="password"
                       required
                       autocomplete="current-password"
                       class="block w-full flex-1 min-w-0 min-h-12 px-4 py-3 text-base sm:text-lg text-slate-900 bg-white border-2 border-slate-800 rounded-xl focus:border-[#24553F] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none" />

                <button type="button"
                        @click="showPassword = ! showPassword"
                        x-bind:aria-pressed="showPassword.toString()"
                        aria-controls="password"
                        class="inline-flex items-center justify-center gap-1.5 shrink-0 min-h-12 min-w-11 px-3.5 py-2 text-sm sm:text-base font-medium text-slate-900 bg-[#EFECE6] border-2 border-slate-800 rounded-xl hover:bg-slate-200 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none">
                    <svg x-show="! showPassword" class="w-5 h-5 shrink-0 text-slate-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                    <svg x-show="showPassword" style="display: none;" class="w-5 h-5 shrink-0 text-slate-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49" />
                        <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                        <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143" />
                        <path d="m2 2 20 20" />
                    </svg>
                    <span x-text="showPassword ? 'Sembunyikan' : 'Tampilkan'">Tampilkan</span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
            <label for="remember_me" class="inline-flex items-center gap-3 min-h-12 px-1 cursor-pointer">
                <input id="remember_me"
                       type="checkbox"
                       name="remember"
                       class="w-6 h-6 rounded border-2 border-slate-700 text-[#24553F] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white" />
                <span class="text-base sm:text-lg text-slate-800 font-medium">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   class="inline-flex items-center min-h-12 px-2 -me-2 text-base font-medium text-[#24553F] underline underline-offset-4 hover:text-[#1B4130] rounded-lg focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <div class="pt-1">
            <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2.5 min-h-12 sm:min-h-14 px-6 py-3.5 text-lg font-semibold text-white bg-[#24553F] rounded-xl border-2 border-[#24553F] hover:bg-[#1B4130] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none">
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                    <polyline points="10 17 15 12 10 7" />
                    <line x1="15" x2="3" y1="12" y2="12" />
                </svg>
                <span>Masuk</span>
            </button>
        </div>
    </form>
</x-guest-layout>
