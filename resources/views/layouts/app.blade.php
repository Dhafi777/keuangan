<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Projek Akuntansi') — PT. Schone Mann Indonesia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F4F6F9] text-slate-800 antialiased" x-data="{ menuSearch: '' }">
<div class="min-h-screen flex">

    {{-- Sidebar Kiri --}}
    <aside class="w-64 shrink-0 bg-white border-r border-slate-200 flex flex-col justify-between sticky top-0 h-screen">
        <div class="overflow-y-auto">
            {{-- Brand / Nama Perusahaan --}}
            <div class="px-5 py-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-blue-600 text-white font-bold flex items-center justify-center text-sm">
                        SM
                    </div>
                    <div class="leading-tight">
                        <p class="text-sm font-semibold text-slate-900">PT. Schone Mann</p>
                        <p class="text-xs text-slate-400">Sistem Akuntansi</p>
                    </div>
                </div>
            </div>

            {{-- Cari Menu --}}
            <div class="px-4 py-3">
                <input
                    type="text"
                    x-model="menuSearch"
                    placeholder="Cari menu..."
                    class="w-full px-3 py-1.5 text-sm rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500"
                >
            </div>

            {{-- Navigasi --}}
            <nav class="px-3 space-y-1 text-sm">
                <a
                    href="{{ route('jurnal-umum.index') }}"
                    x-show="'jurnal umum'.includes(menuSearch.toLowerCase())"
                    class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('jurnal-umum.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}"
                >
                    <span class="w-2 h-2 rounded-full {{ request()->routeIs('jurnal-umum.*') ? 'bg-blue-600' : 'bg-slate-300' }}"></span>
                    <span>Jurnal Umum</span>
                </a>

                <a
                    href="{{ route('buku-besar.index') }}"
                    x-show="'buku besar'.includes(menuSearch.toLowerCase())"
                    class="flex items-center gap-2.5 px-3 py-2 rounded-lg font-medium transition {{ request()->routeIs('buku-besar.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}"
                >
                    <span class="w-2 h-2 rounded-full {{ request()->routeIs('buku-besar.*') ? 'bg-blue-600' : 'bg-slate-300' }}"></span>
                    <span>Buku Besar</span>
                </a>

                {{-- Slot Fitur RAD Berikutnya --}}
                <div class="pt-4 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    Tahap Berikutnya
                </div>
                @foreach (['Daftar Akun', 'Neraca Saldo', 'Worksheet', 'Laba Rugi'] as $futureMenu)
                    <div
                        x-show="'{{ strtolower($futureMenu) }}'.includes(menuSearch.toLowerCase())"
                        class="flex items-center justify-between px-3 py-2 rounded-lg text-slate-400 cursor-not-allowed select-none"
                    >
                        <span>{{ $futureMenu }}</span>
                        <span class="text-[10px] bg-slate-100 text-slate-400 px-1.5 py-0.5 rounded">Segera</span>
                    </div>
                @endforeach
            </nav>
        </div>

        {{-- Info User Bawah --}}
        <div class="p-4 border-t border-slate-100">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold flex items-center justify-center">
                    ADM
                </div>
                <div class="leading-tight">
                    <p class="text-xs font-semibold text-slate-800">Admin Akuntansi</p>
                    <p class="text-[11px] text-slate-400">RAD Siklus 1</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- Area Utama --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Topbar Pill Actions --}}
        <header class="h-14 bg-white border-b border-slate-200 px-6 flex items-center justify-between sticky top-0 z-10">
            <div class="flex items-center gap-2">
                <a href="{{ route('jurnal-umum.create') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium border border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                    + Jurnal Baru
                </a>
                <a href="{{ route('buku-besar.index') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 transition">
                    Lihat Buku Besar
                </a>
            </div>
            <div class="text-xs text-slate-500">
                PT. Schone Mann Indonesia
            </div>
        </header>

        {{-- Konten --}}
        <main class="p-6 max-w-7xl w-full mx-auto">
            {{-- Breadcrumb --}}
            <div class="text-xs text-slate-400 mb-1">
                @yield('breadcrumb', 'Beranda / Akuntansi')
            </div>

            {{-- Notifikasi Flash --}}
            @if (session('success'))
                <div class="mb-4 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
                    <p class="font-semibold mb-1">Periksa kembali input Anda:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>