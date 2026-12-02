<x-guest title="Masuk">
    <div x-data="{ greet: (h => h < 11 ? 'Selamat pagi' : h < 15 ? 'Selamat siang' : h < 18 ? 'Selamat sore' : 'Selamat malam')(new Date().getHours()) }">
        <h1 class="text-2xl font-semibold text-slate-900"><span x-text="greet">Selamat datang</span> 👋</h1>
        <p class="mt-1 text-sm text-slate-500">Masuk untuk melanjutkan ke SMM PT Artha Safety Indonesia.</p>
    </div>

    <form method="post" action="{{ route('login') }}" class="mt-6 space-y-4" x-data="{ show: false, caps: false, busy: false }" @submit="busy = true">
        @csrf
        <div>
            <label class="label" for="email">Email</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-slate-400">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                </span>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@perusahaan.com"
                       class="input py-2.5 pl-10 transition focus:shadow-[0_0_0_4px_rgba(29,78,216,.12)]">
            </div>
            <x-field-error name="email" />
        </div>
        <div>
            <div class="flex items-center justify-between">
                <label class="label" for="password">Kata sandi</label>
                <a class="mb-1 text-xs text-brand-700 hover:underline" href="{{ route('password.request') }}">Lupa kata sandi?</a>
            </div>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-slate-400">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3"/></svg>
                </span>
                <input id="password" name="password" :type="show ? 'text' : 'password'" type="password" required autocomplete="current-password" placeholder="••••••••••"
                       @keyup="caps = $event.getModifierState && $event.getModifierState('CapsLock')" @keydown="caps = $event.getModifierState && $event.getModifierState('CapsLock')"
                       class="input py-2.5 pl-10 pr-11 transition focus:shadow-[0_0_0_4px_rgba(29,78,216,.12)]">
                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 grid w-11 place-items-center text-slate-400 hover:text-slate-600" :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'">
                    <svg x-show="!show" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg x-cloak x-show="show" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10 10 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4.2M6.1 6.1A17 17 0 0 0 2 12s3.5 7 10 7a9.7 9.7 0 0 0 5.9-2.1"/></svg>
                </button>
            </div>
            <p x-cloak x-show="caps" x-transition class="mt-1 flex items-center gap-1 text-xs text-amber-700">⇪ Caps Lock aktif</p>
            <x-field-error name="password" />
        </div>
        <button class="btn-primary group relative w-full overflow-hidden py-2.5 text-sm" :disabled="busy">
            <span class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/25 to-transparent transition-transform duration-700 group-hover:translate-x-full"></span>
            <svg x-cloak x-show="busy" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".3" stroke-width="3"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
            <span x-text="busy ? 'Memeriksa…' : 'Masuk'">Masuk</span>
            <svg x-show="!busy" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </button>
    </form>

    <div class="mt-6 flex items-center gap-2 rounded-lg bg-slate-50 px-3 py-2.5 text-xs text-slate-500 ring-1 ring-slate-200">
        <svg class="h-4 w-4 shrink-0 text-[#189e73]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3 4 6v6c0 4.5 3.4 8.3 8 9 4.6-.7 8-4.5 8-9V6Z"/><path d="m9 12 2 2 4-4"/></svg>
        Akun pimpinan disarankan memakai verifikasi dua langkah.
    </div>
</x-guest>
