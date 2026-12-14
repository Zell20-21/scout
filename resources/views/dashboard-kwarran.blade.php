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
            'id_gudepjenjang' => (string) ($item->id_gudepjenjang ?? '1'),
            'gudep' => $item->name_gudep ?? '-',
            'no_pa' => ($item->no_gudep_pa && $item->no_gudep_pa !== '0') ? $item->no_gudep_pa : '0',
            'no_pi' => ($item->no_gudep_pi && $item->no_gudep_pi !== '0') ? $item->no_gudep_pi : '0',
            'pangkalan' => $item->st_pangkalan ?? '-',
            'jenjang' => $item->jenjang ?? 'Lainnya',
            'desa' => ($item->str_desa && $item->str_desa !== '-') ? $item->str_desa : '-',
            'kecamatan' => ($item->str_kec && $item->str_kec !== '-') ? $item->str_kec : strtoupper($kwarranName),
            'gudep_addr' => $item->gudep_addr ?? '-',
            'status' => strtoupper((string) ($item->st_aktif ?? 'TIDAK AKTIF')),
            'pembina' => (int) ($item->jum_pembina ?? 0),
            'pelatih' => (int) ($item->jum_pelatih ?? 0),
            'lat' => $coords[0] ?? null,
            'lng' => $coords[1] ?? null,
            'media_fb' => (string) ($item->media_fb ?? '-'),
            'media_ig' => (string) ($item->media_ig ?? '-'),
            'media_yt' => (string) ($item->media_yt ?? '-'),
            'media_x' => (string) ($item->media_x ?? '-'),
            'media_tiktok' => (string) ($item->media_tiktok ?? '-'),
            'foto' => (string) ($item->foto ?? ''),
        ];
    })->values()->all();

    $kwartirInitialRow = [
        'id' => (int) ($instansi->id_instansi ?? 0),
        'name_instansi' => $displayInstansi,
        'cat_instansi' => $instansi->cat_instansi ?? 'KWARRAN',
        'wilayah' => $wilayahLabel,
        'addr_instansi' => $alamatKwartir,
        'kecamatan' => strtoupper($kwarranName),
        'telp_instansi' => $telpKwartir,
        'mail_instansi' => (string) ($instansi->mail_instansi ?? '-'),
        'status_aktif' => $statusKwartir,
        'media_fb' => (string) ($instansi->media_fb ?? '-'),
        'media_ig' => (string) ($instansi->media_ig ?? '-'),
        'media_yt' => (string) ($instansi->media_yt ?? '-'),
        'media_x' => (string) ($instansi->media_x ?? '-'),
        'media_tiktok' => (string) ($instansi->media_tiktok ?? '-'),
        'foto' => (string) ($instansi->foto ?? ''),
    ];

    $pengurusKwartirRows = $pengurusKwartir->map(fn (object $item, int $idx): array => [
        'id' => $item->id_kwartirsdm ?? ($idx + 1),
        'id_pandujab' => (string) ($item->id_pandujab ?? ''),
        'id_anggota' => $item->id_anggota ?? null,
        'kwartir' => $displayInstansi,
        'jabatan' => $item->jabatan ?? 'PENGURUS KWARRAN',
        'nia' => ($item->nia !== null && $item->nia !== '') ? $item->nia : '0',
        'nama' => $item->nama ?? '-',
        'urutan' => (int) ($item->urutan ?? ($idx + 1)),
        'foto' => (string) ($item->foto ?? ''),
    ])->values()->all();

    $pengurusGudepRows = $pengurusGudep->map(fn (object $item, int $idx): array => [
        'id' => $item->id_gudepsdm ?? ($idx + 1),
        'id_gudep' => (int) ($item->id_gudep ?? 0),
        'id_pandujab' => (string) ($item->id_pandujab ?? ''),
        'id_anggota' => $item->id_anggota ?? null,
        'gudep' => $item->gudep ?? '-',
        'jabatan' => $item->jabatan ?? 'PENGURUS GUDEP',
        'nia' => ($item->nia !== null && $item->nia !== '' && $item->nia !== '0') ? $item->nia : '-',
        'nama' => $item->nama ?? '-',
        'urutan' => (int) ($item->urutan ?? ($idx + 1)),
        'keterangan' => (string) ($item->keterangan ?? '-'),
        'foto' => (string) ($item->foto ?? ''),
    ])->values()->all();

    $mapAnggotaRow = static fn (object $item, int $idx, string $defaultJenis): array => [
        'id' => (int) ($item->id_anggota ?? ($idx + 1)),
        'nia' => $item->no_nia ?: '-',
        'nama' => $item->name_anggota ?? '-',
        'jk' => $item->jenis_kel ?: 'LAKI-LAKI',
        'jenis_anggota' => $item->jenis_anggota ?: $defaultJenis,
        'golongan' => $item->golongan_label ?: ($item->jenis_anggota ?: '-'),
        'kategori' => $item->golongan_label ?: ($item->unit_tugas ?: '-'),
        'gudep' => $item->gudep ?: '-',
        'status' => strtoupper((string) ($item->status_aktif ?? 'AKTIF')),
        'tempat_lahir' => (string) ($item->tempat_lahir ?? 'BOGOR'),
        'tgl_lahir' => ! empty($item->tgl_lahir) ? substr((string) $item->tgl_lahir, 0, 10) : '2010-01-01',
        'id_pandulevel' => (string) ($item->id_pandulevel ?? ($defaultJenis === 'MUDA' ? '1' : '6')),
        'id_gudep' => (string) ($item->id_gudep ?? '0'),
        'id_pandusku' => (string) ($item->id_pandusku ?? '0'),
        'jum_skk' => (int) ($item->jum_skk ?? 0),
        'tahun_masuk' => (int) ($item->tahun_masuk ?? date('Y')),
        'unit_tugas' => (string) ($item->unit_tugas ?? ''),
        'sertifikasi' => (string) ($item->sertifikasi ?? '-'),
        'masa_bakti' => (string) ($item->masa_bakti ?? '-'),
        'comt_anggota' => (string) ($item->comt_anggota ?? '-'),
        'addr_anggota' => (string) ($item->addr_anggota ?? '-'),
        'telp_anggota' => (string) ($item->telp_anggota ?? '-'),
        'email_anggota' => (string) ($item->email_anggota ?? '-'),
    ];

    $anggotaMudaRows = $anggotaMuda->map(fn (object $item, int $idx): array => $mapAnggotaRow($item, $idx, 'MUDA'))->values()->all();
    $anggotaDewasaRows = $anggotaDewasa->map(fn (object $item, int $idx): array => $mapAnggotaRow($item, $idx, 'DEWASA'))->values()->all();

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
        kwartirRow: {{ \Illuminate\Support\Js::from($kwartirInitialRow) }},
        kwartirCenter: { lat: {{ $kwartirLat }}, lng: {{ $kwartirLng }}, label: {{ \Illuminate\Support\Js::from($displayInstansi) }}, alamat: {{ \Illuminate\Support\Js::from($alamatKwartir) }} },
        csrfToken: {{ \Illuminate\Support\Js::from(csrf_token()) }},
        routes: {
            anggotaOptions: {{ \Illuminate\Support\Js::from(route('kwarran.api.anggota-options')) }},
            kwartirUpdate: {{ \Illuminate\Support\Js::from(route('kwarran.api.kwartir.update')) }},
            gudeps: {{ \Illuminate\Support\Js::from(route('kwarran.api.gudeps.index')) }},
            anggota: {{ \Illuminate\Support\Js::from(route('kwarran.api.anggota.index')) }},
            pengurusKwartir: {{ \Illuminate\Support\Js::from(route('kwarran.api.pengurus-kwartir.index')) }},
            pengurusGudep: {{ \Illuminate\Support\Js::from(route('kwarran.api.pengurus-gudep.index')) }},
            mediaBase: {{ \Illuminate\Support\Js::from(rtrim(asset(''), '/')) }},
            dynamicMediaBase: {{ \Illuminate\Support\Js::from('/media') }}
        }
    })"
    x-init="initMaps()"
    class="min-h-screen bg-scout-950 text-scout-100 flex flex-col"
>
    <!-- Toast Notification -->
    <div x-show="toast.show" x-cloak x-transition class="fixed bottom-5 right-5 z-[1200] max-w-sm rounded-2xl px-4 py-3 text-xs font-bold shadow-2xl border" :class="toast.type === 'error' ? 'bg-rose-950/95 border-rose-500/40 text-rose-100' : 'bg-[#241A12]/95 border-amberScout-400/40 text-white'">
        <span x-text="toast.message"></span>
    </div>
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
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-3">
                        <div>
                            <h2 class="text-lg font-extrabold text-white">DATA KWARTIR</h2>
                            <p class="text-xs italic text-amberScout-400">KWARTIR RANTING {{ strtoupper($kwarranName) }}</p>
                        </div>
                    </div>

                    <div id="kwartirDeskMap" class="relative z-0 w-full h-80 rounded-2xl border border-white/10 overflow-hidden bg-[#17110C]"></div>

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
                            <tbody class="divide-y divide-white/5">
                                <template x-for="(kRow, kIdx) in kwartirRows" :key="kRow.id || kIdx">
                                    <tr class="hover:bg-white/[0.03]">
                                        <td class="py-3 px-4 font-mono text-scout-400" x-text="kIdx + 1"></td>
                                        <td class="py-3 px-4 font-bold text-amberScout-400" x-text="kRow.name_instansi"></td>
                                        <td class="py-3 px-4 text-scout-200" x-text="kRow.cat_instansi"></td>
                                        <td class="py-3 px-4 text-scout-200" x-text="kRow.wilayah"></td>
                                        <td class="py-3 px-4 text-scout-300 max-w-xs" x-text="kRow.addr_instansi"></td>
                                        <td class="py-3 px-4 text-scout-200" x-text="kRow.kecamatan"></td>
                                        <td class="py-3 px-4 font-mono text-scout-200" x-text="kRow.telp_instansi"></td>
                                        <td class="py-3 px-4">
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold border" :class="kRow.status_aktif === 'AKTIF' ? 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30' : 'bg-rose-500/15 text-rose-300 border-rose-500/30'" x-text="kRow.status_aktif"></span>
                                        </td>
                                    </tr>
                                </template>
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
                            <button type="button" @click="openPengurusKwartirModal()" class="min-h-[38px] px-3.5 py-1.5 rounded-xl bg-amberScout-400 hover:bg-amberScout-200 text-scout-950 text-xs font-extrabold whitespace-nowrap">+ Tambah</button>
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
                                    <th class="py-3 px-4 text-center">FOTO</th>
                                    <th class="py-3 px-4 text-center">PROSES</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                <template x-if="paginatedPk.length === 0">
                                    <tr><td colspan="8" class="py-8 px-4 text-center text-scout-400">Tidak ada data pengurus kwartir.</td></tr>
                                </template>
                                <template x-for="(row, idx) in paginatedPk" :key="row.id">
                                    <tr class="hover:bg-white/[0.03]">
                                        <td class="py-3 px-4 font-mono text-scout-400" x-text="((pkPage - 1) * pkPerPage) + idx + 1"></td>
                                        <td class="py-3 px-4 font-bold text-amberScout-400" x-text="row.kwartir"></td>
                                        <td class="py-3 px-4 text-scout-200" x-text="row.jabatan"></td>
                                        <td class="py-3 px-4 font-mono text-scout-300" x-text="row.nia"></td>
                                        <td class="py-3 px-4 font-bold text-white" x-text="row.nama"></td>
                                        <td class="py-3 px-4 font-mono text-scout-300" x-text="row.urutan"></td>
                                        <td class="py-3 px-4 text-center">
                                            <template x-if="row.foto && row.foto !== '-'">
                                                <img :src="resolveMediaUrl(row.foto)" :alt="row.nama" class="w-9 h-9 rounded-lg object-cover border border-white/15 mx-auto">
                                            </template>
                                            <template x-if="!row.foto || row.foto === '-'">
                                                <span class="inline-flex w-9 h-9 rounded-lg bg-[#241A12] border border-white/10 items-center justify-center text-scout-500 mx-auto">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                                                </span>
                                            </template>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <div class="inline-flex gap-1.5">
                                                <button type="button" @click="openPengurusKwartirModal(row)" class="px-2.5 py-1 rounded-lg bg-sky-500/20 hover:bg-sky-500/30 border border-sky-500/30 text-sky-200 text-[11px] font-bold">Update</button>
                                                <button type="button" @click="deletePengurusKwartir(row)" class="px-2.5 py-1 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 border border-rose-500/30 text-rose-200 text-[11px] font-bold">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex items-center justify-between text-xs text-scout-300">
                        <span>Menampilkan <strong class="text-white" x-text="paginatedPk.length"></strong> dari <strong class="text-white" x-text="filteredPk.length"></strong> entri</span>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="if (pkPage > 1) pkPage--" :disabled="pkPage <= 1" class="px-3 py-1.5 rounded-lg bg-[#241A12] border border-white/10 text-white disabled:opacity-40">Previous</button>
                            <div class="inline-flex items-center gap-1.5 font-mono">
                                <input type="number" min="1" :max="totalPkPages" :value="pkPage" @keydown.enter.prevent="pkPage = Math.min(totalPkPages, Math.max(1, parseInt($event.target.value || '1', 10) || 1)); $event.target.blur()" @change="pkPage = Math.min(totalPkPages, Math.max(1, parseInt($event.target.value || '1', 10) || 1))" aria-label="Nomor halaman pengurus kwartir" class="w-12 px-1.5 py-1 rounded-lg bg-[#17110C] border border-white/15 text-center text-white focus:border-amberScout-400 focus:outline-none">
                                <span x-text="'/ ' + totalPkPages"></span>
                            </div>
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
                            <p class="text-xs italic text-amberScout-400">KWARTIR RANTING {{ strtoupper($kwarranName) }} (<span x-text="gudeps.length.toLocaleString()"></span> GUDEP)</p>
                        </div>
                        <button type="button" @click="openGudepModal()" class="min-h-[38px] px-3.5 py-1.5 rounded-xl bg-amberScout-400 hover:bg-amberScout-200 text-scout-950 text-xs font-extrabold whitespace-nowrap self-start sm:self-auto">+ Tambah</button>
                    </div>

                    <!-- Map Pin Semua Gudep -->
                    <div id="gudepDeskMap" class="relative z-0 w-full h-80 rounded-2xl border border-white/10 overflow-hidden bg-[#17110C]"></div>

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
                                    <th class="py-3 px-3 text-center">PROSES</th>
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
                                        <td class="py-3 px-3 text-center whitespace-nowrap">
                                            <div class="inline-flex gap-1.5">
                                                <button type="button" @click="openGudepModal(item)" class="px-2.5 py-1 rounded-lg bg-sky-500/20 hover:bg-sky-500/30 border border-sky-500/30 text-sky-200 text-[11px] font-bold">Update</button>
                                                <button type="button" @click="deleteGudep(item)" class="px-2.5 py-1 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 border border-rose-500/30 text-rose-200 text-[11px] font-bold">Delete</button>
                                            </div>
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
                            <div class="inline-flex items-center gap-1.5 font-mono">
                                <input type="number" min="1" :max="totalGudepPages" :value="gudepPage" @keydown.enter.prevent="gudepPage = Math.min(totalGudepPages, Math.max(1, parseInt($event.target.value || '1', 10) || 1)); $event.target.blur()" @change="gudepPage = Math.min(totalGudepPages, Math.max(1, parseInt($event.target.value || '1', 10) || 1))" aria-label="Nomor halaman gudep" class="w-12 px-1.5 py-1 rounded-lg bg-[#17110C] border border-white/15 text-center text-white focus:border-amberScout-400 focus:outline-none">
                                <span x-text="'/ ' + totalGudepPages"></span>
                            </div>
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
                            <button type="button" @click="openPengurusGudepModal()" class="min-h-[38px] px-3.5 py-1.5 rounded-xl bg-amberScout-400 hover:bg-amberScout-200 text-scout-950 text-xs font-extrabold whitespace-nowrap">+ Tambah</button>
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
                                    <th class="py-3 px-4 text-center">FOTO</th>
                                    <th class="py-3 px-4 text-center">PROSES</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                <template x-if="paginatedPg.length === 0">
                                    <tr><td colspan="8" class="py-8 px-4 text-center text-scout-400">Tidak ada data pengurus gudep yang cocok.</td></tr>
                                </template>
                                <template x-for="(row, idx) in paginatedPg" :key="row.id">
                                    <tr class="hover:bg-white/[0.03]">
                                        <td class="py-3 px-4 font-mono text-scout-400" x-text="((pgPage - 1) * pgPerPage) + idx + 1"></td>
                                        <td class="py-3 px-4 font-bold text-amberScout-400" x-text="row.gudep"></td>
                                        <td class="py-3 px-4 text-scout-200" x-text="row.jabatan"></td>
                                        <td class="py-3 px-4 font-mono text-scout-300" x-text="row.nia"></td>
                                        <td class="py-3 px-4 font-bold text-white" x-text="row.nama"></td>
                                        <td class="py-3 px-4 font-mono text-scout-300" x-text="row.urutan"></td>
                                        <td class="py-3 px-4 text-center">
                                            <template x-if="row.foto && row.foto !== '-'">
                                                <img :src="resolveMediaUrl(row.foto)" :alt="row.nama" class="w-9 h-9 rounded-lg object-cover border border-white/15 mx-auto">
                                            </template>
                                            <template x-if="!row.foto || row.foto === '-'">
                                                <span class="inline-flex w-9 h-9 rounded-lg bg-[#241A12] border border-white/10 items-center justify-center text-scout-500 mx-auto">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                                                </span>
                                            </template>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <div class="inline-flex gap-1.5">
                                                <button type="button" @click="openPengurusGudepModal(row)" class="px-2.5 py-1 rounded-lg bg-sky-500/20 hover:bg-sky-500/30 border border-sky-500/30 text-sky-200 text-[11px] font-bold">Update</button>
                                                <button type="button" @click="deletePengurusGudep(row)" class="px-2.5 py-1 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 border border-rose-500/30 text-rose-200 text-[11px] font-bold">Delete</button>
                                            </div>
                                        </td>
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
                            <div class="inline-flex items-center gap-1.5 font-mono">
                                <input type="number" min="1" :max="totalPgPages" :value="pgPage" @keydown.enter.prevent="pgPage = Math.min(totalPgPages, Math.max(1, parseInt($event.target.value || '1', 10) || 1)); $event.target.blur()" @change="pgPage = Math.min(totalPgPages, Math.max(1, parseInt($event.target.value || '1', 10) || 1))" aria-label="Nomor halaman pengurus gudep" class="w-12 px-1.5 py-1 rounded-lg bg-[#17110C] border border-white/15 text-center text-white focus:border-amberScout-400 focus:outline-none">
                                <span x-text="'/ ' + totalPgPages"></span>
                            </div>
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
                            <button type="button" @click="openAnggotaModal('MUDA')" class="min-h-[38px] px-3.5 py-1.5 rounded-xl bg-amberScout-400 hover:bg-amberScout-200 text-scout-950 text-xs font-extrabold whitespace-nowrap">+ Tambah</button>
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
                                    <th class="py-3 px-4 text-center">PROSES</th>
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
                                        <td class="py-3 px-4 text-amberScout-400" x-text="row.golongan"></td>
                                        <td class="py-3 px-4 text-scout-300" x-text="row.gudep"></td>
                                        <td class="py-3 px-4 text-emerald-300 font-bold" x-text="row.status"></td>
                                        <td class="py-3 px-4 text-center whitespace-nowrap">
                                            <div class="inline-flex gap-1.5">
                                                <button type="button" @click="openAnggotaModal('MUDA', row)" class="px-2.5 py-1 rounded-lg bg-sky-500/20 hover:bg-sky-500/30 border border-sky-500/30 text-sky-200 text-[11px] font-bold">Update</button>
                                                <button type="button" @click="deleteAnggota(row, 'MUDA')" class="px-2.5 py-1 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 border border-rose-500/30 text-rose-200 text-[11px] font-bold">Delete</button>
                                            </div>
                                        </td>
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
                            <button type="button" @click="openAnggotaModal('DEWASA')" class="min-h-[38px] px-3.5 py-1.5 rounded-xl bg-amberScout-400 hover:bg-amberScout-200 text-scout-950 text-xs font-extrabold whitespace-nowrap">+ Tambah</button>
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
                                    <th class="py-3 px-4 text-center">PROSES</th>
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
                                        <td class="py-3 px-4 text-amberScout-400" x-text="row.kategori"></td>
                                        <td class="py-3 px-4 text-scout-300" x-text="row.gudep"></td>
                                        <td class="py-3 px-4 text-emerald-300 font-bold" x-text="row.status"></td>
                                        <td class="py-3 px-4 text-center whitespace-nowrap">
                                            <div class="inline-flex gap-1.5">
                                                <button type="button" @click="openAnggotaModal('DEWASA', row)" class="px-2.5 py-1 rounded-lg bg-sky-500/20 hover:bg-sky-500/30 border border-sky-500/30 text-sky-200 text-[11px] font-bold">Update</button>
                                                <button type="button" @click="deleteAnggota(row, 'DEWASA')" class="px-2.5 py-1 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 border border-rose-500/30 text-rose-200 text-[11px] font-bold">Delete</button>
                                            </div>
                                        </td>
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

    <!-- ==================== MODAL CRUD KWARTIR ==================== -->
    <div x-show="modals.kwartir" x-cloak class="fixed inset-0 z-[1100] bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-[#241A12] border border-white/15 text-scout-100 rounded-2xl max-w-2xl w-full p-5 space-y-4 shadow-2xl max-h-[92vh] overflow-y-auto" @click.outside="modals.kwartir = false">
            <h3 class="text-base font-extrabold text-white" x-text="forms.kwartir.id ? 'Update Data Kwartir' : 'Tambah Data Kwartir'"></h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div class="sm:col-span-2">
                    <label class="font-bold text-scout-300 block mb-1">Nama Kwartir *</label>
                    <input type="text" x-model="forms.kwartir.name_instansi" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                </div>
                <div class="sm:col-span-2">
                    <label class="font-bold text-scout-300 block mb-1">Alamat</label>
                    <input type="text" x-model="forms.kwartir.addr_instansi" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Telepon</label>
                    <input type="text" x-model="forms.kwartir.telp_instansi" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Email</label>
                    <input type="text" x-model="forms.kwartir.mail_instansi" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                </div>
                <div class="sm:col-span-2">
                    <label class="font-bold text-scout-300 block mb-1">Status</label>
                    <select x-model="forms.kwartir.status_aktif" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        <option value="AKTIF">AKTIF</option>
                        <option value="TIDAK AKTIF">TIDAK AKTIF</option>
                    </select>
                </div>
            </div>

            <!-- SOSIAL MEDIA -->
            <div class="space-y-2 pt-1">
                <div class="rounded-lg bg-[#17110C] border border-white/10 px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-amberScout-400">
                    SOSIAL MEDIA
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Facebook</label>
                        <input type="text" x-model="forms.kwartir.media_fb" placeholder="https://facebook.com/... atau -" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Instagram</label>
                        <input type="text" x-model="forms.kwartir.media_ig" placeholder="@username atau URL" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">YouTube</label>
                        <input type="text" x-model="forms.kwartir.media_yt" placeholder="https://youtube.com/... atau -" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">X / Twitter</label>
                        <input type="text" x-model="forms.kwartir.media_x" placeholder="@username atau URL" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="font-bold text-scout-300 block mb-1">TikTok</label>
                        <input type="text" x-model="forms.kwartir.media_tiktok" placeholder="@username atau URL" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                </div>
            </div>

            <!-- UPLOAD FOTO -->
            <div class="space-y-2 pt-1">
                <div class="rounded-lg bg-[#17110C] border border-white/10 px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-amberScout-400">
                    UPLOAD FOTO
                </div>
                <div class="rounded-xl bg-[#17110C]/80 border border-white/10 p-3.5 space-y-2 text-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                        <label class="font-bold text-scout-300 sm:w-32 shrink-0">Foto Kwartir</label>
                        <input
                            type="file"
                            x-ref="kwartirFotoInput"
                            accept=".bmp,.png,.jpg,.jpeg,.webp,image/bmp,image/png,image/jpeg,image/webp"
                            @change="handleKwartirFotoChange($event)"
                            class="w-full text-xs text-scout-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amberScout-400 file:text-scout-950 hover:file:bg-amberScout-200 cursor-pointer"
                        >
                    </div>
                    <template x-if="forms.kwartir.foto && forms.kwartir.foto !== '-' && !kwartirFoto">
                        <div class="flex items-center gap-2 pt-1">
                            <img :src="resolveMediaUrl(forms.kwartir.foto)" alt="Foto Kwartir" class="w-12 h-12 rounded-lg object-cover border border-white/15">
                            <span class="text-[11px] text-scout-300 truncate" x-text="forms.kwartir.foto"></span>
                        </div>
                    </template>
                    <p class="text-[11px] italic text-scout-400">Format File: bmp, png, jpg, jpeg, webp (maks. 2 MB)</p>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t border-white/10">
                <button type="button" @click="modals.kwartir = false" class="px-4 py-2 rounded-xl border border-white/15 text-xs font-bold text-scout-300">Batal</button>
                <button type="button" @click="saveKwartir()" class="px-4 py-2 rounded-xl bg-amberScout-400 text-scout-950 text-xs font-extrabold">Simpan</button>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL CRUD GUDEP ==================== -->
    <div x-show="modals.gudep" x-cloak class="fixed inset-0 z-[1100] bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-[#241A12] border border-white/15 text-scout-100 rounded-2xl max-w-2xl w-full p-5 space-y-4 shadow-2xl max-h-[92vh] overflow-y-auto" @click.outside="modals.gudep = false">
            <h3 class="text-base font-extrabold text-white" x-text="forms.gudep.id ? 'Update Data Gudep' : 'Tambah Data Gudep'"></h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div class="sm:col-span-2">
                    <label class="font-bold text-scout-300 block mb-1">Nama Gudep *</label>
                    <input type="text" x-model="forms.gudep.name_gudep" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                </div>
                <div class="sm:col-span-2">
                    <label class="font-bold text-scout-300 block mb-1">Nama Pangkalan / Sekolah *</label>
                    <input type="text" x-model="forms.gudep.st_pangkalan" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">No. Gudep Putra</label>
                    <input type="text" x-model="forms.gudep.no_gudep_pa" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white font-mono">
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">No. Gudep Putri</label>
                    <input type="text" x-model="forms.gudep.no_gudep_pi" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white font-mono">
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Jenjang</label>
                    <select x-model="forms.gudep.id_gudepjenjang" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        @foreach(($gudepJenjangOptions ?? []) as $j)
                            <option value="{{ $j->id_gudepjenjang }}">{{ $j->name_gudepjenjang }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Status</label>
                    <select x-model="forms.gudep.st_aktif" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        <option value="AKTIF">AKTIF</option>
                        <option value="TIDAK AKTIF">TIDAK AKTIF</option>
                    </select>
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Kecamatan</label>
                    <input type="text" x-model="forms.gudep.str_kec" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Desa / Kelurahan</label>
                    <input type="text" x-model="forms.gudep.str_desa" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                </div>
                <div class="sm:col-span-2">
                    <label class="font-bold text-scout-300 block mb-1">Alamat</label>
                    <input type="text" x-model="forms.gudep.gudep_addr" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Jumlah Pembina</label>
                    <input type="number" min="0" x-model="forms.gudep.jum_pembina" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white font-mono">
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Jumlah Pelatih</label>
                    <input type="number" min="0" x-model="forms.gudep.jum_pelatih" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white font-mono">
                </div>
            </div>

            <!-- SOSIAL MEDIA -->
            <div class="space-y-2 pt-1">
                <div class="rounded-lg bg-[#17110C] border border-white/10 px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-amberScout-400">
                    SOSIAL MEDIA
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Facebook</label>
                        <input type="text" x-model="forms.gudep.media_fb" placeholder="https://facebook.com/... atau -" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Instagram</label>
                        <input type="text" x-model="forms.gudep.media_ig" placeholder="@username atau URL" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">YouTube</label>
                        <input type="text" x-model="forms.gudep.media_yt" placeholder="https://youtube.com/... atau -" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">X / Twitter</label>
                        <input type="text" x-model="forms.gudep.media_x" placeholder="@username atau URL" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="font-bold text-scout-300 block mb-1">TikTok</label>
                        <input type="text" x-model="forms.gudep.media_tiktok" placeholder="@username atau URL" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                </div>
            </div>

            <!-- UPLOAD FOTO -->
            <div class="space-y-2 pt-1">
                <div class="rounded-lg bg-[#17110C] border border-white/10 px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-amberScout-400">
                    UPLOAD FOTO
                </div>
                <div class="rounded-xl bg-[#17110C]/80 border border-white/10 p-3.5 space-y-2 text-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                        <label class="font-bold text-scout-300 sm:w-32 shrink-0">Foto Gudep</label>
                        <input
                            type="file"
                            x-ref="gudepFotoInput"
                            accept=".bmp,.png,.jpg,.jpeg,.webp,image/bmp,image/png,image/jpeg,image/webp"
                            @change="handleGudepFotoChange($event)"
                            class="w-full text-xs text-scout-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amberScout-400 file:text-scout-950 hover:file:bg-amberScout-200 cursor-pointer"
                        >
                    </div>
                    <template x-if="forms.gudep.foto && forms.gudep.foto !== '-' && !gudepFoto">
                        <div class="flex items-center gap-2 pt-1">
                            <img :src="resolveMediaUrl(forms.gudep.foto)" alt="Foto Gudep" class="w-12 h-12 rounded-lg object-cover border border-white/15">
                            <span class="text-[11px] text-scout-300 truncate" x-text="forms.gudep.foto"></span>
                        </div>
                    </template>
                    <p class="text-[11px] italic text-scout-400">Format File: bmp, png, jpg, jpeg, webp (maks. 2 MB)</p>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t border-white/10">
                <button type="button" @click="modals.gudep = false" class="px-4 py-2 rounded-xl border border-white/15 text-xs font-bold text-scout-300">Batal</button>
                <button type="button" @click="saveGudep()" class="px-4 py-2 rounded-xl bg-amberScout-400 text-scout-950 text-xs font-extrabold">Simpan</button>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL CRUD PENGURUS KWARTIR ==================== -->
    <div x-show="modals.pengurusKwartir" x-cloak class="fixed inset-0 z-[1100] bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-[#241A12] border border-white/15 text-scout-100 rounded-2xl max-w-lg w-full p-5 space-y-4 shadow-2xl max-h-[92vh] overflow-y-auto" @click.outside="modals.pengurusKwartir = false">
            <h3 class="text-base font-extrabold text-white" x-text="forms.pengurusKwartir.id ? 'Update Pengurus Kwartir' : 'Tambah Pengurus Kwartir'"></h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div class="sm:col-span-2">
                    <label class="font-bold text-scout-300 block mb-1">Kwartir</label>
                    <input type="text" value="{{ $displayInstansi }}" readonly class="w-full px-3 py-2 bg-[#17110C]/60 border border-white/10 rounded-xl text-scout-200 cursor-not-allowed">
                </div>
                <div class="sm:col-span-2">
                    <label class="font-bold text-scout-300 block mb-1">Jabatan *</label>
                    <select x-model="forms.pengurusKwartir.id_pandujab" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        @foreach(($jabatanOptions ?? []) as $jab)
                            <option value="{{ $jab->id_pandujab }}">{{ $jab->name_pandujab }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2 relative" @click.outside="pengurusAnggotaDropdownOpen = false">
                    <label class="font-bold text-scout-300 block mb-1">Nama Pengurus *</label>
                    <input
                        type="text"
                        x-model="forms.pengurusKwartir.name_kwartirsdm"
                        @focus="pengurusAnggotaDropdownOpen = true; loadPengurusAnggotaOptions(forms.pengurusKwartir.name_kwartirsdm, 'kwartir', forms.pengurusKwartir.id)"
                        @input.debounce.300ms="forms.pengurusKwartir.id_anggota = ''; pengurusAnggotaDropdownOpen = true; loadPengurusAnggotaOptions(forms.pengurusKwartir.name_kwartirsdm, 'kwartir', forms.pengurusKwartir.id)"
                        placeholder="Ketik nama atau NIA Anggota Dewasa..."
                        autocomplete="off"
                        class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white placeholder-scout-400"
                    >
                    <div
                        x-show="pengurusAnggotaDropdownOpen"
                        x-cloak
                        class="absolute left-0 right-0 mt-1 max-h-52 overflow-y-auto rounded-xl bg-[#17110C] border border-white/15 shadow-2xl z-50 divide-y divide-white/10"
                    >
                        <template x-for="a in pengurusAnggotaOptions" :key="a.id_anggota">
                            <button
                                type="button"
                                @click="selectPengurusAnggota('pengurusKwartir', a)"
                                class="w-full text-left px-3 py-2 hover:bg-amberScout-400/15 transition-colors"
                            >
                                <span class="font-bold text-white block truncate" x-text="a.name_anggota"></span>
                            </button>
                        </template>
                        <template x-if="pengurusAnggotaOptions.length === 0">
                            <div class="px-3 py-2.5 text-[11px] text-scout-400">Anggota tidak ditemukan.</div>
                        </template>
                    </div>
                    <p class="text-[11px] mt-1" :class="forms.pengurusKwartir.id_anggota ? 'text-emerald-400' : 'text-amberScout-400/90'" x-text="forms.pengurusKwartir.id_anggota ? 'Terhubung ke data Anggota terdaftar.' : 'Ketik lalu pilih nama dari dropdown Anggota Dewasa terdaftar.'"></p>
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Nomor Anggota / NIA</label>
                    <input type="text" x-model="forms.pengurusKwartir.no_nia" readonly placeholder="-" class="w-full px-3 py-2 bg-[#17110C]/60 border border-white/10 rounded-xl text-scout-200 font-mono cursor-not-allowed">
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Urutan</label>
                    <input type="number" x-model="forms.pengurusKwartir.order_kwartirsdm" min="0" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                </div>
            </div>

            <!-- UPLOAD FOTO -->
            <div class="space-y-2 pt-1">
                <div class="rounded-lg bg-[#17110C] border border-white/10 px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-amberScout-400">
                    UPLOAD FOTO
                </div>
                <div class="rounded-xl bg-[#17110C]/80 border border-white/10 p-3.5 space-y-2 text-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                        <label class="font-bold text-scout-300 sm:w-32 shrink-0">Foto Pengurus</label>
                        <input
                            type="file"
                            x-ref="pengurusKwartirFotoInput"
                            accept=".bmp,.png,.jpg,.jpeg,.webp,image/bmp,image/png,image/jpeg,image/webp"
                            @change="handlePengurusKwartirFotoChange($event)"
                            class="w-full text-xs text-scout-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amberScout-400 file:text-scout-950 hover:file:bg-amberScout-200 cursor-pointer"
                        >
                    </div>
                    <template x-if="forms.pengurusKwartir.foto && forms.pengurusKwartir.foto !== '-' && !pengurusKwartirFoto">
                        <div class="flex items-center gap-2 pt-1">
                            <img :src="resolveMediaUrl(forms.pengurusKwartir.foto)" alt="Foto Pengurus Kwartir" class="w-12 h-12 rounded-lg object-cover border border-white/15">
                            <span class="text-[11px] text-scout-300 truncate" x-text="forms.pengurusKwartir.foto"></span>
                        </div>
                    </template>
                    <p class="text-[11px] italic text-scout-400">
                        Format File: bmp, png, jpg, jpeg, webp (maks. 2 MB)
                    </p>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t border-white/10">
                <button type="button" @click="modals.pengurusKwartir = false" class="px-4 py-2 rounded-xl border border-white/15 text-xs font-bold text-scout-300">Batal</button>
                <button type="button" @click="savePengurusKwartir()" class="px-4 py-2 rounded-xl bg-amberScout-400 text-scout-950 text-xs font-extrabold">Simpan</button>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL CRUD PENGURUS GUDEP ==================== -->
    <div x-show="modals.pengurusGudep" x-cloak class="fixed inset-0 z-[1100] bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-[#241A12] border border-white/15 text-scout-100 rounded-2xl max-w-2xl w-full p-5 space-y-4 shadow-2xl max-h-[92vh] overflow-y-auto" @click.outside="modals.pengurusGudep = false">
            <div class="flex items-center justify-between border-b border-white/10 pb-3">
                <h3 class="text-base font-extrabold text-white" x-text="forms.pengurusGudep.id ? 'Update Data Pengurus Gudep' : 'Tambah Data Pengurus Gudep'"></h3>
                <button type="button" @click="modals.pengurusGudep = false" class="text-scout-400 hover:text-white text-lg font-bold px-2">&times;</button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Nama Gudep *</label>
                    <select x-model="forms.pengurusGudep.id_gudep" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        @foreach($gudepRows as $gd)
                            <option value="{{ $gd['id'] }}">{{ $gd['gudep'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Jabatan *</label>
                    <select x-model="forms.pengurusGudep.id_pandujab" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        @foreach(($jabatanOptions ?? []) as $jab)
                            <option value="{{ $jab->id_pandujab }}">{{ $jab->name_pandujab }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Nomor Anggota</label>
                    <input type="text" x-model="forms.pengurusGudep.no_nia" readonly placeholder="-" class="w-full px-3 py-2 bg-[#17110C]/60 border border-white/10 rounded-xl text-scout-200 font-mono cursor-not-allowed">
                </div>
                <div class="relative" @click.outside="pengurusAnggotaDropdownOpen = false">
                    <label class="font-bold text-scout-300 block mb-1">Nama Pengurus *</label>
                    <input
                        type="text"
                        x-model="forms.pengurusGudep.name_gudepsdm"
                        @focus="pengurusAnggotaDropdownOpen = true; loadPengurusAnggotaOptions(forms.pengurusGudep.name_gudepsdm, 'gudep', forms.pengurusGudep.id)"
                        @input.debounce.300ms="forms.pengurusGudep.id_anggota = ''; pengurusAnggotaDropdownOpen = true; loadPengurusAnggotaOptions(forms.pengurusGudep.name_gudepsdm, 'gudep', forms.pengurusGudep.id)"
                        placeholder="Ketik nama atau NIA Anggota Muda / Dewasa..."
                        autocomplete="off"
                        class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white placeholder-scout-400"
                    >
                    <div
                        x-show="pengurusAnggotaDropdownOpen"
                        x-cloak
                        class="absolute left-0 right-0 mt-1 max-h-52 overflow-y-auto rounded-xl bg-[#17110C] border border-white/15 shadow-2xl z-50 divide-y divide-white/10"
                    >
                        <template x-for="a in pengurusAnggotaOptions" :key="a.id_anggota">
                            <button
                                type="button"
                                @click="selectPengurusAnggota('pengurusGudep', a)"
                                class="w-full text-left px-3 py-2 hover:bg-amberScout-400/15 transition-colors"
                            >
                                <span class="font-bold text-white block truncate" x-text="a.name_anggota"></span>
                            </button>
                        </template>
                        <template x-if="pengurusAnggotaOptions.length === 0">
                            <div class="px-3 py-2.5 text-[11px] text-scout-400">Anggota tidak ditemukan.</div>
                        </template>
                    </div>
                    <p class="text-[11px] mt-1" :class="forms.pengurusGudep.id_anggota ? 'text-emerald-400' : 'text-amberScout-400/90'" x-text="forms.pengurusGudep.id_anggota ? 'Terhubung ke data Anggota terdaftar.' : 'Ketik lalu pilih nama dari dropdown Anggota terdaftar.'"></p>
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Urutan</label>
                    <input type="number" x-model="forms.pengurusGudep.order_gudepsdm" min="0" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white font-mono">
                </div>
            </div>

            <!-- UPLOAD FOTO -->
            <div class="space-y-2 pt-1">
                <div class="rounded-lg bg-[#17110C] border border-white/10 px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-amberScout-400">
                    UPLOAD FOTO
                </div>
                <div class="rounded-xl bg-[#17110C]/80 border border-white/10 p-3.5 space-y-2 text-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                        <label class="font-bold text-scout-300 sm:w-32 shrink-0">Foto Pengurus</label>
                        <input
                            type="file"
                            x-ref="pengurusGudepFotoInput"
                            accept=".bmp,.png,.jpg,.jpeg,.webp,image/bmp,image/png,image/jpeg,image/webp"
                            @change="handlePengurusGudepFotoChange($event)"
                            class="w-full text-xs text-scout-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amberScout-400 file:text-scout-950 hover:file:bg-amberScout-200 cursor-pointer"
                        >
                    </div>
                    <template x-if="forms.pengurusGudep.foto && forms.pengurusGudep.foto !== '-' && !pengurusGudepFoto">
                        <div class="flex items-center gap-2 pt-1">
                            <img :src="resolveMediaUrl(forms.pengurusGudep.foto)" alt="Foto Pengurus Gudep" class="w-12 h-12 rounded-lg object-cover border border-white/15">
                            <span class="text-[11px] text-scout-300 truncate" x-text="forms.pengurusGudep.foto"></span>
                        </div>
                    </template>
                    <p class="text-[11px] italic text-scout-400">
                        Format File: bmp, png, jpg, jpeg, webp (maks. 2 MB)
                    </p>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t border-white/10">
                <button type="button" @click="modals.pengurusGudep = false" class="px-4 py-2 rounded-xl border border-white/15 text-xs font-bold text-scout-300">Kembali</button>
                <button type="button" @click="savePengurusGudep()" class="px-5 py-2 rounded-xl bg-amberScout-400 hover:bg-amberScout-200 text-scout-950 text-xs font-extrabold">Simpan</button>
            </div>
        </div>
    </div>
    <!-- ==================== MODAL CRUD ANGGOTA (MUDA / DEWASA) ==================== -->
    <div x-show="modals.anggota" x-cloak class="fixed inset-0 z-[1100] bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-[#241A12] border border-white/15 text-scout-100 rounded-2xl max-w-3xl w-full p-5 space-y-4 shadow-2xl max-h-[92vh] overflow-y-auto" @click.outside="modals.anggota = false">
            <div class="flex items-center justify-between border-b border-white/10 pb-3">
                <h3 class="text-base font-extrabold text-white" x-text="(forms.anggota.id ? 'Update Data ' : 'Tambah Data ') + (forms.anggota.jenis_anggota === 'DEWASA' ? 'Anggota Dewasa' : 'Anggota Muda')"></h3>
                <button type="button" @click="modals.anggota = false" class="text-scout-400 hover:text-white text-lg font-bold px-2">&times;</button>
            </div>

            <div class="space-y-3 text-xs">
                <div class="rounded-lg bg-[#17110C] border border-white/10 px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-amberScout-400">IDENTITAS ANGGOTA</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Nomor Anggota / NIA</label>
                        <input type="text" x-model="forms.anggota.no_nia" placeholder="-" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white font-mono">
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Nama Lengkap *</label>
                        <input type="text" x-model="forms.anggota.name_anggota" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Jenis Kelamin *</label>
                        <select x-model="forms.anggota.jenis_kel" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                            <option value="LAKI-LAKI">LAKI-LAKI</option>
                            <option value="PEREMPUAN">PEREMPUAN</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Status *</label>
                        <select x-model="forms.anggota.status_aktif" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                            <option value="AKTIF">AKTIF</option>
                            <option value="TIDAK AKTIF">TIDAK AKTIF</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Tempat Lahir</label>
                        <input type="text" x-model="forms.anggota.tempat_lahir" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Tanggal Lahir</label>
                        <input type="date" x-model="forms.anggota.tgl_lahir" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white font-mono">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="font-bold text-scout-300 block mb-1">Alamat</label>
                        <input type="text" x-model="forms.anggota.addr_anggota" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Telepon</label>
                        <input type="text" x-model="forms.anggota.telp_anggota" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white font-mono">
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Email</label>
                        <input type="text" x-model="forms.anggota.email_anggota" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                </div>

                <div class="rounded-lg bg-[#17110C] border border-white/10 px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-amberScout-400">DATA KEANGGOTAAN</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Golongan / Kategori *</label>
                        <select x-model="forms.anggota.id_pandulevel" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                            @foreach(($levelOptions ?? []) as $lv)
                                <option value="{{ $lv->id_pandulevel }}">{{ $lv->name_pandulevel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Gugus Depan</label>
                        <select x-model="forms.anggota.id_gudep" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                            <option value="0">-- Non Gudep / Kwartir --</option>
                            @foreach($gudepRows as $gd)
                                <option value="{{ $gd['id'] }}">{{ $gd['gudep'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <template x-if="forms.anggota.jenis_anggota === 'MUDA'">
                        <div>
                            <label class="font-bold text-scout-300 block mb-1">Tingkat SKU *</label>
                            <select x-model="forms.anggota.id_pandusku" required class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                                <option value="0">-- Pilih SKU --</option>
                                @foreach(($skuOptions ?? []) as $sku)
                                    <option value="{{ $sku->id_pandusku }}">{{ $sku->name_pandusku }}</option>
                                @endforeach
                            </select>
                        </div>
                    </template>
                    <template x-if="forms.anggota.jenis_anggota === 'MUDA'">
                        <div>
                            <label class="font-bold text-scout-300 block mb-1">Jumlah SKK</label>
                            <input type="number" min="0" x-model="forms.anggota.jum_skk" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white font-mono">
                        </div>
                    </template>
                    <template x-if="forms.anggota.jenis_anggota === 'DEWASA'">
                        <div>
                            <label class="font-bold text-scout-300 block mb-1">Unit Tugas</label>
                            <input type="text" x-model="forms.anggota.unit_tugas" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        </div>
                    </template>
                    <template x-if="forms.anggota.jenis_anggota === 'DEWASA'">
                        <div>
                            <label class="font-bold text-scout-300 block mb-1">Sertifikasi</label>
                            <input type="text" x-model="forms.anggota.sertifikasi" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        </div>
                    </template>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Tahun Masuk</label>
                        <input type="number" min="1950" x-model="forms.anggota.tahun_masuk" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white font-mono">
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Keterangan</label>
                        <input type="text" x-model="forms.anggota.comt_anggota" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t border-white/10">
                <button type="button" @click="modals.anggota = false" class="px-4 py-2 rounded-xl border border-white/15 text-xs font-bold text-scout-300">Batal</button>
                <button type="button" @click="saveAnggota()" class="px-5 py-2 rounded-xl bg-amberScout-400 hover:bg-amberScout-200 text-scout-950 text-xs font-extrabold">Simpan</button>
            </div>
        </div>
    </div>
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
            kwartirRows: payload.kwartirRow ? [payload.kwartirRow] : [],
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

            toast: { show: false, message: '', type: 'success' },
            modals: { kwartir: false, gudep: false, pengurusKwartir: false, pengurusGudep: false, anggota: false },
            forms: { kwartir: {}, gudep: {}, pengurusKwartir: {}, pengurusGudep: {}, anggota: {} },
            kwartirFoto: null,
            gudepFoto: null,
            pengurusKwartirFoto: null,
            pengurusGudepFoto: null,
            pengurusAnggotaOptions: [],
            pengurusAnggotaDropdownOpen: false,

            showToast(message, type = 'success') {
                this.toast = { show: true, message, type };
                setTimeout(() => { this.toast.show = false; }, 3200);
            },

            openKwartirModal(row = null) {
                this.forms.kwartir = row ? { ...row } : {
                    id: null,
                    name_instansi: '',
                    cat_instansi: 'KWARRAN',
                    wilayah: this.kwartirRows[0]?.wilayah || 'Wilayah I',
                    addr_instansi: '',
                    kecamatan: {{ \Illuminate\Support\Js::from(strtoupper($kwarranName)) }},
                    telp_instansi: '',
                    mail_instansi: '',
                    status_aktif: 'AKTIF',
                    media_fb: '-',
                    media_ig: '-',
                    media_yt: '-',
                    media_x: '-',
                    media_tiktok: '-',
                    foto: '',
                };
                this.kwartirFoto = null;
                this.$nextTick(() => {
                    if (this.$refs.kwartirFotoInput) {
                        this.$refs.kwartirFotoInput.value = '';
                    }
                });
                this.modals.kwartir = true;
            },

            handleKwartirFotoChange(event) {
                this.kwartirFoto = event.target.files?.[0] || null;
            },

            async saveKwartir() {
                const isEdit = Boolean(this.forms.kwartir.id);
                const url = isEdit ? `${payload.routes.kwartirUpdate}/${this.forms.kwartir.id}` : payload.routes.kwartirUpdate;
                await this.submitMultipartForm(url, isEdit ? 'PUT' : 'POST', this.forms.kwartir, this.kwartirFoto, async (json) => {
                    this.modals.kwartir = false;
                    if (json.data) {
                        const updated = {
                            id: json.data.id_instansi,
                            name_instansi: json.data.name_instansi || this.forms.kwartir.name_instansi,
                            cat_instansi: json.data.cat_instansi || 'KWARRAN',
                            wilayah: this.forms.kwartir.wilayah || (this.kwartirRows[0]?.wilayah || '-'),
                            addr_instansi: json.data.addr_instansi || '-',
                            kecamatan: this.forms.kwartir.kecamatan || {{ \Illuminate\Support\Js::from(strtoupper($kwarranName)) }},
                            telp_instansi: json.data.telp_instansi || '-',
                            mail_instansi: json.data.mail_instansi || '-',
                            status_aktif: json.data.status_aktif || 'AKTIF',
                            media_fb: json.data.media_fb || '-',
                            media_ig: json.data.media_ig || '-',
                            media_yt: json.data.media_yt || '-',
                            media_x: json.data.media_x || '-',
                            media_tiktok: json.data.media_tiktok || '-',
                            foto: json.data.foto || '',
                        };
                        if (isEdit) {
                            this.kwartirRows = this.kwartirRows.map(r => r.id === updated.id ? updated : r);
                        } else {
                            this.kwartirRows = [...this.kwartirRows, updated];
                        }
                    }
                });
            },

            async deleteKwartir(row) {
                if (!confirm(`Hapus data kwartir "${row.name_instansi}"?`)) return;
                try {
                    const res = await fetch(`${payload.routes.kwartirUpdate}/${row.id}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': payload.csrfToken,
                        },
                    });
                    const json = await res.json();
                    if (!res.ok) {
                        this.showToast(json.message || 'Gagal menghapus data kwartir.', 'error');
                        return;
                    }
                    this.showToast(json.message || 'Data Kwartir berhasil dihapus.');
                    this.kwartirRows = this.kwartirRows.filter(r => r.id !== row.id);
                } catch (e) {
                    this.showToast('Terjadi kesalahan jaringan saat menghapus.', 'error');
                }
            },

            async refreshGudeps() {
                const res = await fetch(payload.routes.gudeps);
                const json = await res.json();
                if (json.status === 'success') {
                    this.gudeps = json.data || [];
                    this.updateGudepMarkers();
                }
            },

            openGudepModal(row = null) {
                this.forms.gudep = row ? {
                    id: row.id,
                    name_gudep: row.gudep || '',
                    st_pangkalan: row.pangkalan || '',
                    no_gudep_pa: row.no_pa || '0',
                    no_gudep_pi: row.no_pi || '0',
                    id_gudepjenjang: String(row.id_gudepjenjang || '1'),
                    st_aktif: row.status || 'AKTIF',
                    str_kec: row.kecamatan || '',
                    str_desa: row.desa === '-' ? '' : (row.desa || ''),
                    gudep_addr: row.gudep_addr === '-' ? '' : (row.gudep_addr || ''),
                    jum_pembina: row.pembina ?? 0,
                    jum_pelatih: row.pelatih ?? 0,
                    media_fb: row.media_fb || '-',
                    media_ig: row.media_ig || '-',
                    media_yt: row.media_yt || '-',
                    media_x: row.media_x || '-',
                    media_tiktok: row.media_tiktok || '-',
                    foto: row.foto || '',
                } : {
                    id: null,
                    name_gudep: '',
                    st_pangkalan: '',
                    no_gudep_pa: '0',
                    no_gudep_pi: '0',
                    id_gudepjenjang: '1',
                    st_aktif: 'AKTIF',
                    str_kec: {{ \Illuminate\Support\Js::from(strtoupper($kwarranName)) }},
                    str_desa: '',
                    gudep_addr: '',
                    jum_pembina: 0,
                    jum_pelatih: 0,
                    media_fb: '-',
                    media_ig: '-',
                    media_yt: '-',
                    media_x: '-',
                    media_tiktok: '-',
                    foto: '',
                };
                this.gudepFoto = null;
                this.$nextTick(() => {
                    if (this.$refs.gudepFotoInput) {
                        this.$refs.gudepFotoInput.value = '';
                    }
                });
                this.modals.gudep = true;
            },

            handleGudepFotoChange(event) {
                this.gudepFoto = event.target.files?.[0] || null;
            },

            async saveGudep() {
                const isEdit = Boolean(this.forms.gudep.id);
                const url = isEdit ? `${payload.routes.gudeps}/${this.forms.gudep.id}` : payload.routes.gudeps;
                await this.submitMultipartForm(url, isEdit ? 'PUT' : 'POST', this.forms.gudep, this.gudepFoto, async () => {
                    this.modals.gudep = false;
                    await this.refreshGudeps();
                });
            },

            async refreshAnggota(jenis) {
                const res = await fetch(`${payload.routes.anggota}?jenis=${jenis}`);
                const json = await res.json();
                if (json.status === 'success') {
                    if (jenis === 'MUDA') {
                        this.anggotaMuda = json.data || [];
                    } else {
                        this.anggotaDewasa = json.data || [];
                    }
                }
            },

            openAnggotaModal(jenis, row = null) {
                this.forms.anggota = row ? {
                    id: row.id,
                    no_nia: row.nia || '-',
                    name_anggota: row.nama || '',
                    tempat_lahir: row.tempat_lahir || 'BOGOR',
                    tgl_lahir: row.tgl_lahir || '2010-01-01',
                    jenis_kel: row.jk || 'LAKI-LAKI',
                    jenis_anggota: row.jenis_anggota || jenis,
                    status_aktif: row.status || 'AKTIF',
                    id_pandulevel: String(row.id_pandulevel || (jenis === 'MUDA' ? '1' : '6')),
                    id_gudep: String(row.id_gudep || '0'),
                    id_pandusku: String(row.id_pandusku || '0'),
                    jum_skk: row.jum_skk ?? 0,
                    tahun_masuk: row.tahun_masuk ?? {{ (int) date('Y') }},
                    unit_tugas: row.unit_tugas || '',
                    sertifikasi: row.sertifikasi || '-',
                    masa_bakti: row.masa_bakti || '-',
                    comt_anggota: row.comt_anggota || '-',
                    addr_anggota: row.addr_anggota || '-',
                    telp_anggota: row.telp_anggota || '-',
                    email_anggota: row.email_anggota || '-',
                } : {
                    id: null,
                    no_nia: '-',
                    name_anggota: '',
                    tempat_lahir: 'BOGOR',
                    tgl_lahir: jenis === 'MUDA' ? '2012-01-01' : '1990-01-01',
                    jenis_kel: 'LAKI-LAKI',
                    jenis_anggota: jenis,
                    status_aktif: 'AKTIF',
                    id_pandulevel: jenis === 'MUDA' ? '1' : '6',
                    id_gudep: '0',
                    id_pandusku: '0',
                    jum_skk: 0,
                    tahun_masuk: {{ (int) date('Y') }},
                    unit_tugas: '',
                    sertifikasi: '-',
                    masa_bakti: '-',
                    comt_anggota: '-',
                    addr_anggota: '-',
                    telp_anggota: '-',
                    email_anggota: '-',
                };
                this.modals.anggota = true;
            },

            async saveAnggota() {
                const jenis = this.forms.anggota.jenis_anggota || 'MUDA';
                if (jenis === 'MUDA' && (!this.forms.anggota.id_pandusku || Number(this.forms.anggota.id_pandusku) < 1)) {
                    this.showToast('Tingkat SKU wajib dipilih.', 'error');
                    return;
                }
                const isEdit = Boolean(this.forms.anggota.id);
                const url = isEdit ? `${payload.routes.anggota}/${this.forms.anggota.id}` : payload.routes.anggota;
                try {
                    const res = await fetch(url, {
                        method: isEdit ? 'PUT' : 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': payload.csrfToken,
                        },
                        body: JSON.stringify(this.forms.anggota),
                    });
                    const json = await res.json();
                    if (!res.ok) {
                        const firstErr = json.errors ? Object.values(json.errors)[0][0] : (json.message || 'Gagal menyimpan data anggota.');
                        this.showToast(firstErr, 'error');
                        return;
                    }
                    this.showToast(json.message || 'Data Anggota berhasil disimpan.');
                    this.modals.anggota = false;
                    await this.refreshAnggota(jenis);
                } catch (e) {
                    this.showToast('Terjadi kesalahan jaringan saat menyimpan anggota.', 'error');
                }
            },

            async deleteAnggota(row, jenis) {
                if (!confirm(`Hapus data anggota "${row.nama}"?`)) return;
                try {
                    const res = await fetch(`${payload.routes.anggota}/${row.id}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': payload.csrfToken,
                        },
                    });
                    const json = await res.json();
                    if (!res.ok) {
                        this.showToast(json.message || 'Gagal menghapus anggota.', 'error');
                        return;
                    }
                    this.showToast(json.message || 'Data Anggota berhasil dihapus.');
                    await this.refreshAnggota(jenis);
                } catch (e) {
                    this.showToast('Terjadi kesalahan jaringan saat menghapus.', 'error');
                }
            },

            async deleteGudep(row) {
                if (!confirm(`Hapus gudep "${row.gudep}"?`)) return;
                try {
                    const res = await fetch(`${payload.routes.gudeps}/${row.id}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': payload.csrfToken,
                        },
                    });
                    const json = await res.json();
                    if (!res.ok) {
                        this.showToast(json.message || 'Gagal menghapus gudep.', 'error');
                        return;
                    }
                    this.showToast(json.message || 'Data Gudep berhasil dihapus.');
                    await this.refreshGudeps();
                } catch (e) {
                    this.showToast('Terjadi kesalahan jaringan saat menghapus.', 'error');
                }
            },

            resolveMediaUrl(path) {
                const clean = String(path || '').replace(/^\/+/, '');
                if (!clean || clean === '-') return '';
                if (/^https?:\/\//i.test(clean)) return clean;
                return `${payload.routes.dynamicMediaBase}/${clean}`;
            },

            async loadPengurusAnggotaOptions(search = '', target = 'kwartir', exceptId = null) {
                try {
                    const params = new URLSearchParams({
                        jenis: target === 'kwartir' ? 'DEWASA' : 'ALL',
                        exclude_pengurus: target,
                        except_pengurus_id: exceptId ? String(exceptId) : '',
                        search: String(search || '').trim(),
                    });
                    const res = await fetch(`${payload.routes.anggotaOptions}?${params}`);
                    const json = await res.json();
                    this.pengurusAnggotaOptions = json.data || [];
                } catch (e) {
                    this.pengurusAnggotaOptions = [];
                }
            },

            selectPengurusAnggota(formKey, anggota) {
                if (!anggota) return;
                if (formKey === 'pengurusKwartir') {
                    this.forms.pengurusKwartir.id_anggota = String(anggota.id_anggota);
                    this.forms.pengurusKwartir.name_kwartirsdm = anggota.name_anggota || '';
                    this.forms.pengurusKwartir.no_nia = anggota.no_nia || '0';
                } else if (formKey === 'pengurusGudep') {
                    this.forms.pengurusGudep.id_anggota = String(anggota.id_anggota);
                    this.forms.pengurusGudep.name_gudepsdm = anggota.name_anggota || '';
                    this.forms.pengurusGudep.no_nia = anggota.no_nia || '-';
                }
                this.pengurusAnggotaDropdownOpen = false;
            },

            async refreshPengurusKwartir() {
                const res = await fetch(payload.routes.pengurusKwartir);
                const json = await res.json();
                if (json.status === 'success') {
                    this.pengurusKwartir = json.data || [];
                }
            },

            openPengurusKwartirModal(row = null) {
                this.forms.pengurusKwartir = row ? {
                    id: row.id,
                    id_anggota: row.id_anggota ? String(row.id_anggota) : '',
                    id_pandujab: String(row.id_pandujab || '18'),
                    no_nia: row.nia || '0',
                    name_kwartirsdm: row.nama || '',
                    order_kwartirsdm: row.urutan ?? 1,
                    foto: row.foto ?? '',
                } : {
                    id: null,
                    id_anggota: '',
                    id_pandujab: '18',
                    no_nia: '0',
                    name_kwartirsdm: '',
                    order_kwartirsdm: 1,
                    foto: '',
                };
                this.pengurusKwartirFoto = null;
                this.pengurusAnggotaDropdownOpen = false;
                this.loadPengurusAnggotaOptions(row?.nama || '', 'kwartir', row?.id || null);
                this.$nextTick(() => {
                    if (this.$refs.pengurusKwartirFotoInput) {
                        this.$refs.pengurusKwartirFotoInput.value = '';
                    }
                });
                this.modals.pengurusKwartir = true;
            },

            handlePengurusKwartirFotoChange(event) {
                this.pengurusKwartirFoto = event.target.files?.[0] || null;
            },

            async savePengurusKwartir() {
                const isEdit = Boolean(this.forms.pengurusKwartir.id);
                const url = isEdit ? `${payload.routes.pengurusKwartir}/${this.forms.pengurusKwartir.id}` : payload.routes.pengurusKwartir;
                await this.submitMultipartForm(url, isEdit ? 'PUT' : 'POST', this.forms.pengurusKwartir, this.pengurusKwartirFoto, async () => {
                    this.modals.pengurusKwartir = false;
                    await this.refreshPengurusKwartir();
                });
            },

            async deletePengurusKwartir(row) {
                if (!confirm(`Hapus pengurus "${row.nama}"?`)) return;
                try {
                    const res = await fetch(`${payload.routes.pengurusKwartir}/${row.id}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': payload.csrfToken,
                        },
                    });
                    const json = await res.json();
                    if (!res.ok) {
                        this.showToast(json.message || 'Gagal menghapus pengurus.', 'error');
                        return;
                    }
                    this.showToast(json.message || 'Pengurus Kwartir berhasil dihapus.');
                    await this.refreshPengurusKwartir();
                } catch (e) {
                    this.showToast('Terjadi kesalahan jaringan saat menghapus.', 'error');
                }
            },

            async refreshPengurusGudep() {
                const res = await fetch(payload.routes.pengurusGudep);
                const json = await res.json();
                if (json.status === 'success') {
                    this.pengurusGudep = json.data || [];
                }
            },

            openPengurusGudepModal(row = null) {
                const firstGudepId = (this.gudeps && this.gudeps.length > 0) ? String(this.gudeps[0].id) : '1';
                this.forms.pengurusGudep = row ? {
                    id: row.id,
                    id_gudep: String(row.id_gudep || firstGudepId),
                    id_anggota: row.id_anggota ? String(row.id_anggota) : '',
                    id_pandujab: String(row.id_pandujab || '1'),
                    no_nia: row.nia || '-',
                    name_gudepsdm: row.nama || '',
                    order_gudepsdm: row.urutan ?? 1,
                    comt_gudepsdm: row.keterangan || '-',
                    foto: row.foto ?? '',
                } : {
                    id: null,
                    id_gudep: firstGudepId,
                    id_anggota: '',
                    id_pandujab: '1',
                    no_nia: '-',
                    name_gudepsdm: '',
                    order_gudepsdm: 1,
                    comt_gudepsdm: '-',
                    foto: '',
                };
                this.pengurusGudepFoto = null;
                this.pengurusAnggotaDropdownOpen = false;
                this.loadPengurusAnggotaOptions(row?.nama || '', 'gudep', row?.id || null);
                this.$nextTick(() => {
                    if (this.$refs.pengurusGudepFotoInput) {
                        this.$refs.pengurusGudepFotoInput.value = '';
                    }
                });
                this.modals.pengurusGudep = true;
            },

            handlePengurusGudepFotoChange(event) {
                this.pengurusGudepFoto = event.target.files?.[0] || null;
            },

            async savePengurusGudep() {
                const isEdit = Boolean(this.forms.pengurusGudep.id);
                const url = isEdit ? `${payload.routes.pengurusGudep}/${this.forms.pengurusGudep.id}` : payload.routes.pengurusGudep;
                await this.submitMultipartForm(url, isEdit ? 'PUT' : 'POST', this.forms.pengurusGudep, this.pengurusGudepFoto, async () => {
                    this.modals.pengurusGudep = false;
                    await this.refreshPengurusGudep();
                });
            },

            async deletePengurusGudep(row) {
                if (!confirm(`Hapus pengurus "${row.nama}"?`)) return;
                try {
                    const res = await fetch(`${payload.routes.pengurusGudep}/${row.id}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': payload.csrfToken,
                        },
                    });
                    const json = await res.json();
                    if (!res.ok) {
                        this.showToast(json.message || 'Gagal menghapus pengurus.', 'error');
                        return;
                    }
                    this.showToast(json.message || 'Pengurus Gudep berhasil dihapus.');
                    await this.refreshPengurusGudep();
                } catch (e) {
                    this.showToast('Terjadi kesalahan jaringan saat menghapus.', 'error');
                }
            },

            async submitMultipartForm(url, method, formPayload, fotoFile, onSuccess) {
                try {
                    const formData = new FormData();
                    if (method === 'PUT') {
                        formData.append('_method', 'PUT');
                    }
                    Object.entries(formPayload || {}).forEach(([key, value]) => {
                        if (key === 'foto' || key === 'id') {
                            return;
                        }
                        if (value !== null && value !== undefined) {
                            formData.append(key, value);
                        }
                    });
                    if (fotoFile) {
                        formData.append('foto', fotoFile);
                    }

                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': payload.csrfToken,
                        },
                        body: formData,
                    });
                    const json = await res.json();
                    if (!res.ok) {
                        const firstErr = json.errors ? Object.values(json.errors)[0][0] : (json.message || 'Gagal menyimpan data.');
                        this.showToast(firstErr, 'error');
                        return;
                    }
                    this.showToast(json.message || 'Data berhasil disimpan.');
                    if (onSuccess) {
                        await onSuccess(json);
                    }
                } catch (e) {
                    this.showToast('Terjadi kesalahan jaringan saat menyimpan data.', 'error');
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
