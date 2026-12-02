@props(['title' => null])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Masuk' }} – SMM Artha Safety</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v=2">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-slate-800 antialiased">
<div class="flex min-h-screen">
    {{-- Panel visual (layar lebar) --}}
    <aside class="relative hidden overflow-hidden bg-[#0f1a45] lg:flex lg:w-[56%] xl:w-[60%]"
           x-data="{ x: 0, y: 0 }"
           @mousemove="const r = $el.getBoundingClientRect(); x = ($event.clientX - r.left) / r.width - .5; y = ($event.clientY - r.top) / r.height - .5"
           @mouseleave="x = 0; y = 0">
        <div class="auth-grid absolute inset-0"></div>
        <div class="auth-blob absolute -left-24 -top-24 h-96 w-96 rounded-full bg-[#22c38e]/30 blur-3xl"></div>
        <div class="auth-blob absolute -bottom-32 right-0 h-[28rem] w-[28rem] rounded-full bg-[#2b59ff]/30 blur-3xl" style="animation-delay:-7s"></div>

        <div class="relative z-10 flex w-full flex-col justify-between p-10 xl:p-14 text-white">
            <div class="flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-white/95 p-1.5 shadow-lg"><img src="{{ asset('logo.png') }}?v=2" alt="" class="h-full w-full object-contain"></span>
                <div class="leading-tight"><p class="text-sm font-semibold tracking-wide">PT Artha Safety Indonesia</p><p class="text-xs text-white/60">Empowering Safety Champions</p></div>
            </div>

            {{-- Komposisi "hologram" dengan efek paralaks --}}
            <div class="relative mx-auto my-8 h-[27rem] w-full max-w-xl">
                <svg class="absolute inset-0 h-full w-full" viewBox="0 0 560 370" fill="none" aria-hidden="true">
                    <path class="auth-dash" d="M280 185 L96 60" stroke="#5eead4" stroke-opacity=".55"/>
                    <path class="auth-dash" d="M280 185 L470 70" stroke="#5eead4" stroke-opacity=".55"/>
                    <path class="auth-dash" d="M280 185 L80 300" stroke="#5eead4" stroke-opacity=".55"/>
                    <path class="auth-dash" d="M280 185 L480 300" stroke="#5eead4" stroke-opacity=".55"/>
                </svg>

                {{-- kartu login hologram --}}
                <div class="absolute left-1/2 top-1/2 w-64 transition-transform duration-300 ease-out" style="transform: translate(-50%, -50%)"
                     :style="`transform: perspective(900px) translate(calc(-50% + ${x * 18}px), calc(-50% + ${y * 18}px)) rotateX(${-y * 8}deg) rotateY(${x * 10}deg)`">
                    <div class="auth-glass relative overflow-hidden rounded-2xl p-5 shadow-2xl shadow-black/30">
                        <div class="auth-scan pointer-events-none absolute inset-x-0 top-0 h-1/3 bg-gradient-to-b from-transparent via-[#5eead4]/20 to-transparent"></div>
                        <div class="relative mx-auto mb-4 grid h-16 w-16 place-items-center">
                            <span class="auth-ring absolute inset-0 rounded-full border border-[#5eead4]/70"></span>
                            <span class="grid h-14 w-14 place-items-center rounded-full border border-white/50 bg-white/10">
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/></svg>
                            </span>
                        </div>
                        <div class="space-y-2.5">
                            <div class="flex items-center gap-2 rounded-lg bg-white/10 px-3 py-2 text-xs text-white/80"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm-9 10a9 9 0 0 1 18 0Z"/></svg> nama@arthasafety.id</div>
                            <div class="flex items-center gap-2 rounded-lg bg-white/10 px-3 py-2 text-xs text-white/80"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M6 10V8a6 6 0 1 1 12 0v2h1v12H5V10Zm2 0h8V8a4 4 0 1 0-8 0Z"/></svg> ••••••••••</div>
                            <div class="rounded-lg bg-white py-2 text-center text-xs font-semibold tracking-wider text-[#0f1a45]">MASUK</div>
                        </div>
                    </div>
                </div>

                {{-- chip melayang --}}
                <div class="absolute left-0 top-6 transition-transform duration-300 ease-out" :style="`transform: translate(${x * -26}px, ${y * -26}px)`">
                    <div class="auth-float auth-glass flex items-center gap-2 rounded-xl px-3 py-2 text-xs"><span class="grid h-6 w-6 place-items-center rounded-md bg-[#22c38e]/90">✓</span><span><b class="block text-white">Dokumen terkendali</b><span class="text-white/60">Rev. berlaku & disahkan</span></span></div>
                </div>
                <div class="absolute right-0 top-10 transition-transform duration-300 ease-out" :style="`transform: translate(${x * -34}px, ${y * -34}px)`">
                    <div class="auth-float auth-glass flex items-center gap-2 rounded-xl px-3 py-2 text-xs" style="animation-delay:-2s"><span class="grid h-6 w-6 place-items-center rounded-md bg-[#2b59ff]/90">▲</span><span><b class="block text-white">Sasaran mutu</b><span class="text-white/60">KPI dipantau tiap bulan</span></span></div>
                </div>
                <div class="absolute bottom-6 left-2 transition-transform duration-300 ease-out" :style="`transform: translate(${x * -30}px, ${y * -30}px)`">
                    <div class="auth-float auth-glass flex items-center gap-2 rounded-xl px-3 py-2 text-xs" style="animation-delay:-4s"><span class="grid h-6 w-6 place-items-center rounded-md bg-amber-500/90">↻</span><span><b class="block text-white">NCR & CAPA</b><span class="text-white/60">Perbaikan berkelanjutan</span></span></div>
                </div>
                <div class="absolute bottom-4 right-2 transition-transform duration-300 ease-out" :style="`transform: translate(${x * -22}px, ${y * -22}px)`">
                    <div class="auth-float auth-glass flex items-center gap-2 rounded-xl px-3 py-2 text-xs" style="animation-delay:-1s"><span class="grid h-6 w-6 place-items-center rounded-md bg-[#22c38e]/90">⛨</span><span><b class="block text-white">Paket Bukti PJK3</b><span class="text-white/60">Siap dalam hitungan menit</span></span></div>
                </div>
            </div>

            <div>
                <h2 class="max-w-md text-3xl font-semibold leading-tight xl:text-4xl">Mutu terkendali,<br><span class="bg-gradient-to-r from-[#5eead4] to-[#22c38e] bg-clip-text text-transparent">bukti selalu siap.</span></h2>
                <p class="mt-3 max-w-md text-sm text-white/65">Satu sistem untuk dokumen, tindakan korektif, kinerja layanan, dan penilaian PJK3, terhubung langsung dengan LMS.</p>
                <p class="mt-8 text-xs text-white/40">© {{ now()->year }} PT Artha Safety Indonesia · ISO 9001:2015 · PJK3</p>
            </div>
        </div>
    </aside>

    {{-- Panel formulir --}}
    <main class="flex flex-1 flex-col">
        {{-- kepala ringkas untuk layar kecil --}}
        <div class="relative overflow-hidden bg-[#0f1a45] px-6 pb-10 pt-8 text-white lg:hidden">
            <div class="auth-grid absolute inset-0"></div>
            <div class="auth-blob absolute -right-16 -top-16 h-56 w-56 rounded-full bg-[#22c38e]/30 blur-3xl"></div>
            <div class="relative flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-white p-1.5"><img src="{{ asset('logo.png') }}?v=2" alt="" class="h-full w-full object-contain"></span>
                <div><p class="font-semibold">Sistem Manajemen Mutu</p><p class="text-xs text-white/60">PT Artha Safety Indonesia</p></div>
            </div>
        </div>

        <div class="flex flex-1 items-center justify-center px-6 py-10 sm:px-10">
            <div class="auth-in -mt-16 w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl ring-1 ring-slate-200 lg:mt-0 lg:p-0 lg:shadow-none lg:ring-0">
                <div class="mb-7 hidden lg:block">
                    <img src="{{ asset('logo.png') }}?v=2" alt="Logo Artha Safety Indonesia" class="mb-5 h-12 w-12 object-contain">
                    <p class="text-xs font-semibold uppercase tracking-widest text-[#189e73]">Sistem Manajemen Mutu</p>
                </div>
                @if (session('status'))
                    <div class="mb-4 rounded-lg bg-emerald-50 px-3 py-2 text-sm text-emerald-800 ring-1 ring-emerald-200">{{ session('status') }}</div>
                @endif
                {{ $slot }}
            </div>
        </div>
        <p class="pb-6 text-center text-xs text-slate-400">Koneksi aman · akses tercatat di log aktivitas</p>
    </main>
</div>
</body>
</html>
