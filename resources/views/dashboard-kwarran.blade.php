@extends('layouts.app')

@section('title', 'Desk Kwarran - Smart Scout Kwarcab Kabupaten Bogor')

@php
    $displayInstansi = $instansi->name_instansi ?? $user->instansi ?? ('KWARRAN '.strtoupper($kwarranName));
    $wilayahLabel = $kwarranRecord?->wilayah ?? (! empty($instansi?->id_panduwil) ? 'Wilayah '.$instansi->id_panduwil : 'Kabupaten Bogor');
    $kodeKwarran = $kwarranRecord?->kode_kwarran ?? '-';
    $alamatKwartir = $instansi->addr_instansi ?? $kwarranRecord?->alamat_kantor ?? '-';
    $telpKwartir = $instansi->telp_instansi ?? $kwarranRecord?->telepon ?? '-';
    $statusKwartir = strtoupper((string) ($instansi->status_aktif ?? $kwarranRecord?->status ?? 'AKTIF'));
    $normalizeBogorCoords = static function (mixed $latRaw, mixed $lngRaw): ?array {
        if (! is_numeric($latRaw) || ! is_numeric($lngRaw)) {
            return null;
        }
        $lat = (float) $latRaw;
        $lng = (float) $lngRaw;
        if ($lat >= 95 && $lat <= 115 && $lng >= -11 && $lng <= 11) {
            [$lat, $lng] = [$lng, $lat];
        }
        if ($lat >= 5.5 && $lat <= 8.0) {
            $lat = -$lat;
        }
        if ($lat < -7.5 || $lat > -5.8 || $lng < 106.0 || $lng > 107.6) {
            return null;
        }
        return [$lat, $lng];
    };
    $kwartirCoords = $normalizeBogorCoords($instansi->gps_lat ?? null, $instansi->gps_long ?? null)
        ?? $normalizeBogorCoords($kwarranRecord?->latitude ?? null, $kwarranRecord?->longitude ?? null)
        ?? [-6.473271, 106.853688];
    $kwartirLat = $kwartirCoords[0];
    $kwartirLng = $kwartirCoords[1];

    $gudepRows = $gudeps->map(function (object $item) use ($kwarranName, $normalizeBogorCoords): array {
        $coords = $normalizeBogorCoords($item->gps_lat ?? null, $item->gps_long ?? null);
        return [
            'id' => $item->id_gudep,
            'gudep' => $item->name_gudep ?? '-',
            'no_pa' => ($item->no_gudep_pa && $item->no_gudep_pa !== '0') ? $item->no_gudep_pa : '0',
            'no_pi' => ($item->no_gudep_pi && $item->no_gudep_pi !== '0') ? $item->no_gudep_pi : '0',
            'pangkalan' => $item->st_pangkalan ?? '-',
            'jenjang' => $item->jenjang ?? 'Lainnya',
            'desa' => ($item->str_desa && $item->str_desa !== '-') ? $item->str_desa : '-',
            'kecamatan' => ($item->str_kec && $item->str_kec !== '-') ? $item->str_kec : strtoupper($kwarranName),
            'status' => strtoupper((string) ($item->st_aktif ?? 'TIDAK AKTIF')),
            'pembina' => (int) ($item->jum_pembina ?? 0),
            'pelatih' => (int) ($item->jum_pelatih ?? 0),
            'lat' => $coords[0] ?? null,
            'lng' => $coords[1] ?? null,
        ];
    })->values()->all();

    $pengurusKwartirRows = $pengurusKwartir->map(fn (object $item, int $idx): array => [
        'id' => $item->id_kwartirsdm ?? ($idx + 1),
        'kwartir' => $displayInstansi,
        'jabatan' => $item->jabatan ?? 'PENGURUS KWARRAN',
        'nia' => ($item->nia !== null && $item->nia !== '') ? $item->nia : '0',
        'nama' => $item->nama ?? '-',
        'urutan' => (int) ($item->urutan ?? ($idx + 1)),
    ])->values()->all();

    $pengurusGudepRows = $pengurusGudep->map(fn (object $item, int $idx): array => [
        'id' => $item->id_gudepsdm ?? ($idx + 1),
        'gudep' => $item->gudep ?? '-',
        'jabatan' => $item->jabatan ?? 'PENGURUS GUDEP',
        'nia' => ($item->nia !== null && $item->nia !== '' && $item->nia !== '0') ? $item->nia : '-',
        'nama' => $item->nama ?? '-',
        'urutan' => (int) ($item->urutan ?? ($idx + 1)),
    ])->values()->all();

    $anggotaMudaRows = $anggotaMuda->map(fn (object $item, int $idx): array => [
        'id' => $item->id_anggota ?? ($idx + 1),
        'nia' => $item->no_nia ?: '-',
        'nama' => $item->name_anggota ?? '-',
        'jk' => $item->jenis_kel ?: '-',
        'golongan' => $item->jenis_anggota ?: '-',
        'gudep' => $item->gudep ?: '-',
        'status' => strtoupper((string) ($item->status_aktif ?? 'AKTIF')),
    ])->values()->all();

    $anggotaDewasaRows = $anggotaDewasa->map(fn (object $item, int $idx): array => [
        'id' => $item->id_anggota ?? ($idx + 1),
        'nia' => $item->no_nia ?: '-',
        'nama' => $item->name_anggota ?? '-',
        'jk' => $item->jenis_kel ?: '-',
        'kategori' => $item->jenis_anggota ?: ($item->unit_tugas ?: '-'),
        'gudep' => $item->gudep ?: '-',
        'status' => strtoupper((string) ($item->status_aktif ?? 'AKTIF')),
    ])->values()->all();

    $desaOptions = collect($gudepRows)
        ->pluck('desa')
        ->filter(fn (string $d): bool => $d !== '-' && $d !== '')
        ->unique()
        ->sort()
        ->values()
        ->all();

    $jenjangOptions = collect($gudepRows)
        ->pluck('jenjang')
        ->unique()
        ->sort()
        ->values()
        ->all();

    $menuItems = [
        ['id' => 'informasi', 'label' => 'INFORMASI'],
        ['id' => 'database_kwartir', 'label' => 'DATABASE KWARTIR'],
        ['id' => 'pengurus_kwartir', 'label' => 'PENGURUS KWARTIR'],
        ['id' => 'database_gudep', 'label' => 'DATABASE GUDEP'],
        ['id' => 'pengurus_gudep', 'label' => 'PENGURUS GUDEP'],
        ['id' => 'anggota_muda', 'label' => 'ANGGOTA MUDA'],
        ['id' => 'anggota_dewasa', 'label' => 'ANGGOTA DEWASA'],
    ];
@endphp

@section('content')
<div
    x-data="kwarranDeskApp({
        gudeps: {{ \Illuminate\Support\Js::from($gudepRows) }},
        pengurusKwartir: {{ \Illuminate\Support\Js::from($pengurusKwartirRows) }},
        pengurusGudep: {{ \Illuminate\Support\Js::from($pengurusGudepRows) }},
        anggotaMuda: {{ \Illuminate\Support\Js::from($anggotaMudaRows) }},
        anggotaDewasa: {{ \Illuminate\Support\Js::from($anggotaDewasaRows) }},
        kwartirCenter: { lat: {{ $kwartirLat }}, lng: {{ $kwartirLng }}, label: {{ \Illuminate\Support\Js::from($displayInstansi) }}, alamat: {{ \Illuminate\Support\Js::from($alamatKwartir) }} }
    })"
    x-init="initMaps()"
    class="min-h-screen bg-scout-950 text-scout-100 flex flex-col"
>
    <!-- Top Header + Centered Menu Bar -->
    <header class="sticky top-0 z-30 bg-[#17110C]/95 backdrop-blur-xl border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('home') }}" class="flex items-center flex-shrink-0">
                    <img src="{{ asset('images/logo-smart-scout.png') }}" alt="Logo Smart Scout" width="44" height="70" class="h-12 sm:h-14 w-auto object-contain">
                </a>
                <div class="leading-tight min-w-0">
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-sm sm:text-base font-extrabold tracking-tight text-white">SMART</span>
                        <span class="text-sm sm:text-base font-extrabold tracking-tight text-amberScout-400">SCOUT</span>
                        <span class="hidden sm:inline text-[11px] font-semibold text-scout-400">&middot; Desk Kwarran</span>
                    </div>
                    <p class="text-[11px] text-scout-300 truncate">{{ $displayInstansi }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden md:flex items-center gap-2.5 pr-3 border-r border-white/10 text-right">
                    <div>
                        <div class="text-xs font-extrabold text-white leading-tight">{{ $user->name }}</div>
                        <div class="text-[10px] font-mono text-amberScout-400">{{ $user->username ?? $user->email }}</div>
                    </div>
                </div>
                <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold text-scout-200 hover:text-white transition-colors">
                    Beranda
                </a>
                <form action="{{ route('portal.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 border border-rose-500/30 text-rose-200 text-xs font-bold transition-colors flex items-center gap-1.5">
                        <span>Log Out</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </form>
            </div>
        </div>

        <!-- Centered 7 Navigation Tabs -->
        <nav class="border-t border-white/10 bg-[#1E1610]/90" aria-label="Menu Desk Kwarran">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2.5 flex flex-wrap items-center justify-center gap-2">
                @foreach($menuItems as $menu)
                    <button
                        type="button"
                        @click="switchTab('{{ $menu['id'] }}')"
                        :class="activeTab === '{{ $menu['id'] }}'
                            ? 'bg-amberScout-400 text-scout-950 font-extrabold shadow-sm border-amberScout-400'
                            : 'bg-[#241A12] text-scout-200 hover:bg-white/10 hover:text-white font-bold border-white/10'"
                        class="px-3.5 py-2 rounded-xl text-[11px] tracking-wide border transition-all whitespace-nowrap"
                    >
                        {{ $menu['label'] }}
                    </button>
                @endforeach
            </div>
        </nav>
    </header>

    <!-- Main Desk Workspace (Centered Full Width) -->
    <div class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

        <!-- Centered Rekapitulasi Bar -->
        <section class="rounded-2xl bg-[#241A12] border border-white/10 p-4 sm:px-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-smart-scout.png') }}" alt="Logo Smart Scout" class="h-16 sm:h-20 w-auto object-contain flex-shrink-0">
                <div>
                    <div class="text-[11px] font-extrabold uppercase tracking-wider text-amberScout-400">
                        REKAPITULASI {{ $displayInstansi }}
                    </div>
                    <div class="text-xs text-scout-300 mt-0.5">
                        {{ $wilayahLabel }} &middot; Kode Kwarran <span class="font-mono text-white">{{ $kodeKwarran }}</span> &middot; Status <span class="text-emerald-400 font-bold">{{ $statusKwartir }}</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3 sm:gap-4">
                <div class="px-4 py-2.5 rounded-xl bg-[#17110C] border border-white/5 text-center">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-scout-400">KWARRAN</div>
                    <div class="text-lg sm:text-xl font-extrabold text-white tabular-nums">{{ number_format($stats['total_kwarran']) }}</div>
                </div>
                <div class="px-4 py-2.5 rounded-xl bg-[#17110C] border border-white/5 text-center">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-scout-400">GUDEP</div>
                    <div class="text-lg sm:text-xl font-extrabold text-emerald-400 tabular-nums">{{ number_format($stats['total_gudep']) }}</div>
                </div>
                <div class="px-4 py-2.5 rounded-xl bg-[#17110C] border border-white/5 text-center">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-scout-400">ANGGOTA</div>
                    <div class="text-lg sm:text-xl font-extrabold text-sky-400 tabular-nums">{{ number_format($stats['total_anggota']) }}</div>
                </div>
            </div>
        </section>

        <!-- CENTER WORKSPACE PANEL -->
        <main class="space-y-6">

            @if(session('success'))
                <div class="p-3.5 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-200 text-xs font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            <!-- ==================== TAB 1: INFORMASI PRAMUKA ==================== -->
            <section x-show="activeTab === 'informasi'" class="space-y-6">
                <div class="rounded-2xl bg-[#1E1610] border border-white/10 p-5 sm:p-6 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-white/10 pb-4">
                        <div>
                            <h1 class="text-xl font-extrabold text-white tracking-tight">INFORMASI PRAMUKA</h1>
                            <p class="text-xs italic text-amberScout-400 mt-0.5">KWARTIR RANTING {{ strtoupper($kwarranName) }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-xl bg-[#17110C] border border-white/10 text-xs font-mono text-scout-300">
                            {{ $wilayahLabel }} &middot; Kode {{ $kodeKwarran }}
                        </span>
                    </div>

                    <!-- 3 Kartu Utama (Kwartir Ranting, Gugus Depan, Anggota Pramuka) -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <!-- Card 1: Kwartir Ranting -->
                        <div class="rounded-2xl bg-[#241A12] border border-amber-500/30 overflow-hidden">
                            <div class="p-5 bg-gradient-to-br from-amber-500/20 to-amber-600/5 flex items-center justify-between">
                                <div>
                                    <div class="text-3xl font-extrabold text-white tabular-nums">{{ number_format($stats['total_kwarran']) }}</div>
                                    <div class="text-xs font-bold text-amberScout-400 mt-1">Kwartir Ranting</div>
                                </div>
                                <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-amberScout-400 flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                            </div>
                            <div class="p-4 space-y-2.5 text-xs">
                                <div>
                                    <div class="flex justify-between text-scout-300 mb-1">
                                        <span>{{ $stats['kwarran_aktif'] }} Kwarran Aktif</span>
                                        <span class="font-mono text-amberScout-400">100%</span>
                                    </div>
                                    <div class="h-2 rounded-full bg-[#17110C] overflow-hidden">
                                        <div class="h-full bg-amber-500" style="width: {{ $stats['kwarran_aktif'] > 0 ? '100' : '0' }}%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-scout-400 mb-1">
                                        <span>{{ $stats['kwarran_tidak_aktif'] }} Kwarran Tidak Aktif</span>
                                        <span class="font-mono">0%</span>
                                    </div>
                                    <div class="h-2 rounded-full bg-[#17110C] overflow-hidden">
                                        <div class="h-full bg-scout-600" style="width: {{ $stats['kwarran_tidak_aktif'] > 0 ? '100' : '0' }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Gugus Depan -->
                        <div class="rounded-2xl bg-[#241A12] border border-emerald-500/30 overflow-hidden">
                            <div class="p-5 bg-gradient-to-br from-emerald-500/20 to-emerald-600/5 flex items-center justify-between">
                                <div>
                                    <div class="text-3xl font-extrabold text-white tabular-nums">{{ number_format($stats['total_gudep']) }}</div>
                                    <div class="text-xs font-bold text-emerald-300 mt-1">Gugus Depan</div>
                                </div>
                                <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                </div>
                            </div>
                            <div class="p-4 space-y-2.5 text-xs">
                                <div>
                                    <div class="flex justify-between text-scout-200 mb-1">
                                        <span>{{ number_format($stats['gudep_aktif']) }} Gudep Aktif</span>
                                        <span class="font-mono text-emerald-300">{{ $stats['gudep_aktif_pct'] }}%</span>
                                    </div>
                                    <div class="h-2 rounded-full bg-[#17110C] overflow-hidden">
                                        <div class="h-full bg-emerald-500" style="width: {{ min(100, $stats['gudep_aktif_pct']) }}%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-scout-400 mb-1">
                                        <span>{{ number_format($stats['gudep_tidak_aktif']) }} Gudep Tidak Aktif</span>
                                        <span class="font-mono">{{ $stats['gudep_tidak_aktif_pct'] }}%</span>
                                    </div>
                                    <div class="h-2 rounded-full bg-[#17110C] overflow-hidden">
                                        <div class="h-full bg-scout-600" style="width: {{ min(100, $stats['gudep_tidak_aktif_pct']) }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 3: Anggota Pramuka -->
                        <div class="rounded-2xl bg-[#241A12] border border-sky-500/30 overflow-hidden">
                            <div class="p-5 bg-gradient-to-br from-sky-500/20 to-sky-600/5 flex items-center justify-between">
                                <div>
                                    <div class="text-3xl font-extrabold text-white tabular-nums">{{ number_format($stats['total_anggota']) }}</div>
                                    <div class="text-xs font-bold text-sky-300 mt-1">Anggota Pramuka</div>
                                </div>
                                <div class="w-12 h-12 rounded-2xl bg-sky-500/20 text-sky-300 flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                            </div>
                            <div class="p-4 space-y-2.5 text-xs">
                                <div>
                                    <div class="flex justify-between text-scout-200 mb-1">
                                        <span>{{ number_format($stats['anggota_aktif']) }} Anggota Aktif</span>
                                        <span class="font-mono text-sky-300">{{ $stats['total_anggota'] > 0 ? round(($stats['anggota_aktif'] / $stats['total_anggota']) * 100, 1) : 0 }}%</span>
                                    </div>
                                    <div class="h-2 rounded-full bg-[#17110C] overflow-hidden">
                                        <div class="h-full bg-sky-500" style="width: {{ $stats['total_anggota'] > 0 ? round(($stats['anggota_aktif'] / $stats['total_anggota']) * 100, 1) : 0 }}%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-scout-400 mb-1">
                                        <span>{{ number_format($stats['anggota_tidak_aktif']) }} Anggota Tidak Aktif</span>
                                        <span class="font-mono">{{ $stats['total_anggota'] > 0 ? round(($stats['anggota_tidak_aktif'] / $stats['total_anggota']) * 100, 1) : 0 }}%</span>
                                    </div>
                                    <div class="h-2 rounded-full bg-[#17110C] overflow-hidden">
                                        <div class="h-full bg-scout-600" style="width: {{ $stats['total_anggota'] > 0 ? round(($stats['anggota_tidak_aktif'] / $stats['total_anggota']) * 100, 1) : 0 }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section: ANGGOTA MENURUT GENDER DAN USIA -->
                    <div class="rounded-2xl bg-[#241A12] border border-white/10 overflow-hidden">
                        <div class="px-4 py-2.5 bg-sky-500/20 border-b border-sky-500/20 text-center text-xs font-extrabold uppercase tracking-wider text-sky-200">
                            ANGGOTA MENURUT GENDER DAN USIA
                        </div>
                        <div class="p-5 grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
                            <div class="space-y-3 text-center">
                                <div class="font-extrabold text-white uppercase">JUMLAH ANGGOTA</div>
                                <div class="grid grid-cols-2 gap-3 text-left">
                                    <div class="p-3 rounded-xl bg-[#17110C] border border-white/5">
                                        <div class="text-sky-400 font-bold">{{ number_format($stats['laki_total']) }} Laki-Laki</div>
                                    </div>
                                    <div class="p-3 rounded-xl bg-[#17110C] border border-white/5">
                                        <div class="text-rose-400 font-bold">{{ number_format($stats['perempuan_total']) }} Perempuan</div>
                                    </div>
                                </div>
                            </div>
                            <div class="space-y-3 text-center">
                                <div class="font-extrabold text-white uppercase">ANGGOTA MUDA</div>
                                <div class="grid grid-cols-2 gap-3 text-left">
                                    <div class="p-3 rounded-xl bg-[#17110C] border border-white/5">
                                        <div class="text-sky-400 font-bold">{{ number_format($stats['laki_muda']) }} Laki-Laki</div>
                                    </div>
                                    <div class="p-3 rounded-xl bg-[#17110C] border border-white/5">
                                        <div class="text-rose-400 font-bold">{{ number_format($stats['perempuan_muda']) }} Perempuan</div>
                                    </div>
                                </div>
                            </div>
                            <div class="space-y-3 text-center">
                                <div class="font-extrabold text-white uppercase">ANGGOTA DEWASA</div>
                                <div class="grid grid-cols-2 gap-3 text-left">
                                    <div class="p-3 rounded-xl bg-[#17110C] border border-white/5">
                                        <div class="text-sky-400 font-bold">{{ number_format($stats['laki_dewasa']) }} Laki-Laki</div>
                                    </div>
                                    <div class="p-3 rounded-xl bg-[#17110C] border border-white/5">
                                        <div class="text-rose-400 font-bold">{{ number_format($stats['perempuan_dewasa']) }} Perempuan</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section: ANGGOTA MENURUT JENJANG DAN KATEGORI -->
                    <div class="rounded-2xl bg-[#241A12] border border-white/10 overflow-hidden">
                        <div class="px-4 py-2.5 bg-emerald-500/20 border-b border-emerald-500/20 text-center text-xs font-extrabold uppercase tracking-wider text-emerald-200">
                            ANGGOTA MENURUT JENJANG DAN KATEGORI
                        </div>
                        <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-6 text-xs">
                            <div class="space-y-2.5">
                                @foreach([
                                    ['label' => 'Pramuka Siaga', 'val' => $stats['siaga']],
                                    ['label' => 'Pramuka Penggalang', 'val' => $stats['penggalang']],
                                    ['label' => 'Pramuka Penegak', 'val' => $stats['penegak']],
                                    ['label' => 'Pramuka Pandega', 'val' => $stats['pandega']],
                                ] as $row)
                                    <div class="flex items-center justify-between p-3 rounded-xl bg-[#17110C] border border-white/5">
                                        <span class="font-semibold text-scout-200">{{ $row['label'] }}</span>
                                        <span class="font-mono font-bold text-white">{{ number_format($row['val']) }} Orang</span>
                                    </div>
                                @endforeach
                            </div>
                            <div class="space-y-2.5">
                                @foreach([
                                    ['label' => 'Andalan', 'val' => $stats['andalan']],
                                    ['label' => 'Pembina', 'val' => $stats['pembina']],
                                    ['label' => 'Pelatih', 'val' => $stats['pelatih']],
                                    ['label' => 'Mabi', 'val' => $stats['mabi']],
                                ] as $row)
                                    <div class="flex items-center justify-between p-3 rounded-xl bg-[#17110C] border border-white/5">
                                        <span class="font-semibold text-scout-200">{{ $row['label'] }}</span>
                                        <span class="font-mono font-bold text-white">{{ number_format($row['val']) }} Orang</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ==================== TAB 2: DATABASE KWARTIR ==================== -->
            <section x-show="activeTab === 'database_kwartir'" x-cloak class="space-y-5">
                <div class="rounded-2xl bg-[#1E1610] border border-white/10 p-5 sm:p-6 space-y-5">
                    <div class="border-b border-white/10 pb-3">
                        <h2 class="text-lg font-extrabold text-white">DATA KWARTIR</h2>
                        <p class="text-xs italic text-amberScout-400">KWARTIR RANTING {{ strtoupper($kwarranName) }}</p>
                    </div>

                    <div id="kwartirDeskMap" class="w-full h-80 rounded-2xl border border-white/10 overflow-hidden bg-[#17110C]"></div>

                    <div class="overflow-x-auto rounded-xl border border-white/10 bg-[#17110C]">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-white/10 text-[11px] font-bold uppercase text-scout-300 bg-[#241A12]">
                                    <th class="py-3 px-4">#</th>
                                    <th class="py-3 px-4">KWARTIR</th>
                                    <th class="py-3 px-4">KATEGORI</th>
                                    <th class="py-3 px-4">WILAYAH</th>
                                    <th class="py-3 px-4">ALAMAT</th>
                                    <th class="py-3 px-4">KECAMATAN</th>
                                    <th class="py-3 px-4">TELPON</th>
                                    <th class="py-3 px-4">STATUS AKTIF</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="hover:bg-white/[0.03]">
                                    <td class="py-3 px-4 font-mono text-scout-400">1</td>
                                    <td class="py-3 px-4 font-bold text-amberScout-400">{{ $displayInstansi }}</td>
                                    <td class="py-3 px-4 text-scout-200">{{ $instansi->cat_instansi ?? 'KWARRAN' }}</td>
                                    <td class="py-3 px-4 text-scout-200">{{ $wilayahLabel }}</td>
                                    <td class="py-3 px-4 text-scout-300 max-w-xs">{{ $alamatKwartir }}</td>
                                    <td class="py-3 px-4 text-scout-200">{{ strtoupper($kwarranName) }}</td>
                                    <td class="py-3 px-4 font-mono text-scout-200">{{ $telpKwartir }}</td>
                                    <td class="py-3 px-4">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                                            {{ $statusKwartir }}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- ==================== TAB 3: PENGURUS KWARTIR ==================== -->
            <section x-show="activeTab === 'pengurus_kwartir'" x-cloak class="space-y-5">
                <div class="rounded-2xl bg-[#1E1610] border border-white/10 p-5 sm:p-6 space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-3">
                        <div>
                            <h2 class="text-lg font-extrabold text-white">DATA PENGURUS KWARTIR</h2>
                            <p class="text-xs italic text-amberScout-400">KWARTIR RANTING {{ strtoupper($kwarranName) }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select x-model.number="pkPerPage" @change="pkPage = 1" class="min-h-[38px] px-3 py-1.5 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white">
                                <option value="7">Show 7</option>
                                <option value="10">Show 10</option>
                                <option value="25">Show 25</option>
                            </select>
                            <input type="text" x-model.debounce.150ms="pkSearch" @input="pkPage = 1" placeholder="Cari nama atau jabatan..." class="w-56 min-h-[38px] px-3 py-1.5 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white placeholder:text-scout-400 focus:border-amberScout-400 focus:outline-none">
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-white/10 bg-[#17110C]">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-white/10 text-[11px] font-bold uppercase text-scout-300 bg-[#241A12]">
                                    <th class="py-3 px-4">#</th>
                                    <th class="py-3 px-4">KWARTIR</th>
                                    <th class="py-3 px-4">JABATAN</th>
                                    <th class="py-3 px-4">NOMOR ANGGOTA</th>
                                    <th class="py-3 px-4">NAMA</th>
                                    <th class="py-3 px-4">URUTAN</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                <template x-if="paginatedPk.length === 0">
                                    <tr><td colspan="6" class="py-8 px-4 text-center text-scout-400">Tidak ada data pengurus kwartir.</td></tr>
                                </template>
                                <template x-for="(row, idx) in paginatedPk" :key="row.id">
                                    <tr class="hover:bg-white/[0.03]">
                                        <td class="py-3 px-4 font-mono text-scout-400" x-text="((pkPage - 1) * pkPerPage) + idx + 1"></td>
                                        <td class="py-3 px-4 font-bold text-amberScout-400" x-text="row.kwartir"></td>
                                        <td class="py-3 px-4 text-scout-200" x-text="row.jabatan"></td>
                                        <td class="py-3 px-4 font-mono text-scout-300" x-text="row.nia"></td>
                                        <td class="py-3 px-4 font-bold text-white" x-text="row.nama"></td>
                                        <td class="py-3 px-4 font-mono text-scout-300" x-text="row.urutan"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex items-center justify-between text-xs text-scout-300">
                        <span>Menampilkan <strong class="text-white" x-text="paginatedPk.length"></strong> dari <strong class="text-white" x-text="filteredPk.length"></strong> entri</span>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="if (pkPage > 1) pkPage--" :disabled="pkPage <= 1" class="px-3 py-1.5 rounded-lg bg-[#241A12] border border-white/10 text-white disabled:opacity-40">Previous</button>
                            <span class="font-mono" x-text="pkPage + ' / ' + totalPkPages"></span>
                            <button type="button" @click="if (pkPage < totalPkPages) pkPage++" :disabled="pkPage >= totalPkPages" class="px-3 py-1.5 rounded-lg bg-[#241A12] border border-white/10 text-white disabled:opacity-40">Next</button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ==================== TAB 4: DATABASE GUDEP (PETA + FILTER + 7 ROWS) ==================== -->
            <section x-show="activeTab === 'database_gudep'" x-cloak class="space-y-5">
                <div class="rounded-2xl bg-[#1E1610] border border-white/10 p-5 sm:p-6 space-y-5">
                    <div class="border-b border-white/10 pb-3">
                        <h2 class="text-lg font-extrabold text-white">DATA GUDEP</h2>
                        <p class="text-xs italic text-amberScout-400">KWARTIR RANTING {{ strtoupper($kwarranName) }} ({{ number_format(count($gudepRows)) }} GUDEP)</p>
                    </div>

                    <!-- Map Pin Semua Gudep -->
                    <div id="gudepDeskMap" class="w-full h-80 rounded-2xl border border-white/10 overflow-hidden bg-[#17110C]"></div>

                    <!-- Filter Bar (Desa/Kel, Jenjang, Status, Show 7, Search Nama/Lokasi) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
                        <div class="lg:col-span-3">
                            <select x-model="gudepDesa" @change="gudepPage = 1; updateGudepMarkers()" class="w-full min-h-[40px] px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white focus:border-amberScout-400 focus:outline-none">
                                <option value="">-- DESA / KELURAHAN --</option>
                                @foreach($desaOptions as $desa)
                                    <option value="{{ $desa }}">{{ $desa }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="lg:col-span-2">
                            <select x-model="gudepJenjang" @change="gudepPage = 1; updateGudepMarkers()" class="w-full min-h-[40px] px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white focus:border-amberScout-400 focus:outline-none">
                                <option value="">Semua Jenjang</option>
                                @foreach($jenjangOptions as $jenjang)
                                    <option value="{{ $jenjang }}">{{ $jenjang }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="lg:col-span-2">
                            <select x-model="gudepStatus" @change="gudepPage = 1; updateGudepMarkers()" class="w-full min-h-[40px] px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white focus:border-amberScout-400 focus:outline-none">
                                <option value="">Semua Status</option>
                                <option value="AKTIF">AKTIF</option>
                                <option value="TIDAK AKTIF">TIDAK AKTIF</option>
                            </select>
                        </div>
                        <div class="lg:col-span-2">
                            <select x-model.number="gudepPerPage" @change="gudepPage = 1" class="w-full min-h-[40px] px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white focus:border-amberScout-400 focus:outline-none">
                                <option value="7">Show 7</option>
                                <option value="10">Show 10</option>
                                <option value="25">Show 25</option>
                                <option value="50">Show 50</option>
                            </select>
                        </div>
                        <div class="lg:col-span-3">
                            <input
                                type="text"
                                x-model.debounce.150ms="gudepSearch"
                                @input="gudepPage = 1; updateGudepMarkers()"
                                placeholder="Cari nama gudep / lokasi desa..."
                                class="w-full min-h-[40px] px-3.5 py-2 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white placeholder:text-scout-400 focus:border-amberScout-400 focus:outline-none"
                            >
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-white/10 bg-[#17110C]">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-white/10 text-[11px] font-bold uppercase text-scout-300 bg-[#241A12]">
                                    <th class="py-3 px-3">#</th>
                                    <th class="py-3 px-3">GUDEP</th>
                                    <th class="py-3 px-3">NO GUDEP PUTRA</th>
                                    <th class="py-3 px-3">NO GUDEP PUTRI</th>
                                    <th class="py-3 px-3">PANGKALAN</th>
                                    <th class="py-3 px-3">JENJANG</th>
                                    <th class="py-3 px-3">DESA/KELURAHAN</th>
                                    <th class="py-3 px-3">KECAMATAN</th>
                                    <th class="py-3 px-3">STATUS AKTIF</th>
                                    <th class="py-3 px-3 text-right">PEMBINA</th>
                                    <th class="py-3 px-3 text-right">PELATIH</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                <template x-if="paginatedGudeps.length === 0">
                                    <tr><td colspan="11" class="py-8 px-4 text-center text-scout-400">Tidak ada Gugus Depan yang cocok dengan filter pencarian.</td></tr>
                                </template>
                                <template x-for="(item, idx) in paginatedGudeps" :key="item.id">
                                    <tr class="hover:bg-white/[0.03]">
                                        <td class="py-3 px-3 font-mono text-scout-400" x-text="((gudepPage - 1) * gudepPerPage) + idx + 1"></td>
                                        <td class="py-3 px-3 font-bold text-white" x-text="item.gudep"></td>
                                        <td class="py-3 px-3 font-mono text-scout-200" x-text="item.no_pa"></td>
                                        <td class="py-3 px-3 font-mono text-scout-200" x-text="item.no_pi"></td>
                                        <td class="py-3 px-3 text-scout-200" x-text="item.pangkalan"></td>
                                        <td class="py-3 px-3 text-scout-300" x-text="item.jenjang"></td>
                                        <td class="py-3 px-3 text-amberScout-400 font-semibold" x-text="item.desa"></td>
                                        <td class="py-3 px-3 text-scout-300" x-text="item.kecamatan"></td>
                                        <td class="py-3 px-3">
                                            <span
                                                :class="item.status === 'AKTIF' ? 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30' : 'bg-white/5 text-scout-400 border-white/10'"
                                                class="px-2 py-0.5 rounded-full text-[10px] font-extrabold border whitespace-nowrap"
                                                x-text="item.status"
                                            ></span>
                                        </td>
                                        <td class="py-3 px-3 text-right font-mono text-white" x-text="item.pembina"></td>
                                        <td class="py-3 px-3 text-right font-mono text-white" x-text="item.pelatih"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-scout-300">
                        <span>
                            Showing <strong class="text-white" x-text="filteredGudeps.length === 0 ? 0 : ((gudepPage - 1) * gudepPerPage) + 1"></strong>
                            to <strong class="text-white" x-text="Math.min(gudepPage * gudepPerPage, filteredGudeps.length)"></strong>
                            of <strong class="text-white" x-text="filteredGudeps.length"></strong> entries
                        </span>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="if (gudepPage > 1) gudepPage--" :disabled="gudepPage <= 1" class="px-3 py-1.5 rounded-lg bg-[#241A12] border border-white/10 text-white disabled:opacity-40">Previous</button>
                            <span class="font-mono" x-text="gudepPage + ' / ' + totalGudepPages"></span>
                            <button type="button" @click="if (gudepPage < totalGudepPages) gudepPage++" :disabled="gudepPage >= totalGudepPages" class="px-3 py-1.5 rounded-lg bg-[#241A12] border border-white/10 text-white disabled:opacity-40">Next</button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ==================== TAB 5: PENGURUS GUDEP (7 ROWS) ==================== -->
            <section x-show="activeTab === 'pengurus_gudep'" x-cloak class="space-y-5">
                <div class="rounded-2xl bg-[#1E1610] border border-white/10 p-5 sm:p-6 space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-3">
                        <div>
                            <h2 class="text-lg font-extrabold text-white">DATA PENGURUS GUDEP</h2>
                            <p class="text-xs italic text-amberScout-400">KWARTIR RANTING {{ strtoupper($kwarranName) }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select x-model.number="pgPerPage" @change="pgPage = 1" class="min-h-[38px] px-3 py-1.5 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white">
                                <option value="7">Show 7</option>
                                <option value="10">Show 10</option>
                                <option value="25">Show 25</option>
                            </select>
                            <input type="text" x-model.debounce.150ms="pgSearch" @input="pgPage = 1" placeholder="Cari nama pengurus / gudep..." class="w-60 min-h-[38px] px-3 py-1.5 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white placeholder:text-scout-400 focus:border-amberScout-400 focus:outline-none">
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-white/10 bg-[#17110C]">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-white/10 text-[11px] font-bold uppercase text-scout-300 bg-[#241A12]">
                                    <th class="py-3 px-4">#</th>
                                    <th class="py-3 px-4">GUDEP</th>
                                    <th class="py-3 px-4">JABATAN</th>
                                    <th class="py-3 px-4">NOMOR ANGGOTA</th>
                                    <th class="py-3 px-4">NAMA</th>
                                    <th class="py-3 px-4">URUTAN</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                <template x-if="paginatedPg.length === 0">
                                    <tr><td colspan="6" class="py-8 px-4 text-center text-scout-400">Tidak ada data pengurus gudep yang cocok.</td></tr>
                                </template>
                                <template x-for="(row, idx) in paginatedPg" :key="row.id">
                                    <tr class="hover:bg-white/[0.03]">
                                        <td class="py-3 px-4 font-mono text-scout-400" x-text="((pgPage - 1) * pgPerPage) + idx + 1"></td>
                                        <td class="py-3 px-4 font-bold text-amberScout-400" x-text="row.gudep"></td>
                                        <td class="py-3 px-4 text-scout-200" x-text="row.jabatan"></td>
                                        <td class="py-3 px-4 font-mono text-scout-300" x-text="row.nia"></td>
                                        <td class="py-3 px-4 font-bold text-white" x-text="row.nama"></td>
                                        <td class="py-3 px-4 font-mono text-scout-300" x-text="row.urutan"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-scout-300">
                        <span>
                            Showing <strong class="text-white" x-text="filteredPg.length === 0 ? 0 : ((pgPage - 1) * pgPerPage) + 1"></strong>
                            to <strong class="text-white" x-text="Math.min(pgPage * pgPerPage, filteredPg.length)"></strong>
                            of <strong class="text-white" x-text="filteredPg.length"></strong> entries
                        </span>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="if (pgPage > 1) pgPage--" :disabled="pgPage <= 1" class="px-3 py-1.5 rounded-lg bg-[#241A12] border border-white/10 text-white disabled:opacity-40">Previous</button>
                            <span class="font-mono" x-text="pgPage + ' / ' + totalPgPages"></span>
                            <button type="button" @click="if (pgPage < totalPgPages) pgPage++" :disabled="pgPage >= totalPgPages" class="px-3 py-1.5 rounded-lg bg-[#241A12] border border-white/10 text-white disabled:opacity-40">Next</button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ==================== TAB 6: ANGGOTA MUDA ==================== -->
            <section x-show="activeTab === 'anggota_muda'" x-cloak class="space-y-5">
                <div class="rounded-2xl bg-[#1E1610] border border-white/10 p-5 sm:p-6 space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-3">
                        <div>
                            <h2 class="text-lg font-extrabold text-white">DATA ANGGOTA MUDA</h2>
                            <p class="text-xs italic text-amberScout-400">KWARTIR RANTING {{ strtoupper($kwarranName) }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select x-model.number="amPerPage" @change="amPage = 1" class="min-h-[38px] px-3 py-1.5 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white">
                                <option value="7">Show 7</option>
                                <option value="10">Show 10</option>
                                <option value="25">Show 25</option>
                            </select>
                            <input type="text" x-model.debounce.150ms="amSearch" @input="amPage = 1" placeholder="Cari nama, NIA, atau gudep..." class="w-56 min-h-[38px] px-3 py-1.5 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white placeholder:text-scout-400 focus:border-amberScout-400 focus:outline-none">
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-white/10 bg-[#17110C]">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-white/10 text-[11px] font-bold uppercase text-scout-300 bg-[#241A12]">
                                    <th class="py-3 px-4">#</th>
                                    <th class="py-3 px-4">NIA</th>
                                    <th class="py-3 px-4">NAMA ANGGOTA</th>
                                    <th class="py-3 px-4">L/P</th>
                                    <th class="py-3 px-4">GOLONGAN</th>
                                    <th class="py-3 px-4">GUGUS DEPAN</th>
                                    <th class="py-3 px-4">STATUS</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                <template x-if="paginatedAm.length === 0">
                                    <tr><td colspan="7" class="py-8 px-4 text-center text-scout-400">Belum ada data anggota muda yang tercatat pada database lokal untuk Kwarran ini.</td></tr>
                                </template>
                                <template x-for="(row, idx) in paginatedAm" :key="row.id">
                                    <tr class="hover:bg-white/[0.03]">
                                        <td class="py-3 px-4 font-mono text-scout-400" x-text="((amPage - 1) * amPerPage) + idx + 1"></td>
                                        <td class="py-3 px-4 font-mono text-scout-300" x-text="row.nia"></td>
                                        <td class="py-3 px-4 font-bold text-white" x-text="row.nama"></td>
                                        <td class="py-3 px-4 text-scout-200" x-text="row.jk"></td>
                                        <td class="py-3 px-4 text-amberScout-400" x-text="row.golongan"></td>
                                        <td class="py-3 px-4 text-scout-300" x-text="row.gudep"></td>
                                        <td class="py-3 px-4 text-emerald-300 font-bold" x-text="row.status"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- ==================== TAB 7: ANGGOTA DEWASA ==================== -->
            <section x-show="activeTab === 'anggota_dewasa'" x-cloak class="space-y-5">
                <div class="rounded-2xl bg-[#1E1610] border border-white/10 p-5 sm:p-6 space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-3">
                        <div>
                            <h2 class="text-lg font-extrabold text-white">DATA ANGGOTA DEWASA</h2>
                            <p class="text-xs italic text-amberScout-400">KWARTIR RANTING {{ strtoupper($kwarranName) }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select x-model.number="adPerPage" @change="adPage = 1" class="min-h-[38px] px-3 py-1.5 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white">
                                <option value="7">Show 7</option>
                                <option value="10">Show 10</option>
                                <option value="25">Show 25</option>
                            </select>
                            <input type="text" x-model.debounce.150ms="adSearch" @input="adPage = 1" placeholder="Cari nama, NIA, atau gudep..." class="w-56 min-h-[38px] px-3 py-1.5 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white placeholder:text-scout-400 focus:border-amberScout-400 focus:outline-none">
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-white/10 bg-[#17110C]">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-white/10 text-[11px] font-bold uppercase text-scout-300 bg-[#241A12]">
                                    <th class="py-3 px-4">#</th>
                                    <th class="py-3 px-4">NIA</th>
                                    <th class="py-3 px-4">NAMA ANGGOTA</th>
                                    <th class="py-3 px-4">L/P</th>
                                    <th class="py-3 px-4">KATEGORI</th>
                                    <th class="py-3 px-4">GUGUS DEPAN</th>
                                    <th class="py-3 px-4">STATUS</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                <template x-if="paginatedAd.length === 0">
                                    <tr><td colspan="7" class="py-8 px-4 text-center text-scout-400">Belum ada data anggota dewasa yang tercatat pada database lokal untuk Kwarran ini.</td></tr>
                                </template>
                                <template x-for="(row, idx) in paginatedAd" :key="row.id">
                                    <tr class="hover:bg-white/[0.03]">
                                        <td class="py-3 px-4 font-mono text-scout-400" x-text="((adPage - 1) * adPerPage) + idx + 1"></td>
                                        <td class="py-3 px-4 font-mono text-scout-300" x-text="row.nia"></td>
                                        <td class="py-3 px-4 font-bold text-white" x-text="row.nama"></td>
                                        <td class="py-3 px-4 text-scout-200" x-text="row.jk"></td>
                                        <td class="py-3 px-4 text-amberScout-400" x-text="row.kategori"></td>
                                        <td class="py-3 px-4 text-scout-300" x-text="row.gudep"></td>
                                        <td class="py-3 px-4 text-emerald-300 font-bold" x-text="row.status"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

        </main>
    </div>

    <footer class="bg-[#120D09] border-t border-white/10 py-4 text-center text-xs text-scout-400">
        Diskominfo &copy; {{ date('Y') }} &middot; Smart Scout Kwarcab Kabupaten Bogor
    </footer>
</div>

<script>
    const deskMapRuntime = {
        kwartirMap: null,
        gudepMap: null,
        gudepLayer: null,
    };

    function kwarranDeskApp(payload) {
        return {
            activeTab: 'informasi',
            gudeps: Array.isArray(payload.gudeps) ? payload.gudeps : [],
            pengurusKwartir: Array.isArray(payload.pengurusKwartir) ? payload.pengurusKwartir : [],
            pengurusGudep: Array.isArray(payload.pengurusGudep) ? payload.pengurusGudep : [],
            anggotaMuda: Array.isArray(payload.anggotaMuda) ? payload.anggotaMuda : [],
            anggotaDewasa: Array.isArray(payload.anggotaDewasa) ? payload.anggotaDewasa : [],
            kwartirCenter: payload.kwartirCenter || { lat: -6.473271, lng: 106.853688, label: 'KWARRAN', alamat: '-' },

            // Filters & 7-row default pagination
            gudepSearch: '',
            gudepDesa: '',
            gudepJenjang: '',
            gudepStatus: '',
            gudepPage: 1,
            gudepPerPage: 7,

            pkSearch: '',
            pkPage: 1,
            pkPerPage: 7,

            pgSearch: '',
            pgPage: 1,
            pgPerPage: 7,

            amSearch: '',
            amPage: 1,
            amPerPage: 7,

            adSearch: '',
            adPage: 1,
            adPerPage: 7,

            switchTab(tab) {
                this.activeTab = tab;
                this.$nextTick(() => {
                    if (tab === 'database_kwartir' && deskMapRuntime.kwartirMap) {
                        setTimeout(() => deskMapRuntime.kwartirMap.invalidateSize(), 120);
                    }
                    if (tab === 'database_gudep' && deskMapRuntime.gudepMap) {
                        setTimeout(() => {
                            deskMapRuntime.gudepMap.invalidateSize();
                            this.updateGudepMarkers();
                        }, 120);
                    }
                });
            },

            initMaps() {
                const tryInit = () => {
                    if (typeof L === 'undefined') {
                        setTimeout(tryInit, 150);
                        return;
                    }

                    const kwEl = document.getElementById('kwartirDeskMap');
                    if (kwEl && !deskMapRuntime.kwartirMap) {
                        deskMapRuntime.kwartirMap = L.map('kwartirDeskMap').setView([this.kwartirCenter.lat, this.kwartirCenter.lng], 13);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; OpenStreetMap contributors'
                        }).addTo(deskMapRuntime.kwartirMap);
                        L.marker([this.kwartirCenter.lat, this.kwartirCenter.lng])
                            .addTo(deskMapRuntime.kwartirMap)
                            .bindPopup(`<strong>${this.kwartirCenter.label}</strong><br>${this.kwartirCenter.alamat}`);
                    }

                    const gdEl = document.getElementById('gudepDeskMap');
                    if (gdEl && !deskMapRuntime.gudepMap) {
                        deskMapRuntime.gudepMap = L.map('gudepDeskMap').setView([this.kwartirCenter.lat, this.kwartirCenter.lng], 12);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; OpenStreetMap contributors'
                        }).addTo(deskMapRuntime.gudepMap);
                        deskMapRuntime.gudepLayer = L.layerGroup().addTo(deskMapRuntime.gudepMap);
                        this.updateGudepMarkers();
                    }
                };
                tryInit();
            },

            updateGudepMarkers() {
                if (!deskMapRuntime.gudepLayer || typeof L === 'undefined') return;
                deskMapRuntime.gudepLayer.clearLayers();

                const points = [];
                this.filteredGudeps.forEach((item) => {
                    const lat = Number(item.lat);
                    const lng = Number(item.lng);
                    if (
                        item.lat !== null &&
                        item.lng !== null &&
                        !Number.isNaN(lat) &&
                        !Number.isNaN(lng) &&
                        lat >= -7.5 && lat <= -5.8 &&
                        lng >= 106.0 && lng <= 107.6
                    ) {
                        points.push([lat, lng]);
                        L.circleMarker([lat, lng], {
                            radius: 6,
                            color: '#17110C',
                            weight: 1.5,
                            fillColor: item.status === 'AKTIF' ? '#10B981' : '#F5C451',
                            fillOpacity: 0.9,
                        })
                        .bindPopup(`<strong>${item.gudep}</strong><br>${item.desa} &middot; ${item.status}`)
                        .addTo(deskMapRuntime.gudepLayer);
                    }
                });

                if (deskMapRuntime.gudepMap) {
                    if (points.length > 1) {
                        deskMapRuntime.gudepMap.fitBounds(points, { padding: [24, 24], maxZoom: 14 });
                    } else if (points.length === 1) {
                        deskMapRuntime.gudepMap.setView(points[0], 14);
                    } else {
                        deskMapRuntime.gudepMap.setView([this.kwartirCenter.lat, this.kwartirCenter.lng], 12);
                    }
                }
            },

            get filteredGudeps() {
                const q = this.gudepSearch.trim().toLowerCase();
                return this.gudeps.filter((item) => {
                    if (this.gudepDesa !== '' && item.desa !== this.gudepDesa) return false;
                    if (this.gudepJenjang !== '' && item.jenjang !== this.gudepJenjang) return false;
                    if (this.gudepStatus !== '' && item.status !== this.gudepStatus) return false;
                    if (q !== '') {
                        const hay = `${item.gudep} ${item.pangkalan} ${item.desa} ${item.kecamatan} ${item.no_pa} ${item.no_pi}`.toLowerCase();
                        return hay.includes(q);
                    }
                    return true;
                });
            },
            get totalGudepPages() { return Math.max(1, Math.ceil(this.filteredGudeps.length / this.gudepPerPage)); },
            get paginatedGudeps() {
                const start = (this.gudepPage - 1) * this.gudepPerPage;
                return this.filteredGudeps.slice(start, start + this.gudepPerPage);
            },

            get filteredPk() {
                const q = this.pkSearch.trim().toLowerCase();
                if (!q) return this.pengurusKwartir;
                return this.pengurusKwartir.filter((r) => `${r.nama} ${r.jabatan} ${r.nia}`.toLowerCase().includes(q));
            },
            get totalPkPages() { return Math.max(1, Math.ceil(this.filteredPk.length / this.pkPerPage)); },
            get paginatedPk() {
                const start = (this.pkPage - 1) * this.pkPerPage;
                return this.filteredPk.slice(start, start + this.pkPerPage);
            },

            get filteredPg() {
                const q = this.pgSearch.trim().toLowerCase();
                if (!q) return this.pengurusGudep;
                return this.pengurusGudep.filter((r) => `${r.nama} ${r.gudep} ${r.jabatan} ${r.nia}`.toLowerCase().includes(q));
            },
            get totalPgPages() { return Math.max(1, Math.ceil(this.filteredPg.length / this.pgPerPage)); },
            get paginatedPg() {
                const start = (this.pgPage - 1) * this.pgPerPage;
                return this.filteredPg.slice(start, start + this.pgPerPage);
            },

            get filteredAm() {
                const q = this.amSearch.trim().toLowerCase();
                if (!q) return this.anggotaMuda;
                return this.anggotaMuda.filter((r) => `${r.nama} ${r.nia} ${r.gudep} ${r.golongan}`.toLowerCase().includes(q));
            },
            get paginatedAm() {
                const start = (this.amPage - 1) * this.amPerPage;
                return this.filteredAm.slice(start, start + this.amPerPage);
            },

            get filteredAd() {
                const q = this.adSearch.trim().toLowerCase();
                if (!q) return this.anggotaDewasa;
                return this.anggotaDewasa.filter((r) => `${r.nama} ${r.nia} ${r.gudep} ${r.kategori}`.toLowerCase().includes(q));
            },
            get paginatedAd() {
                const start = (this.adPage - 1) * this.adPerPage;
                return this.filteredAd.slice(start, start + this.adPerPage);
            },
        };
    }
</script>
@endsection
