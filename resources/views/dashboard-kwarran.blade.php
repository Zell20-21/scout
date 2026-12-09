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
            'id_gudepjenjang' => (int) ($item->id_gudepjenjang ?? 1),
            'jenjang' => $item->jenjang ?? 'Lainnya',
            'desa' => ($item->str_desa && $item->str_desa !== '-') ? $item->str_desa : '-',
            'kecamatan' => ($item->str_kec && $item->str_kec !== '-') ? $item->str_kec : strtoupper($kwarranName),
            'gudep_addr' => $item->gudep_addr ?? '-',
            'status' => strtoupper((string) ($item->st_aktif ?? 'TIDAK AKTIF')),
            'pembina' => (int) ($item->jum_pembina ?? 0),
            'pelatih' => (int) ($item->jum_pelatih ?? 0),
            'lat' => $coords[0] ?? null,
            'lng' => $coords[1] ?? null,
            'gps_lat' => $item->gps_lat ?? '',
            'gps_long' => $item->gps_long ?? '',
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
        'jk' => $item->jenis_kel ?: 'LAKI-LAKI',
        'golongan' => $item->jenis_anggota ?: 'MUDA',
        'jenis_anggota' => strtoupper((string) ($item->jenis_anggota ?? 'MUDA')),
        'id_kec' => (int) ($item->id_kec ?? ($instansi->id_kec ?? 0)),
        'id_kel' => (int) ($item->id_kel ?? 0),
        'id_pandulevel' => (int) ($item->id_pandulevel ?? 1),
        'id_pandusku' => (int) ($item->id_pandusku ?? 0),
        'jum_skk' => (int) ($item->jum_skk ?? 0),
        'tahun_masuk' => (int) ($item->tahun_masuk ?? date('Y')),
        'unit_tugas' => $item->unit_tugas ?? '',
        'sertifikasi' => $item->sertifikasi ?? '-',
        'masa_bakti' => $item->masa_bakti ?? '-',
        'comt_anggota' => $item->comt_anggota ?? '-',
        'id_gudep' => (int) ($item->id_gudep ?? 0),
        'gudep' => $item->gudep ?: '-',
        'kwartir' => $displayInstansi,
        'status' => strtoupper((string) ($item->status_aktif ?? 'AKTIF')),
        'tempat_lahir' => $item->tempat_lahir ?? 'BOGOR',
        'tgl_lahir' => $item->tgl_lahir ?? '2010-01-01',
        'telp_anggota' => $item->telp_anggota ?? '-',
        'email_anggota' => $item->email_anggota ?? '-',
        'addr_anggota' => $item->addr_anggota ?? '-',
    ])->values()->all();

    $anggotaDewasaRows = $anggotaDewasa->map(fn (object $item, int $idx): array => [
        'id' => $item->id_anggota ?? ($idx + 1),
        'nia' => $item->no_nia ?: '-',
        'nama' => $item->name_anggota ?? '-',
        'jk' => $item->jenis_kel ?: 'LAKI-LAKI',
        'kategori' => $item->jenis_anggota ?: ($item->unit_tugas ?: 'DEWASA'),
        'jenis_anggota' => strtoupper((string) ($item->jenis_anggota ?? 'DEWASA')),
        'id_kec' => (int) ($item->id_kec ?? ($instansi->id_kec ?? 0)),
        'id_kel' => (int) ($item->id_kel ?? 0),
        'id_pandulevel' => (int) ($item->id_pandulevel ?? 6),
        'id_pandusku' => (int) ($item->id_pandusku ?? 0),
        'jum_skk' => (int) ($item->jum_skk ?? 0),
        'tahun_masuk' => (int) ($item->tahun_masuk ?? date('Y')),
        'unit_tugas' => $item->unit_tugas ?? '',
        'sertifikasi' => $item->sertifikasi ?? '-',
        'masa_bakti' => $item->masa_bakti ?? '-',
        'comt_anggota' => $item->comt_anggota ?? '-',
        'id_gudep' => (int) ($item->id_gudep ?? 0),
        'gudep' => $item->gudep ?: '-',
        'kwartir' => $displayInstansi,
        'status' => strtoupper((string) ($item->status_aktif ?? 'AKTIF')),
        'tempat_lahir' => $item->tempat_lahir ?? 'BOGOR',
        'tgl_lahir' => $item->tgl_lahir ?? '1990-01-01',
        'telp_anggota' => $item->telp_anggota ?? '-',
        'email_anggota' => $item->email_anggota ?? '-',
        'addr_anggota' => $item->addr_anggota ?? '-',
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
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-3">
                        <div>
                            <h2 class="text-lg font-extrabold text-white">DATA GUDEP</h2>
                            <p class="text-xs italic text-amberScout-400">KWARTIR RANTING {{ strtoupper($kwarranName) }} (<span x-text="gudeps.length"></span> GUDEP)</p>
                        </div>
                        <button type="button" @click="openGudepModal()" class="px-3.5 py-2 rounded-xl bg-amberScout-400 hover:bg-amberScout-300 text-scout-950 text-xs font-extrabold transition-colors inline-flex items-center gap-1.5 self-start sm:self-auto">
                            <span>+ Tambah Gudep</span>
                        </button>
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
                                    <th class="py-3 px-3 text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                <template x-if="paginatedGudeps.length === 0">
                                    <tr><td colspan="12" class="py-8 px-4 text-center text-scout-400">Tidak ada Gugus Depan yang cocok dengan filter pencarian.</td></tr>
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
                                        <td class="py-3 px-3 text-center whitespace-nowrap space-x-1">
                                            <button type="button" @click="openGudepModal(item)" class="px-2.5 py-1 rounded-lg bg-amberScout-400/15 hover:bg-amberScout-400/25 border border-amberScout-400/35 text-amberScout-300 text-[11px] font-bold">Edit</button>
                                            <button type="button" @click="deleteGudep(item)" class="px-2.5 py-1 rounded-lg bg-rose-500/15 hover:bg-rose-500/25 border border-rose-500/35 text-rose-300 text-[11px] font-bold">Hapus</button>
                                        </td>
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
                <div class="rounded-2xl bg-[#1E1610] border border-white/10 p-5 sm:p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-extrabold text-white">DATA ANGGOTA MUDA</h2>
                            <p class="text-xs italic text-amberScout-400">{{ $displayInstansi }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select x-model.number="amPerPage" @change="amPage = 1" class="min-h-[38px] px-3 py-1.5 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white">
                                <option value="7">Show 7</option>
                                <option value="10">Show 10</option>
                                <option value="25">Show 25</option>
                            </select>
                            <input type="text" x-model.debounce.150ms="amSearch" @input="amPage = 1" placeholder="Cari nama, NIA, gudep..." class="w-56 min-h-[38px] px-3 py-1.5 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white placeholder:text-scout-400 focus:border-amberScout-400 focus:outline-none">
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 text-xs text-scout-300">
                        <span>
                            Showing <strong class="text-white" x-text="filteredAm.length === 0 ? 0 : ((amPage - 1) * amPerPage) + 1"></strong>
                            to <strong class="text-white" x-text="Math.min(amPage * amPerPage, filteredAm.length)"></strong>
                            of <strong class="text-white" x-text="filteredAm.length"></strong> entries
                        </span>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-[#241A12] hover:bg-white/10 border border-white/15 text-xs font-bold text-scout-100 transition-colors">
                                Cetak
                            </button>
                            <button type="button" @click="openAnggotaModal('MUDA')" class="px-4 py-2 rounded-xl bg-amberScout-400 hover:bg-amberScout-300 text-scout-950 text-xs font-extrabold transition-colors">
                                + Tambah
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-white/10 bg-[#17110C]">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-white/10 text-[11px] font-bold uppercase text-amberScout-400 bg-[#241A12]">
                                    <th class="py-3 px-4">#</th>
                                    <th class="py-3 px-4">NOMOR ANGGOTA</th>
                                    <th class="py-3 px-4">NAMA LENGKAP</th>
                                    <th class="py-3 px-4">JENIS KELAMIN</th>
                                    <th class="py-3 px-4">TEMPAT / TGL LAHIR</th>
                                    <th class="py-3 px-4">KWARTIR</th>
                                    <th class="py-3 px-4">GUDEP</th>
                                    <th class="py-3 px-4 text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                <template x-if="paginatedAm.length === 0">
                                    <tr><td colspan="8" class="py-8 px-4 text-center text-scout-400">Belum ada data anggota muda yang tercatat pada database lokal untuk Kwarran ini.</td></tr>
                                </template>
                                <template x-for="(row, idx) in paginatedAm" :key="row.id">
                                    <tr class="hover:bg-white/[0.03]">
                                        <td class="py-3 px-4 font-mono text-scout-400" x-text="((amPage - 1) * amPerPage) + idx + 1"></td>
                                        <td class="py-3 px-4 font-mono text-scout-300" x-text="row.nia"></td>
                                        <td class="py-3 px-4 font-bold text-white" x-text="row.nama"></td>
                                        <td class="py-3 px-4 text-scout-200" x-text="row.jk"></td>
                                        <td class="py-3 px-4 text-scout-300 font-mono" x-text="`${row.tempat_lahir || '-'}, ${row.tgl_lahir || '-'}`"></td>
                                        <td class="py-3 px-4 text-scout-200" x-text="row.kwartir"></td>
                                        <td class="py-3 px-4 text-scout-300" x-text="row.gudep"></td>
                                        <td class="py-3 px-4 text-center whitespace-nowrap space-x-1">
                                            <button type="button" @click="openAnggotaModal('MUDA', row)" class="px-2.5 py-1 rounded-lg bg-amberScout-400/15 hover:bg-amberScout-400/25 border border-amberScout-400/35 text-amberScout-300 text-[11px] font-bold">Edit</button>
                                            <button type="button" @click="deleteAnggota(row, 'MUDA')" class="px-2.5 py-1 rounded-lg bg-rose-500/15 hover:bg-rose-500/25 border border-rose-500/35 text-rose-300 text-[11px] font-bold">Hapus</button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div class="flex items-center justify-end gap-2 text-xs text-scout-300">
                        <button type="button" @click="if (amPage > 1) amPage--" :disabled="amPage <= 1" class="px-3 py-1.5 rounded-lg bg-[#241A12] border border-white/10 text-white disabled:opacity-40">Previous</button>
                        <span class="font-mono" x-text="amPage + ' / ' + totalAmPages"></span>
                        <button type="button" @click="if (amPage < totalAmPages) amPage++" :disabled="amPage >= totalAmPages" class="px-3 py-1.5 rounded-lg bg-[#241A12] border border-white/10 text-white disabled:opacity-40">Next</button>
                    </div>
                </div>
            </section>

            <!-- ==================== TAB 7: ANGGOTA DEWASA ==================== -->
            <section x-show="activeTab === 'anggota_dewasa'" x-cloak class="space-y-5">
                <div class="rounded-2xl bg-[#1E1610] border border-white/10 p-5 sm:p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-extrabold text-white">DATA ANGGOTA DEWASA</h2>
                            <p class="text-xs italic text-amberScout-400">{{ $displayInstansi }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select x-model.number="adPerPage" @change="adPage = 1" class="min-h-[38px] px-3 py-1.5 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white">
                                <option value="7">Show 7</option>
                                <option value="10">Show 10</option>
                                <option value="25">Show 25</option>
                            </select>
                            <input type="text" x-model.debounce.150ms="adSearch" @input="adPage = 1" placeholder="Cari nama, NIA, unit tugas..." class="w-56 min-h-[38px] px-3 py-1.5 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white placeholder:text-scout-400 focus:border-amberScout-400 focus:outline-none">
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 text-xs text-scout-300">
                        <span>
                            Showing <strong class="text-white" x-text="filteredAd.length === 0 ? 0 : ((adPage - 1) * adPerPage) + 1"></strong>
                            to <strong class="text-white" x-text="Math.min(adPage * adPerPage, filteredAd.length)"></strong>
                            of <strong class="text-white" x-text="filteredAd.length"></strong> entries
                        </span>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-[#241A12] hover:bg-white/10 border border-white/15 text-xs font-bold text-scout-100 transition-colors">
                                Cetak
                            </button>
                            <button type="button" @click="openAnggotaModal('DEWASA')" class="px-4 py-2 rounded-xl bg-amberScout-400 hover:bg-amberScout-300 text-scout-950 text-xs font-extrabold transition-colors">
                                + Tambah
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-white/10 bg-[#17110C]">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-white/10 text-[11px] font-bold uppercase text-amberScout-400 bg-[#241A12]">
                                    <th class="py-3 px-4">#</th>
                                    <th class="py-3 px-4">NOMOR ANGGOTA</th>
                                    <th class="py-3 px-4">NAMA LENGKAP</th>
                                    <th class="py-3 px-4">JENIS KELAMIN</th>
                                    <th class="py-3 px-4">TEMPAT / TGL LAHIR</th>
                                    <th class="py-3 px-4">KWARTIR</th>
                                    <th class="py-3 px-4">UNIT TUGAS</th>
                                    <th class="py-3 px-4 text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                <template x-if="paginatedAd.length === 0">
                                    <tr><td colspan="8" class="py-8 px-4 text-center text-scout-400">Belum ada data anggota dewasa yang tercatat pada database lokal untuk Kwarran ini.</td></tr>
                                </template>
                                <template x-for="(row, idx) in paginatedAd" :key="row.id">
                                    <tr class="hover:bg-white/[0.03]">
                                        <td class="py-3 px-4 font-mono text-scout-400" x-text="((adPage - 1) * adPerPage) + idx + 1"></td>
                                        <td class="py-3 px-4 font-mono text-scout-300" x-text="row.nia"></td>
                                        <td class="py-3 px-4 font-bold text-white" x-text="row.nama"></td>
                                        <td class="py-3 px-4 text-scout-200" x-text="row.jk"></td>
                                        <td class="py-3 px-4 text-scout-300 font-mono" x-text="`${row.tempat_lahir || '-'}, ${row.tgl_lahir || '-'}`"></td>
                                        <td class="py-3 px-4 text-scout-200" x-text="row.kwartir"></td>
                                        <td class="py-3 px-4 text-scout-300" x-text="row.unit_tugas || row.gudep || '-'"></td>
                                        <td class="py-3 px-4 text-center whitespace-nowrap space-x-1">
                                            <button type="button" @click="openAnggotaModal('DEWASA', row)" class="px-2.5 py-1 rounded-lg bg-amberScout-400/15 hover:bg-amberScout-400/25 border border-amberScout-400/35 text-amberScout-300 text-[11px] font-bold">Edit</button>
                                            <button type="button" @click="deleteAnggota(row, 'DEWASA')" class="px-2.5 py-1 rounded-lg bg-rose-500/15 hover:bg-rose-500/25 border border-rose-500/35 text-rose-300 text-[11px] font-bold">Hapus</button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div class="flex items-center justify-end gap-2 text-xs text-scout-300">
                        <button type="button" @click="if (adPage > 1) adPage--" :disabled="adPage <= 1" class="px-3 py-1.5 rounded-lg bg-[#241A12] border border-white/10 text-white disabled:opacity-40">Previous</button>
                        <span class="font-mono" x-text="adPage + ' / ' + totalAdPages"></span>
                        <button type="button" @click="if (adPage < totalAdPages) adPage++" :disabled="adPage >= totalAdPages" class="px-3 py-1.5 rounded-lg bg-[#241A12] border border-white/10 text-white disabled:opacity-40">Next</button>
                    </div>
                </div>
            </section>

        </main>
    </div>

    <!-- Toast Feedback -->
    <div x-show="toastMessage" x-cloak x-transition class="fixed bottom-5 right-5 z-50 px-4 py-3 rounded-xl border text-xs font-bold shadow-2xl" :class="toastType === 'error' ? 'bg-rose-950/95 border-rose-500/40 text-rose-200' : 'bg-emerald-950/95 border-emerald-500/40 text-emerald-200'" x-text="toastMessage"></div>

    <!-- Modal CRUD Gudep -->
    <div x-show="gudepModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
        <div @click.outside="gudepModalOpen = false" class="w-full max-w-2xl rounded-2xl bg-[#1E1610] border border-white/15 shadow-2xl overflow-hidden">
            <div class="px-5 py-4 bg-[#241A12] border-b border-white/10 flex items-center justify-between">
                <h3 class="text-sm font-extrabold text-white" x-text="gudepForm.id ? 'Edit Data Gugus Depan' : 'Tambah Data Gugus Depan'"></h3>
                <button type="button" @click="gudepModalOpen = false" class="text-scout-400 hover:text-white text-sm font-bold">&times;</button>
            </div>
            <form @submit.prevent="saveGudep()" class="p-5 space-y-4 max-h-[80vh] overflow-y-auto text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-scout-300 font-semibold mb-1">Nama Gudep *</label>
                        <input type="text" required x-model="gudepForm.name_gudep" class="w-full px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-white focus:border-amberScout-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-scout-300 font-semibold mb-1">No. Gudep Putra</label>
                        <input type="text" x-model="gudepForm.no_gudep_pa" class="w-full px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-white">
                    </div>
                    <div>
                        <label class="block text-scout-300 font-semibold mb-1">No. Gudep Putri</label>
                        <input type="text" x-model="gudepForm.no_gudep_pi" class="w-full px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-white">
                    </div>
                    <div>
                        <label class="block text-scout-300 font-semibold mb-1">Pangkalan *</label>
                        <input type="text" required x-model="gudepForm.st_pangkalan" class="w-full px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-white">
                    </div>
                    <div>
                        <label class="block text-scout-300 font-semibold mb-1">Jenjang *</label>
                        <select x-model.number="gudepForm.id_gudepjenjang" class="w-full px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-white">
                            <option value="1">SD / Sederajat</option>
                            <option value="2">SMP / Sederajat</option>
                            <option value="3">SMA / Sederajat</option>
                            <option value="4">Perguruan Tinggi</option>
                            <option value="5">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-scout-300 font-semibold mb-1">Status *</label>
                        <select x-model="gudepForm.st_aktif" class="w-full px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-white">
                            <option value="AKTIF">AKTIF</option>
                            <option value="TIDAK AKTIF">TIDAK AKTIF</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-scout-300 font-semibold mb-1">Desa / Kelurahan</label>
                        <input type="text" x-model="gudepForm.str_desa" class="w-full px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-white">
                    </div>
                    <div>
                        <label class="block text-scout-300 font-semibold mb-1">Kecamatan</label>
                        <input type="text" x-model="gudepForm.str_kec" class="w-full px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-white">
                    </div>
                    <div>
                        <label class="block text-scout-300 font-semibold mb-1">Jumlah Pembina</label>
                        <input type="number" min="0" x-model.number="gudepForm.jum_pembina" class="w-full px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-white">
                    </div>
                    <div>
                        <label class="block text-scout-300 font-semibold mb-1">Jumlah Pelatih</label>
                        <input type="number" min="0" x-model.number="gudepForm.jum_pelatih" class="w-full px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-white">
                    </div>
                    <div>
                        <label class="block text-scout-300 font-semibold mb-1">Latitude (opsional)</label>
                        <input type="text" placeholder="-6.4732" x-model="gudepForm.gps_lat" class="w-full px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-white">
                    </div>
                    <div>
                        <label class="block text-scout-300 font-semibold mb-1">Longitude (opsional)</label>
                        <input type="text" placeholder="106.8536" x-model="gudepForm.gps_long" class="w-full px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-white">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-scout-300 font-semibold mb-1">Alamat Lengkap</label>
                        <input type="text" x-model="gudepForm.gudep_addr" class="w-full px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-white">
                    </div>
                </div>
                <div class="pt-3 border-t border-white/10 flex justify-end gap-2">
                    <button type="button" @click="gudepModalOpen = false" class="px-4 py-2 rounded-xl bg-white/10 text-scout-200 font-bold">Batal</button>
                    <button type="submit" :disabled="saving" class="px-4 py-2 rounded-xl bg-amberScout-400 hover:bg-amberScout-300 text-scout-950 font-extrabold disabled:opacity-50" x-text="saving ? 'Menyimpan...' : 'Simpan'"></button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal CRUD Anggota (Disamakan dengan Panel Kwarcab: IDENTITAS + KEANGGOTAAN) -->
    <div x-show="anggotaModalOpen" x-cloak class="no-print fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.outside="anggotaModalOpen = false" class="bg-[#241A12] border border-white/15 text-scout-100 rounded-2xl max-w-3xl w-full p-5 space-y-4 shadow-2xl max-h-[92vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-white/10 pb-3">
                <h3 class="text-base font-extrabold text-white" x-text="(anggotaForm.id ? 'Update Data ' : 'Tambah Data ') + (anggotaForm.jenis_anggota === 'DEWASA' ? 'Anggota Dewasa' : 'Anggota Muda')"></h3>
                <button type="button" @click="anggotaModalOpen = false" class="text-scout-400 hover:text-white text-lg font-bold px-2">&times;</button>
            </div>

            <form @submit.prevent="saveAnggota()" class="space-y-4">
                <!-- SECTION 1: IDENTITAS -->
                <div class="space-y-3">
                    <div class="rounded-lg bg-[#17110C] border border-white/10 px-3 py-1.5 text-center text-[11px] font-extrabold uppercase tracking-wider text-amberScout-400">
                        IDENTITAS
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div>
                            <label class="font-bold text-scout-300 block mb-1">Kecamatan</label>
                            <input type="text" value="{{ strtoupper($kwarranName) }}" readonly class="w-full px-3 py-2 bg-[#17110C]/60 border border-white/10 rounded-xl text-scout-200 cursor-not-allowed">
                        </div>
                        <div>
                            <label class="font-bold text-scout-300 block mb-1">Kwartir *</label>
                            <input type="text" value="{{ $displayInstansi }}" readonly class="w-full px-3 py-2 bg-[#17110C]/60 border border-white/10 rounded-xl text-scout-200 cursor-not-allowed">
                        </div>
                        <div>
                            <label class="font-bold text-scout-300 block mb-1">Nomor Anggota</label>
                            <input type="text" x-model="anggotaForm.no_nia" placeholder="Nomor Anggota" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white font-mono">
                        </div>
                        <div>
                            <label class="font-bold text-scout-300 block mb-1">Nama Lengkap *</label>
                            <input type="text" required x-model="anggotaForm.name_anggota" placeholder="Nama Lengkap" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        </div>
                        <div>
                            <label class="font-bold text-scout-300 block mb-1">Tempat Lahir</label>
                            <input type="text" x-model="anggotaForm.tempat_lahir" placeholder="Tempat Lahir" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        </div>
                        <div>
                            <label class="font-bold text-scout-300 block mb-1">Tanggal Lahir</label>
                            <input type="date" x-model="anggotaForm.tgl_lahir" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        </div>
                        <div>
                            <label class="font-bold text-scout-300 block mb-1">Jenis Kelamin</label>
                            <select x-model="anggotaForm.jenis_kel" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                                <option value="LAKI-LAKI">LAKI-LAKI</option>
                                <option value="PEREMPUAN">PEREMPUAN</option>
                            </select>
                        </div>
                        <div>
                            <label class="font-bold text-scout-300 block mb-1">Status Aktif</label>
                            <select x-model="anggotaForm.status_aktif" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                                <option value="AKTIF">AKTIF</option>
                                <option value="TIDAK AKTIF">TIDAK AKTIF</option>
                            </select>
                        </div>
                        <div>
                            <label class="font-bold text-scout-300 block mb-1">Alamat</label>
                            <input type="text" x-model="anggotaForm.addr_anggota" placeholder="Alamat" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        </div>
                        <div>
                            <label class="font-bold text-scout-300 block mb-1">Desa / Kelurahan</label>
                            <select x-model.number="anggotaForm.id_kel" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                                <option value="0">--- PILIH ---</option>
                                @foreach(($kelOptions ?? []) as $kel)
                                    <option value="{{ $kel->id_kel }}">{{ $kel->name_kel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="font-bold text-scout-300 block mb-1">Email</label>
                            <input type="email" x-model="anggotaForm.email_anggota" placeholder="Email" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        </div>
                        <div>
                            <label class="font-bold text-scout-300 block mb-1">Telpon</label>
                            <input type="text" x-model="anggotaForm.telp_anggota" placeholder="Telpon" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: KEANGGOTAAN -->
                <div class="space-y-3 pt-1">
                    <div class="rounded-lg bg-[#17110C] border border-white/10 px-3 py-1.5 text-center text-[11px] font-extrabold uppercase tracking-wider text-amberScout-400">
                        KEANGGOTAAN
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div>
                            <label class="font-bold text-scout-300 block mb-1">Jenis Anggota</label>
                            <input type="text" :value="anggotaForm.jenis_anggota" readonly class="w-full px-3 py-2 bg-[#17110C]/60 border border-white/10 rounded-xl text-amberScout-400 font-extrabold cursor-not-allowed">
                        </div>
                        <div>
                            <label class="font-bold text-scout-300 block mb-1">Jenjang *</label>
                            <select x-model.number="anggotaForm.id_pandulevel" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                                <template x-if="anggotaForm.jenis_anggota === 'MUDA'">
                                    <optgroup label="Anggota Muda">
                                        @foreach(($levelOptions ?? [])->filter(fn ($l) => strtoupper((string) ($l->jenis_anggota ?? '')) === 'MUDA') as $lv)
                                            <option value="{{ $lv->id_pandulevel }}">{{ $lv->name_pandulevel }}</option>
                                        @endforeach
                                    </optgroup>
                                </template>
                                <template x-if="anggotaForm.jenis_anggota === 'DEWASA'">
                                    <optgroup label="Anggota Dewasa">
                                        @foreach(($levelOptions ?? [])->filter(fn ($l) => strtoupper((string) ($l->jenis_anggota ?? '')) === 'DEWASA') as $lv)
                                            <option value="{{ $lv->id_pandulevel }}">{{ $lv->name_pandulevel }}</option>
                                        @endforeach
                                    </optgroup>
                                </template>
                            </select>
                        </div>

                        <template x-if="anggotaForm.jenis_anggota === 'DEWASA'">
                            <div class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="font-bold text-scout-300 block mb-1">Unit Tugas</label>
                                    <input type="text" x-model="anggotaForm.unit_tugas" placeholder="Unit Tugas" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                                </div>
                                <div>
                                    <label class="font-bold text-scout-300 block mb-1">Masa Bakti</label>
                                    <input type="text" x-model="anggotaForm.masa_bakti" placeholder="Masa Bakti" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                                </div>
                                <div>
                                    <label class="font-bold text-scout-300 block mb-1">Pendidikan Kepramukaan</label>
                                    <input type="text" x-model="anggotaForm.sertifikasi" placeholder="Pendidikan Kepramukaan" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                                </div>
                                <div>
                                    <label class="font-bold text-scout-300 block mb-1">Keterangan</label>
                                    <input type="text" x-model="anggotaForm.comt_anggota" placeholder="Keterangan" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                                </div>
                            </div>
                        </template>

                        <template x-if="anggotaForm.jenis_anggota === 'MUDA'">
                            <div class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="font-bold text-scout-300 block mb-1">Gudep</label>
                                    <select x-model.number="anggotaForm.id_gudep" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                                        <option value="0">--- PILIH GUDEP ---</option>
                                        <template x-for="gd in gudeps" :key="gd.id">
                                            <option :value="gd.id" x-text="gd.gudep"></option>
                                        </template>
                                    </select>
                                </div>
                                <div>
                                    <label class="font-bold text-scout-300 block mb-1">Tahun Masuk</label>
                                    <input type="number" x-model.number="anggotaForm.tahun_masuk" placeholder="Tahun Masuk" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white font-mono">
                                </div>
                                <div>
                                    <label class="font-bold text-scout-300 block mb-1">Tingkat SKU</label>
                                    <select x-model.number="anggotaForm.id_pandusku" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                                        <option value="0">--- PILIH TINGKAT SKU ---</option>
                                        @foreach(($skuOptions ?? []) as $sku)
                                            <option value="{{ $sku->id_pandusku }}">{{ $sku->name_pandusku }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="font-bold text-scout-300 block mb-1">Jumlah SKK</label>
                                    <input type="number" min="0" x-model.number="anggotaForm.jum_skk" placeholder="0" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white font-mono">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="font-bold text-scout-300 block mb-1">Keterangan</label>
                                    <input type="text" x-model="anggotaForm.comt_anggota" placeholder="Keterangan" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-white/10">
                    <button type="button" @click="anggotaModalOpen = false" class="px-4 py-2 rounded-xl border border-white/15 text-xs font-bold text-scout-300">Kembali</button>
                    <button type="submit" :disabled="saving" class="px-5 py-2 rounded-xl bg-amberScout-400 hover:bg-amberScout-200 text-scout-950 text-xs font-extrabold disabled:opacity-50" x-text="saving ? 'Menyimpan...' : 'Simpan'"></button>
                </div>
            </form>
        </div>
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

            saving: false,
            toastMessage: '',
            toastType: 'success',
            gudepModalOpen: false,
            gudepForm: {},
            anggotaModalOpen: false,
            anggotaForm: {},

            notify(msg, type = 'success') {
                this.toastMessage = msg;
                this.toastType = type;
                setTimeout(() => { this.toastMessage = ''; }, 3500);
            },

            openGudepModal(item = null) {
                this.gudepForm = item ? {
                    id: item.id,
                    name_gudep: item.gudep,
                    no_gudep_pa: item.no_pa,
                    no_gudep_pi: item.no_pi,
                    st_pangkalan: item.pangkalan,
                    id_gudepjenjang: item.id_gudepjenjang || 1,
                    st_aktif: item.status || 'AKTIF',
                    str_desa: item.desa === '-' ? '' : item.desa,
                    str_kec: item.kecamatan === '-' ? '{{ strtoupper($kwarranName) }}' : item.kecamatan,
                    gudep_addr: item.gudep_addr === '-' ? '' : (item.gudep_addr || ''),
                    gps_lat: item.gps_lat || '',
                    gps_long: item.gps_long || '',
                    jum_pembina: item.pembina || 0,
                    jum_pelatih: item.pelatih || 0,
                } : {
                    id: null,
                    name_gudep: '',
                    no_gudep_pa: '0',
                    no_gudep_pi: '0',
                    st_pangkalan: '',
                    id_gudepjenjang: 1,
                    st_aktif: 'AKTIF',
                    str_desa: '',
                    str_kec: '{{ strtoupper($kwarranName) }}',
                    gudep_addr: '',
                    gps_lat: '',
                    gps_long: '',
                    jum_pembina: 0,
                    jum_pelatih: 0,
                };
                this.gudepModalOpen = true;
            },

            async saveGudep() {
                this.saving = true;
                const isEdit = Boolean(this.gudepForm.id);
                const url = isEdit
                    ? `{{ url('/portal/api/kwarran/gudeps') }}/${this.gudepForm.id}`
                    : `{{ url('/portal/api/kwarran/gudeps') }}`;
                try {
                    const res = await fetch(url, {
                        method: isEdit ? 'PUT' : 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        body: JSON.stringify(this.gudepForm),
                    });
                    const json = await res.json();
                    if (!res.ok) throw new Error(json.message || 'Gagal menyimpan data Gudep.');
                    if (json.data) {
                        if (isEdit) {
                            const idx = this.gudeps.findIndex((g) => g.id === json.data.id);
                            if (idx !== -1) this.gudeps.splice(idx, 1, json.data);
                        } else {
                            this.gudeps.unshift(json.data);
                        }
                        this.updateGudepMarkers();
                    }
                    this.gudepModalOpen = false;
                    this.notify(json.message || 'Data Gudep tersimpan.');
                } catch (err) {
                    this.notify(err.message || 'Terjadi kesalahan.', 'error');
                } finally {
                    this.saving = false;
                }
            },

            async deleteGudep(item) {
                if (!confirm(`Hapus Gugus Depan "${item.gudep}"?`)) return;
                try {
                    const res = await fetch(`{{ url('/portal/api/kwarran/gudeps') }}/${item.id}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                    });
                    const json = await res.json();
                    if (!res.ok) throw new Error(json.message || 'Gagal menghapus Gudep.');
                    this.gudeps = this.gudeps.filter((g) => g.id !== item.id);
                    this.updateGudepMarkers();
                    this.notify(json.message || 'Data Gudep dihapus.');
                } catch (err) {
                    this.notify(err.message || 'Terjadi kesalahan.', 'error');
                }
            },

            openAnggotaModal(defaultJenis = 'MUDA', item = null) {
                this.anggotaForm = item ? {
                    id: item.id,
                    id_kec: item.id_kec || {{ (int) ($instansi->id_kec ?? 0) }},
                    id_kel: item.id_kel || 0,
                    name_anggota: item.nama,
                    no_nia: item.nia === '-' ? '' : item.nia,
                    jenis_kel: item.jk === 'PEREMPUAN' ? 'PEREMPUAN' : 'LAKI-LAKI',
                    jenis_anggota: item.jenis_anggota || defaultJenis,
                    id_pandulevel: item.id_pandulevel || (defaultJenis === 'MUDA' ? 2 : 6),
                    id_gudep: item.id_gudep || 0,
                    id_pandusku: item.id_pandusku || 0,
                    jum_skk: item.jum_skk || 0,
                    tahun_masuk: item.tahun_masuk || {{ (int) date('Y') }},
                    unit_tugas: item.unit_tugas || '',
                    sertifikasi: item.sertifikasi === '-' ? '' : (item.sertifikasi || ''),
                    masa_bakti: item.masa_bakti === '-' ? '' : (item.masa_bakti || ''),
                    comt_anggota: item.comt_anggota === '-' ? '' : (item.comt_anggota || ''),
                    status_aktif: item.status === 'TIDAK AKTIF' ? 'TIDAK AKTIF' : 'AKTIF',
                    tempat_lahir: item.tempat_lahir || '',
                    tgl_lahir: item.tgl_lahir || '{{ date('Y-m-d') }}',
                    telp_anggota: item.telp_anggota === '-' ? '' : (item.telp_anggota || ''),
                    email_anggota: item.email_anggota === '-' ? '' : (item.email_anggota || ''),
                    addr_anggota: item.addr_anggota === '-' ? '' : (item.addr_anggota || ''),
                } : {
                    id: null,
                    id_kec: {{ (int) ($instansi->id_kec ?? 0) }},
                    id_kel: 0,
                    name_anggota: '',
                    no_nia: '',
                    jenis_kel: 'LAKI-LAKI',
                    jenis_anggota: defaultJenis,
                    id_pandulevel: defaultJenis === 'MUDA' ? 2 : 6,
                    id_gudep: 0,
                    id_pandusku: 0,
                    jum_skk: 0,
                    tahun_masuk: {{ (int) date('Y') }},
                    unit_tugas: '',
                    sertifikasi: '',
                    masa_bakti: '',
                    comt_anggota: '',
                    status_aktif: 'AKTIF',
                    tempat_lahir: '',
                    tgl_lahir: '{{ date('Y-m-d') }}',
                    telp_anggota: '',
                    email_anggota: '',
                    addr_anggota: '',
                };
                this.anggotaModalOpen = true;
            },

            async saveAnggota() {
                this.saving = true;
                const isEdit = Boolean(this.anggotaForm.id);
                const url = isEdit
                    ? `{{ url('/portal/api/kwarran/anggota') }}/${this.anggotaForm.id}`
                    : `{{ url('/portal/api/kwarran/anggota') }}`;
                try {
                    const res = await fetch(url, {
                        method: isEdit ? 'PUT' : 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        body: JSON.stringify(this.anggotaForm),
                    });
                    const json = await res.json();
                    if (!res.ok) throw new Error(json.message || 'Gagal menyimpan data Anggota.');
                    if (json.data) {
                        const row = json.data;
                        this.anggotaMuda = this.anggotaMuda.filter((a) => a.id !== row.id);
                        this.anggotaDewasa = this.anggotaDewasa.filter((a) => a.id !== row.id);
                        if (row.jenis_anggota === 'MUDA') {
                            this.anggotaMuda.unshift(row);
                        } else {
                            this.anggotaDewasa.unshift(row);
                        }
                    }
                    this.anggotaModalOpen = false;
                    this.notify(json.message || 'Data Anggota tersimpan.');
                } catch (err) {
                    this.notify(err.message || 'Terjadi kesalahan.', 'error');
                } finally {
                    this.saving = false;
                }
            },

            async deleteAnggota(row, jenis) {
                if (!confirm(`Hapus anggota "${row.nama}"?`)) return;
                try {
                    const res = await fetch(`{{ url('/portal/api/kwarran/anggota') }}/${row.id}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                    });
                    const json = await res.json();
                    if (!res.ok) throw new Error(json.message || 'Gagal menghapus Anggota.');
                    if (jenis === 'MUDA') {
                        this.anggotaMuda = this.anggotaMuda.filter((a) => a.id !== row.id);
                    } else {
                        this.anggotaDewasa = this.anggotaDewasa.filter((a) => a.id !== row.id);
                    }
                    this.notify(json.message || 'Data Anggota dihapus.');
                } catch (err) {
                    this.notify(err.message || 'Terjadi kesalahan.', 'error');
                }
            },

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
            get totalAmPages() { return Math.max(1, Math.ceil(this.filteredAm.length / this.amPerPage)); },
            get paginatedAm() {
                const start = (this.amPage - 1) * this.amPerPage;
                return this.filteredAm.slice(start, start + this.amPerPage);
            },

            get filteredAd() {
                const q = this.adSearch.trim().toLowerCase();
                if (!q) return this.anggotaDewasa;
                return this.anggotaDewasa.filter((r) => `${r.nama} ${r.nia} ${r.gudep} ${r.kategori}`.toLowerCase().includes(q));
            },
            get totalAdPages() { return Math.max(1, Math.ceil(this.filteredAd.length / this.adPerPage)); },
            get paginatedAd() {
                const start = (this.adPage - 1) * this.adPerPage;
                return this.filteredAd.slice(start, start + this.adPerPage);
            },
        };
    }
</script>
@endsection
