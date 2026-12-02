<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk – SMM Artha Safety</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v=2">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden bg-[#0f1a45] text-white antialiased"
      x-data="{ x: 0, y: 0 }"
      @mousemove="x = $event.clientX / window.innerWidth - .5; y = $event.clientY / window.innerHeight - .5">
<x-auth-backdrop />

<div class="relative z-10 flex min-h-screen flex-col px-5 py-6 sm:px-10 lg:px-14">
    <header class="flex items-center gap-3">
        <span class="grid h-11 w-11 place-items-center rounded-xl bg-white p-1.5 shadow-lg"><img src="{{ asset('logo.png') }}?v=2" alt="Logo Artha Safety Indonesia" class="h-full w-full object-contain"></span>
        <div class="leading-tight"><p class="text-sm font-semibold">PT Artha Safety Indonesia</p><p class="text-xs text-white/60">Empowering Safety Champions</p></div>
    </header>

    <main class="flex flex-1 flex-col items-center justify-center gap-8 py-8">
        {{-- Komposisi: kartu login (formulir asli) + chip melayang --}}
        <div class="relative w-full max-w-4xl">
            <svg class="pointer-events-none absolute inset-0 hidden h-full w-full lg:block" viewBox="0 0 900 470" preserveAspectRatio="none" fill="none" aria-hidden="true">
                <path class="auth-dash" d="M215 70 L262 92" stroke="#5eead4" stroke-opacity=".55"/>
                <path class="auth-dash" d="M690 88 L640 100" stroke="#5eead4" stroke-opacity=".55"/>
                <path class="auth-dash" d="M215 392 L262 372" stroke="#5eead4" stroke-opacity=".55"/>
                <path class="auth-dash" d="M690 392 L640 372" stroke="#5eead4" stroke-opacity=".55"/>
            </svg>

            @foreach ([
                ['left-0 top-6', '-26', '0', 'bg-[#22c38e]/90', '✓', 'Dokumen terkendali', 'Rev. berlaku & disahkan'],
                ['right-0 top-12', '-34', '-2s', 'bg-[#2b59ff]/90', '▲', 'Sasaran mutu', 'KPI dipantau tiap bulan'],
                ['left-4 bottom-8', '-30', '-4s', 'bg-amber-500/90', '↻', 'NCR & CAPA', 'Perbaikan berkelanjutan'],
                ['right-4 bottom-6', '-22', '-1s', 'bg-[#22c38e]/90', '⛨', 'Paket Bukti PJK3', 'Siap dalam hitungan menit'],
            ] as [$pos, $k, $delay, $bg, $icon, $t1, $t2])
                <div class="pointer-events-none absolute hidden {{ $pos }} transition-transform duration-300 ease-out lg:block" :style="`transform: translate(${x * {{ $k }}}px, ${y * {{ $k }}}px)`">
                    <div class="auth-float auth-glass flex items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-xs" style="animation-delay: {{ $delay }}">
                        <span class="grid h-7 w-7 place-items-center rounded-lg {{ $bg }}">{{ $icon }}</span>
                        <span><b class="block text-[13px] text-white">{{ $t1 }}</b><span class="text-white/60">{{ $t2 }}</span></span>
                    </div>
                </div>
            @endforeach

            <div class="relative mx-auto w-full max-w-sm transition-transform duration-300 ease-out lg:my-8" :style="`transform: translate(${x * 10}px, ${y * 10}px)`">
                <div class="auth-glass auth-in relative overflow-hidden rounded-3xl bg-[#14214f]/70 p-7 shadow-2xl shadow-black/40">
                    <div class="auth-scan pointer-events-none absolute inset-x-0 top-0 h-1/3 bg-gradient-to-b from-transparent via-[#5eead4]/15 to-transparent"></div>

                    <div class="relative">
                        <div class="relative mx-auto mb-4 grid h-16 w-16 place-items-center">
                            <span class="auth-ring absolute inset-0 rounded-full border border-[#5eead4]/70"></span>
                            <span class="grid h-14 w-14 place-items-center rounded-full border border-white/50 bg-white/10">
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/></svg>
                            </span>
                        </div>
                        <p class="text-center text-lg font-semibold" x-data x-text="(h => h < 11 ? 'Selamat pagi' : h < 15 ? 'Selamat siang' : h < 18 ? 'Selamat sore' : 'Selamat malam')(new Date().getHours())">Selamat datang</p>
                        <p class="mb-5 text-center text-xs text-white/60">Masuk ke Sistem Manajemen Mutu</p>

                        @if (session('status'))
                            <div class="mb-4 rounded-lg bg-emerald-400/15 px-3 py-2 text-xs text-emerald-200 ring-1 ring-emerald-300/30">{{ session('status') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="mb-4 rounded-lg bg-red-500/15 px-3 py-2 text-xs text-red-200 ring-1 ring-red-300/30">{{ $errors->first() }}</div>
                        @endif

                        <form method="post" action="{{ route('login') }}" class="space-y-3" x-data="{ show: false, caps: false, busy: false }" @submit="busy = true">
                            @csrf
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-white/60">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm-9 10a9 9 0 0 1 18 0Z"/></svg>
                                </span>
                                <label for="email" class="sr-only">Email</label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Email" class="auth-field pl-10">
                            </div>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-white/60">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M6 10V8a6 6 0 1 1 12 0v2h1v12H5V10Zm2 0h8V8a4 4 0 1 0-8 0Z"/></svg>
                                </span>
                                <label for="password" class="sr-only">Kata sandi</label>
                                <input id="password" name="password" :type="show ? 'text' : 'password'" type="password" required autocomplete="current-password" placeholder="Kata sandi"
                                       @keyup="caps = $event.getModifierState && $event.getModifierState('CapsLock')" @keydown="caps = $event.getModifierState && $event.getModifierState('CapsLock')"
                                       class="auth-field pl-10 pr-11">
                                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 grid w-11 place-items-center text-white/60 hover:text-white" :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'">
                                    <svg x-show="!show" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <svg x-cloak x-show="show" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10 10 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4.2M6.1 6.1A17 17 0 0 0 2 12s3.5 7 10 7a9.7 9.7 0 0 0 5.9-2.1"/></svg>
                                </button>
                            </div>
                            <p x-cloak x-show="caps" x-transition class="text-xs text-amber-300">⇪ Caps Lock aktif</p>

                            <button class="group relative mt-1 flex w-full items-center justify-center gap-2 overflow-hidden rounded-lg bg-white py-2.5 text-sm font-semibold tracking-wider text-[#0f1a45] shadow-lg transition hover:bg-[#ecfeff] focus:outline-none focus:ring-2 focus:ring-[#5eead4] disabled:opacity-70" :disabled="busy">
                                <span class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-[#5eead4]/40 to-transparent transition-transform duration-700 group-hover:translate-x-full"></span>
                                <svg x-cloak x-show="busy" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".3" stroke-width="3"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                                <span x-text="busy ? 'MEMERIKSA…' : 'MASUK'">MASUK</span>
                            </button>
                            <p class="pt-1 text-center"><a class="text-xs text-white/70 hover:text-white hover:underline" href="{{ route('password.request') }}">Lupa kata sandi?</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center">
            <h1 class="text-3xl font-semibold leading-tight sm:text-4xl">Mutu terkendali, <span class="bg-gradient-to-r from-[#5eead4] to-[#22c38e] bg-clip-text text-transparent">bukti selalu siap.</span></h1>
            <p class="mx-auto mt-2 max-w-xl text-sm text-white/60">Satu sistem untuk dokumen, tindakan korektif, kinerja layanan, dan penilaian PJK3, terhubung langsung dengan LMS.</p>
        </div>
    </main>

    <p class="text-center text-xs text-white/40">© {{ now()->year }} PT Artha Safety Indonesia · ISO 9001:2015 · PJK3 · Koneksi aman, akses tercatat</p>
</div>
</body>
</html>
