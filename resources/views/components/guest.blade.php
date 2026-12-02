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
<body class="min-h-screen overflow-x-hidden bg-[#0f1a45] text-slate-800 antialiased">
<x-auth-backdrop />
<div class="relative z-10 flex min-h-screen flex-col px-5 py-6 sm:px-10">
    <header class="flex items-center gap-3 text-white">
        <span class="grid h-11 w-11 place-items-center rounded-xl bg-white p-1.5 shadow-lg"><img src="{{ asset('logo.png') }}?v=2" alt="Logo Artha Safety Indonesia" class="h-full w-full object-contain"></span>
        <div class="leading-tight"><p class="text-sm font-semibold">PT Artha Safety Indonesia</p><p class="text-xs text-white/60">Sistem Manajemen Mutu</p></div>
    </header>
    <main class="flex flex-1 items-center justify-center py-8">
        <div class="auth-in w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl shadow-black/40">
            @if (session('status'))
                <div class="mb-4 rounded-lg bg-emerald-50 px-3 py-2 text-sm text-emerald-800 ring-1 ring-emerald-200">{{ session('status') }}</div>
            @endif
            {{ $slot }}
        </div>
    </main>
    <p class="text-center text-xs text-white/40">© {{ now()->year }} PT Artha Safety Indonesia · ISO 9001:2015 · PJK3</p>
</div>
</body>
</html>
