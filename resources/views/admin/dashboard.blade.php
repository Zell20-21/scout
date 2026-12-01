@extends('layouts.app')

@section('title', 'Admin Kwarcab - Smart Scout Kwarcab Kabupaten Bogor')

@push('styles')
<style>
    .admin-pie-slice { transition: transform 0.2s ease, opacity 0.2s ease; transform-origin: center; }
    .admin-pie-slice:hover { opacity: 0.88; transform: scale(1.025); }
    .gudep-cluster-badge {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-width: 46px;
        height: 46px;
        padding: 0 8px;
        border-radius: 9999px;
        background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
        color: #17110C;
        border: 2.5px solid #FFFFFF;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.5);
        font-weight: 800;
        font-size: 12px;
        line-height: 1;
        cursor: pointer;
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }
    .gudep-cluster-badge:hover {
        transform: scale(1.12);
        background: linear-gradient(135deg, #10B981 0%, #059669 100%);
        color: #FFFFFF;
    }
    .gudep-cluster-badge span.sub {
        font-size: 8px;
        font-weight: 700;
        opacity: 0.92;
        margin-top: 2px;
        max-width: 70px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    @page {
        size: A4 landscape;
        margin: 12mm;
    }
    @media print {
        .no-print,
        header,
        footer,
        nav,
        select,
        input,
        button {
            display: none !important;
        }
        html,
        body {
            background: #FFFFFF !important;
            color: #0F172A !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .print-surface,
        .print-surface * {
            box-shadow: none !important;
        }
        .print-surface {
            background: #FFFFFF !important;
            color: #0F172A !important;
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
            max-width: 100% !important;
        }
        .print-surface h1,
        .print-surface h2,
        .print-surface h3,
        .print-surface p,
        .print-surface span,
        .print-surface div,
        .print-surface strong {
            color: #0F172A !important;
        }
        .print-table-wrap {
            border: none !important;
            background: #FFFFFF !important;
            overflow: visible !important;
            border-radius: 0 !important;
        }
        table.print-data-table {
            width: 100% !important;
            border-collapse: collapse !important;
            font-size: 9.5px !important;
            line-height: 1.35 !important;
            background: #FFFFFF !important;
        }
        table.print-data-table thead {
            display: table-header-group !important;
        }
        table.print-data-table th {
            background-color: #E2E8F0 !important;
            color: #0F172A !important;
            font-weight: 800 !important;
            border: 1px solid #94A3B8 !important;
            padding: 6px 7px !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        table.print-data-table td {
            border: 1px solid #CBD5E1 !important;
            padding: 5px 7px !important;
            color: #1E293B !important;
            background: transparent !important;
            vertical-align: middle !important;
        }
        table.print-data-table tbody tr:nth-child(even) {
            background-color: #F8FAFC !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        table.print-data-table tr {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }
        table.print-data-table th.print-hide-col,
        table.print-data-table td.print-hide-col,
        table.print-data-table th:last-child,
        table.print-data-table td:last-child {
            display: none !important;
        }
        table.print-data-table span {
            background: transparent !important;
            border: none !important;
            padding: 0 !important;
        }
    }
</style>
@endpush

@section('content')
<div
    x-data="adminPortalApp({
        initialSummary: {{ \Illuminate\Support\Js::from($summary) }},
        kwarranOptions: {{ \Illuminate\Support\Js::from($kwarranOptions) }},
        jenjangOptions: {{ \Illuminate\Support\Js::from($jenjangOptions) }},
        jabatanOptions: {{ \Illuminate\Support\Js::from($jabatanOptions) }},
        levelOptions: {{ \Illuminate\Support\Js::from($levelOptions) }},
        gudepOptions: {{ \Illuminate\Support\Js::from($gudepOptions ?? []) }},
        kecamatanOptions: {{ \Illuminate\Support\Js::from($kecamatanOptions ?? []) }},
        skuOptions: {{ \Illuminate\Support\Js::from($skuOptions ?? []) }},
        csrfToken: {{ \Illuminate\Support\Js::from(csrf_token()) }},
        routes: {
            overview: {{ \Illuminate\Support\Js::from(route('admin.api.overview')) }},
            kels: {{ \Illuminate\Support\Js::from(route('admin.api.kels.index')) }},
            kwartirs: {{ \Illuminate\Support\Js::from(route('admin.api.kwartirs.index')) }},
            pengurusKwartir: {{ \Illuminate\Support\Js::from(route('admin.api.pengurus-kwartir.index')) }},
            gudeps: {{ \Illuminate\Support\Js::from(route('admin.api.gudeps.index')) }},
            pengurusGudep: {{ \Illuminate\Support\Js::from(route('admin.api.pengurus-gudep.index')) }},
            anggota: {{ \Illuminate\Support\Js::from(route('admin.api.anggota.index')) }},
            anggotaTemplate: {{ \Illuminate\Support\Js::from(route('admin.api.anggota.template')) }},
            anggotaImport: {{ \Illuminate\Support\Js::from(route('admin.api.anggota.import')) }},
            geojson: {{ \Illuminate\Support\Js::from(asset('data/bogor-kecamatan.geojson')) }}
        }
    })"
    x-init="init()"
    class="min-h-screen bg-scout-950 text-scout-100 flex flex-col"
>
    <!-- Single-Row Top Header + Inline Segmented Navigation -->
    <header class="no-print relative z-30 bg-[#17110C] border-b border-white/10 shadow-lg shadow-black/20">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group">
                <img src="{{ asset('images/logo-smart-scout.png') }}" alt="Logo Smart Scout" width="44" height="70" class="h-10 w-auto object-contain shrink-0 transition-transform group-hover:scale-105">
                <div class="leading-tight hidden sm:block">
                    <div class="text-sm font-extrabold tracking-tight text-white whitespace-nowrap">
                        Panel <span class="text-amberScout-400">Kwarcab</span>
                    </div>
                    <p class="text-[10px] font-medium text-scout-300 whitespace-nowrap">Kabupaten Bogor</p>
                </div>
            </a>

            <!-- Inline 7 Navigation Tabs (Desktop) -->
            <nav class="hidden lg:flex flex-1 min-w-0 justify-center" aria-label="Menu Admin Kwarcab">
                <div class="inline-flex items-center gap-1.5">
                    <template x-for="tab in tabs" :key="tab.id">
                        <button
                            type="button"
                            @click="switchTab(tab.id)"
                            :class="activeTab === tab.id
                                ? 'bg-amberScout-400 text-scout-950 font-extrabold shadow-sm'
                                : 'text-scout-300 hover:bg-white/10 hover:text-white font-semibold'"
                            class="px-2.5 xl:px-3 py-1.5 rounded-xl text-[10.5px] xl:text-[11px] tracking-wide transition-all whitespace-nowrap"
                            x-text="tab.label"
                        ></button>
                    </template>
                </div>
            </nav>

            <!-- Compact Avatar Account & Action Menu -->
            <div class="relative shrink-0" x-data="{ accountMenuOpen: false }" @keydown.escape.window="accountMenuOpen = false">
                <button
                    type="button"
                    @click="accountMenuOpen = !accountMenuOpen"
                    :aria-expanded="accountMenuOpen"
                    aria-label="Menu Akun & Navigasi"
                    title="{{ $user->name }}"
                    class="w-9 h-9 rounded-full bg-amberScout-400/15 hover:bg-amberScout-400/25 border border-amberScout-400/40 text-amberScout-300 hover:text-amberScout-200 transition-colors inline-flex items-center justify-center"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </button>

                <div
                    x-show="accountMenuOpen"
                    x-transition
                    x-cloak
                    @click.outside="accountMenuOpen = false"
                    class="absolute right-0 mt-2 w-56 rounded-2xl bg-[#241A12] border border-white/15 shadow-2xl p-2 space-y-1 z-50"
                >
                    <div class="px-3 py-2 rounded-xl bg-[#17110C]/80 border border-white/10">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0" aria-hidden="true"></span>
                            <span class="text-xs font-extrabold text-white truncate">{{ $user->name }}</span>
                        </div>
                        <div class="text-[10px] font-mono text-amberScout-400 truncate mt-0.5 pl-4">{{ $user->username ?? $user->email }}</div>
                    </div>

                    <a href="{{ route('home') }}" class="w-full px-3 py-2 rounded-xl hover:bg-white/10 text-xs font-semibold text-scout-200 hover:text-white transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4 text-scout-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span>Beranda</span>
                    </a>

                    <form action="{{ route('portal.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full px-3 py-2 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 text-rose-200 text-xs font-bold transition-colors flex items-center gap-2 text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            <span>Log Out</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Mobile / Tablet Navigation Strip -->
        <nav class="lg:hidden border-t border-white/10 bg-[#120D09]/80" aria-label="Menu Admin Kwarcab Mobile">
            <div class="px-4 sm:px-6 py-2 flex justify-start md:justify-center overflow-x-auto">
                <div class="inline-flex items-center gap-1.5">
                    <template x-for="tab in tabs" :key="`mobile-${tab.id}`">
                        <button
                            type="button"
                            @click="switchTab(tab.id)"
                            :class="activeTab === tab.id
                                ? 'bg-amberScout-400 text-scout-950 font-extrabold shadow-sm'
                                : 'text-scout-300 hover:bg-white/10 hover:text-white font-semibold'"
                            class="px-3 py-1.5 rounded-xl text-[11px] tracking-wide transition-all whitespace-nowrap"
                            x-text="tab.label"
                        ></button>
                    </template>
                </div>
            </div>
        </nav>
    </header>

    <!-- Toast Notification -->
    <div
        x-show="toast.show"
        x-transition
        x-cloak
        class="no-print fixed bottom-5 right-5 z-50 px-4 py-3 rounded-xl shadow-2xl border text-xs font-bold flex items-center gap-2.5"
        :class="toast.type === 'error' ? 'bg-rose-900 text-rose-100 border-rose-500/40' : 'bg-emerald-900 text-emerald-100 border-emerald-500/40'"
    >
        <span x-text="toast.message"></span>
    </div>

    <!-- Main Desk Workspace (Centered Full Width, Same as Desk Kwarran) -->
    <div class="print-surface flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

        <!-- Official Print Header (Visible Only When Printing) -->
        <div class="hidden print:flex items-center justify-between border-b-2 border-slate-800 pb-3 mb-4">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-smart-scout.png') }}" alt="Smart Scout" class="h-14 w-auto object-contain">
                <div>
                    <div class="text-sm font-extrabold uppercase tracking-wide text-slate-900">KWARTIR CABANG GERAKAN PRAMUKA KABUPATEN BOGOR</div>
                    <div class="text-xs font-semibold text-slate-600">Sistem Informasi Satu Data &amp; Geospasial — Smart Scout</div>
                </div>
            </div>
            <div class="text-right text-[10px] text-slate-600">
                <div>Dicetak oleh: <strong>{{ $user->name }}</strong></div>
                <div>Tanggal: {{ now()->format('d/m/Y H:i') }} WIB</div>
            </div>
        </div>

        <!-- CENTER WORKSPACE PANEL -->
        <main class="space-y-6">

            <!-- ==================== TAB 1: INFORMASI PRAMUKA ==================== -->
            <section x-show="activeTab === 'informasi'" class="space-y-6">
                <div class="rounded-2xl bg-[#1E1610] border border-white/10 p-5 sm:p-6 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-4">
                        <div>
                            <h1 class="text-xl font-extrabold text-white tracking-tight">INFORMASI PRAMUKA</h1>
                            <p class="text-xs italic text-amberScout-400 mt-0.5">KWARTIR CABANG KABUPATEN BOGOR</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <select
                                x-model="overviewWilayahId"
                                @change="loadOverview()"
                                class="px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-xs font-bold text-white focus:outline-none focus:ring-2 focus:ring-amberScout-400"
                            >
                                <option value="0">SEMUA WILAYAH (I - IV)</option>
                                @foreach($panduWilayah as $w)
                                    <option value="{{ $w->id_panduwil }}">{{ strtoupper($w->name_panduwil) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- 3 Kartu Utama -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <!-- Card 1: Kwartir Ranting -->
                        <div @click="switchTab('database_kwartir')" class="cursor-pointer rounded-2xl bg-[#241A12] border border-amber-500/30 hover:border-amber-400/60 transition overflow-hidden">
                            <div class="p-5 bg-gradient-to-br from-amber-500/20 to-amber-600/5 flex items-center justify-between">
                                <div>
                                    <div class="text-3xl font-extrabold text-white tabular-nums" x-text="formatNum(summary.total_kwarran)"></div>
                                    <div class="text-xs font-bold text-amberScout-400 mt-1">Kwartir Ranting</div>
                                </div>
                                <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-amberScout-400 flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                            </div>
                            <div class="p-4 space-y-2.5 text-xs">
                                <div>
                                    <div class="flex justify-between text-scout-300 mb-1">
                                        <span><strong x-text="formatNum(summary.kwarran_aktif)"></strong> Kwarran Aktif</span>
                                        <span class="font-mono text-amberScout-400" x-text="`${summary.kwarran_aktif_pct}%`"></span>
                                    </div>
                                    <div class="h-2 rounded-full bg-[#17110C] overflow-hidden">
                                        <div class="h-full bg-amber-500" :style="`width: ${summary.kwarran_aktif_pct}%`"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-scout-400 mb-1">
                                        <span><strong x-text="formatNum(summary.kwarran_tidak_aktif)"></strong> Kwarran Tidak Aktif</span>
                                        <span class="font-mono" x-text="`${(100 - summary.kwarran_aktif_pct).toFixed(2)}%`"></span>
                                    </div>
                                    <div class="h-2 rounded-full bg-[#17110C] overflow-hidden">
                                        <div class="h-full bg-scout-600" :style="`width: ${100 - summary.kwarran_aktif_pct}%`"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Gugus Depan -->
                        <div @click="switchTab('database_gudep')" class="cursor-pointer rounded-2xl bg-[#241A12] border border-emerald-500/30 hover:border-emerald-400/60 transition overflow-hidden">
                            <div class="p-5 bg-gradient-to-br from-emerald-500/20 to-emerald-600/5 flex items-center justify-between">
                                <div>
                                    <div class="text-3xl font-extrabold text-white tabular-nums" x-text="formatNum(summary.total_gudep)"></div>
                                    <div class="text-xs font-bold text-emerald-300 mt-1">Gugus Depan</div>
                                </div>
                                <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                </div>
                            </div>
                            <div class="p-4 space-y-2.5 text-xs">
                                <div>
                                    <div class="flex justify-between text-scout-300 mb-1">
                                        <span><strong x-text="formatNum(summary.gudep_aktif)"></strong> Gudep Aktif</span>
                                        <span class="font-mono text-emerald-400" x-text="`${summary.gudep_aktif_pct}%`"></span>
                                    </div>
                                    <div class="h-2 rounded-full bg-[#17110C] overflow-hidden">
                                        <div class="h-full bg-emerald-500" :style="`width: ${summary.gudep_aktif_pct}%`"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-scout-400 mb-1">
                                        <span><strong x-text="formatNum(summary.gudep_tidak_aktif)"></strong> Gudep Tidak Aktif</span>
                                        <span class="font-mono" x-text="`${summary.gudep_tidak_aktif_pct}%`"></span>
                                    </div>
                                    <div class="h-2 rounded-full bg-[#17110C] overflow-hidden">
                                        <div class="h-full bg-scout-600" :style="`width: ${summary.gudep_tidak_aktif_pct}%`"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 3: Anggota Pramuka -->
                        <div @click="switchTab('anggota_muda')" class="cursor-pointer rounded-2xl bg-[#241A12] border border-sky-500/30 hover:border-sky-400/60 transition overflow-hidden">
                            <div class="p-5 bg-gradient-to-br from-sky-500/20 to-sky-600/5 flex items-center justify-between">
                                <div>
                                    <div class="text-3xl font-extrabold text-white tabular-nums" x-text="formatNum(summary.total_anggota)"></div>
                                    <div class="text-xs font-bold text-sky-300 mt-1">Anggota Pramuka</div>
                                </div>
                                <div class="w-12 h-12 rounded-2xl bg-sky-500/20 text-sky-300 flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                            </div>
                            <div class="p-4 space-y-2.5 text-xs">
                                <div>
                                    <div class="flex justify-between text-scout-300 mb-1">
                                        <span><strong x-text="formatNum(summary.anggota_aktif)"></strong> Anggota Aktif</span>
                                        <span class="font-mono text-sky-400" x-text="`${summary.anggota_aktif_pct}%`"></span>
                                    </div>
                                    <div class="h-2 rounded-full bg-[#17110C] overflow-hidden">
                                        <div class="h-full bg-sky-500" :style="`width: ${summary.anggota_aktif_pct}%`"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-scout-400 mb-1">
                                        <span><strong x-text="formatNum(summary.anggota_tidak_aktif)"></strong> Anggota Tidak Aktif</span>
                                        <span class="font-mono" x-text="`${(100 - summary.anggota_aktif_pct).toFixed(2)}%`"></span>
                                    </div>
                                    <div class="h-2 rounded-full bg-[#17110C] overflow-hidden">
                                        <div class="h-full bg-scout-600" :style="`width: ${100 - summary.anggota_aktif_pct}%`"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Banner: ANGGOTA MENURUT GENDER DAN USIA -->
                    <div class="rounded-xl bg-[#241A12] border border-cyan-500/30 py-2.5 px-4 text-center text-xs font-extrabold uppercase tracking-wider text-cyan-300">
                        ANGGOTA MENURUT GENDER DAN USIA
                    </div>

                    <!-- 3 Pie Charts -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <template x-for="pie in genderPies()" :key="pie.title">
                            <div class="rounded-2xl bg-[#241A12] border border-white/10 p-5 flex flex-col items-center space-y-3">
                                <h3 class="text-xs font-extrabold uppercase tracking-wider text-white" x-text="pie.title"></h3>
                                <svg viewBox="0 0 160 160" class="w-40 h-40">
                                    <circle cx="80" cy="80" r="66" fill="#E14D3B" class="admin-pie-slice"></circle>
                                    <path :d="pieArcPath(pie.lakiPct)" fill="#268BD2" class="admin-pie-slice"></path>
                                    <circle cx="80" cy="80" r="66" fill="none" stroke="#17110C" stroke-width="2.5"></circle>
                                </svg>
                                <div class="flex items-center gap-4 text-[11px] font-semibold text-scout-300">
                                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-2.5 bg-[#268BD2] inline-block rounded-sm"></span>Laki-Laki</span>
                                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-2.5 bg-[#E14D3B] inline-block rounded-sm"></span>Perempuan</span>
                                </div>
                                <div class="w-full grid grid-cols-2 gap-3 pt-1">
                                    <div>
                                        <div class="h-4 bg-[#17110C] rounded overflow-hidden">
                                            <div class="h-full bg-[#268BD2] text-[10px] font-bold text-white flex items-center justify-center" :style="`width: ${pie.lakiPct}%`" x-text="`${pie.lakiPct}%`"></div>
                                        </div>
                                        <div class="text-[11px] text-scout-300 mt-1"><strong class="text-white" x-text="pie.laki"></strong> Laki-Laki</div>
                                    </div>
                                    <div>
                                        <div class="h-4 bg-[#17110C] rounded overflow-hidden">
                                            <div class="h-full bg-[#E14D3B] text-[10px] font-bold text-white flex items-center justify-center" :style="`width: ${pie.perempuanPct}%`" x-text="`${pie.perempuanPct}%`"></div>
                                        </div>
                                        <div class="text-[11px] text-scout-300 mt-1"><strong class="text-white" x-text="pie.perempuan"></strong> Perempuan</div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Banner: ANGGOTA MENURUT JENJANG DAN KATEGORI -->
                    <div class="rounded-xl bg-[#241A12] border border-emerald-500/30 py-2.5 px-4 text-center text-xs font-extrabold uppercase tracking-wider text-emerald-300">
                        ANGGOTA MENURUT JENJANG DAN KATEGORI
                    </div>

                    <!-- 2 Bar Charts + Breakdown -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                        <!-- Jenjang Muda -->
                        <div class="rounded-2xl bg-[#241A12] border border-white/10 p-5 space-y-4">
                            <div class="h-48 flex items-end justify-around gap-3 px-4 pt-6 pb-2 border-b border-l border-white/15 bg-[#17110C]/70 rounded-lg">
                                <template x-for="item in summary.jenjang_muda" :key="item.label">
                                    <div class="flex-1 flex flex-col items-center h-full justify-end group">
                                        <span class="text-[11px] font-extrabold text-white mb-1 tabular-nums" x-text="item.count"></span>
                                        <div
                                            class="w-full max-w-[58px] rounded-t transition-all duration-300 group-hover:brightness-110"
                                            :style="`height: ${barHeight(item.count, maxJenjangCount())}%; background-color: ${item.color}; min-height: 4px;`"
                                        ></div>
                                    </div>
                                </template>
                            </div>
                            <div class="grid grid-cols-4 gap-2 text-center text-[10px] font-bold text-scout-300">
                                <template x-for="item in summary.jenjang_muda" :key="item.label">
                                    <span x-text="item.label"></span>
                                </template>
                            </div>
                            <div class="space-y-2.5 pt-1">
                                <template x-for="item in summary.jenjang_muda" :key="item.label">
                                    <div class="border border-white/10 rounded-xl px-3.5 py-2.5 bg-[#17110C]/70 space-y-2">
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="flex items-center gap-2 min-w-0">
                                                <span class="w-2.5 h-2.5 rounded-full shrink-0" :style="`background-color: ${item.color};`"></span>
                                                <span class="text-xs font-semibold text-scout-200 truncate" x-text="item.label"></span>
                                            </div>
                                            <div class="flex items-center gap-2 shrink-0 text-xs tabular-nums">
                                                <span class="text-scout-400"><strong class="text-white font-bold" x-text="formatNum(item.count)"></strong> Orang</span>
                                                <span class="px-2 py-0.5 rounded-lg bg-white/[0.06] border border-white/10 text-[11px] font-extrabold text-white" x-text="`${item.pct}%`"></span>
                                            </div>
                                        </div>
                                        <div class="h-2 bg-scout-950 rounded-full overflow-hidden">
                                            <div class="h-full rounded-full transition-all duration-300" :style="`width: ${item.pct > 0 ? Math.max(2, item.pct) : 0}%; background-color: ${item.color};`"></div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Kategori Dewasa -->
                        <div class="rounded-2xl bg-[#241A12] border border-white/10 p-5 space-y-4">
                            <div class="h-48 flex items-end justify-around gap-3 px-4 pt-6 pb-2 border-b border-l border-white/15 bg-[#17110C]/70 rounded-lg">
                                <template x-for="item in summary.kategori_dewasa" :key="item.label">
                                    <div class="flex-1 flex flex-col items-center h-full justify-end group">
                                        <span class="text-[11px] font-extrabold text-white mb-1 tabular-nums" x-text="item.count"></span>
                                        <div
                                            class="w-full max-w-[58px] rounded-t transition-all duration-300 group-hover:brightness-110"
                                            :style="`height: ${barHeight(item.count, maxKategoriCount())}%; background-color: ${item.color}; min-height: 4px;`"
                                        ></div>
                                    </div>
                                </template>
                            </div>
                            <div class="grid grid-cols-4 gap-2 text-center text-[10px] font-bold text-scout-300">
                                <template x-for="item in summary.kategori_dewasa" :key="item.label">
                                    <span x-text="item.label"></span>
                                </template>
                            </div>
                            <div class="space-y-2.5 pt-1">
                                <template x-for="item in summary.kategori_dewasa" :key="item.label">
                                    <div class="border border-white/10 rounded-xl px-3.5 py-2.5 bg-[#17110C]/70 space-y-2">
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="flex items-center gap-2 min-w-0">
                                                <span class="w-2.5 h-2.5 rounded-full shrink-0" :style="`background-color: ${item.color};`"></span>
                                                <span class="text-xs font-semibold text-scout-200 truncate" x-text="item.label"></span>
                                            </div>
                                            <div class="flex items-center gap-2 shrink-0 text-xs tabular-nums">
                                                <span class="text-scout-400"><strong class="text-white font-bold" x-text="formatNum(item.count)"></strong> Orang</span>
                                                <span class="px-2 py-0.5 rounded-lg bg-white/[0.06] border border-white/10 text-[11px] font-extrabold text-white" x-text="`${item.pct}%`"></span>
                                            </div>
                                        </div>
                                        <div class="h-2 bg-scout-950 rounded-full overflow-hidden">
                                            <div class="h-full rounded-full transition-all duration-300" :style="`width: ${item.pct > 0 ? Math.max(2, item.pct) : 0}%; background-color: ${item.color};`"></div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Banner: DATA PER WILAYAH DAN KWARRAN -->
                    <div class="rounded-xl bg-[#241A12] border border-amber-500/30 py-2.5 px-4 text-center text-xs font-extrabold uppercase tracking-wider text-amberScout-400">
                        DATA PER WILAYAH DAN KWARRAN
                    </div>

                    <!-- Wilayah #1 - #4 Accordions (2 Independent Columns -> Zero Empty Gap) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 items-start">
                        <template x-for="colIdx in [0, 1]" :key="colIdx">
                            <div class="flex flex-col gap-3">
                                <template x-for="wil in (summary.wilayah_groups || []).filter((_, i) => i % 2 === colIdx)" :key="wil.id_panduwil">
                                    <div class="rounded-xl border border-white/10 overflow-hidden bg-[#241A12]">
                                        <button
                                            type="button"
                                            @click="toggleWilayah(wil.id_panduwil)"
                                            class="w-full px-4 py-3 bg-[#2B1F16] hover:bg-[#35261B] text-amberScout-400 flex items-center justify-between text-xs font-extrabold uppercase tracking-wide transition"
                                        >
                                            <span x-text="wil.label"></span>
                                            <span class="text-[11px] font-semibold text-scout-200" x-text="`${wil.kwarran_count} Kwarran · ${formatNum(wil.gudep_total)} Gudep`"></span>
                                        </button>
                                        <div x-show="isWilayahOpen(wil.id_panduwil)" class="p-3 space-y-1.5 max-h-64 overflow-y-auto bg-[#17110C]/70">
                                            <template x-for="kw in wil.kwarrans" :key="kw.id_instansi">
                                                <div class="flex items-center justify-between bg-[#241A12] px-3 py-2 rounded-lg border border-white/10 text-xs">
                                                    <span class="font-bold text-white" x-text="kw.name_instansi"></span>
                                                    <button
                                                        type="button"
                                                        @click="jumpToKwarranGudeps(kw.id_instansi, wil.id_panduwil)"
                                                        class="px-2.5 py-1 rounded-lg bg-emerald-500/20 hover:bg-emerald-500/30 border border-emerald-500/30 text-emerald-300 text-[10px] font-bold"
                                                        x-text="`${formatNum(kw.total_gudep)} Gudep →`"
                                                    ></button>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </section>

            <!-- ==================== TAB 2: DATABASE KWARTIR ==================== -->
            <section x-show="activeTab === 'database_kwartir'" x-cloak class="space-y-5">
                <div class="rounded-2xl bg-[#1E1610] border border-white/10 p-5 sm:p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-4">
                        <div>
                            <h2 class="text-lg font-extrabold text-white">DATA KWARTIR</h2>
                            <p class="text-xs italic text-amberScout-400">KWARTIR CABANG KABUPATEN BOGOR</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select x-model="kwartirFilter.wilayah_id" @change="loadKwartirs()" class="px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-xs font-bold text-white">
                                <option value="">-- SEMUA WILAYAH --</option>
                                @foreach($panduWilayah as $w)
                                    <option value="{{ $w->id_panduwil }}">{{ strtoupper($w->name_panduwil) }}</option>
                                @endforeach
                            </select>
                            <input type="text" x-model.debounce.300ms="kwartirFilter.search" @input="loadKwartirs()" placeholder="Cari kwartir, alamat..." class="px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white placeholder-scout-400">
                        </div>
                    </div>

                    <div class="no-print relative z-0 rounded-2xl overflow-hidden border border-white/10">
                        <div id="admin-kwartir-map" class="w-full h-[360px] bg-[#17110C]"></div>
                    </div>

                    <div class="no-print flex flex-wrap items-center justify-between gap-2 pt-1">
                        <div class="text-xs text-scout-300">Menampilkan <strong class="text-white" x-text="kwartirs.length"></strong> data Kwartir</div>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="exportCsv('kwartir')" class="px-3 py-1.5 rounded-xl bg-[#241A12] hover:bg-white/10 border border-white/10 text-xs font-bold text-scout-200">Excel / CSV</button>
                            <button type="button" @click="printCurrentTab()" class="px-3 py-1.5 rounded-xl bg-[#241A12] hover:bg-white/10 border border-white/10 text-xs font-bold text-scout-200">Cetak</button>
                            <button type="button" @click="openKwartirModal()" class="px-3.5 py-1.5 rounded-xl bg-amberScout-400 hover:bg-amberScout-200 text-xs font-extrabold text-scout-950">+ Tambah</button>
                        </div>
                    </div>

                    <div class="print-table-wrap overflow-x-auto border border-white/10 rounded-2xl bg-[#241A12]">
                        <table class="print-data-table min-w-full divide-y divide-white/10 text-xs whitespace-nowrap">
                            <thead class="bg-[#17110C]/90 text-amberScout-400 uppercase font-extrabold">
                                <tr>
                                    <th class="px-3 py-3 text-left">#</th>
                                    <th class="px-3 py-3 text-left">Kwartir</th>
                                    <th class="px-3 py-3 text-left">Kategori</th>
                                    <th class="px-3 py-3 text-left">Wilayah</th>
                                    <th class="px-3 py-3 text-left">Alamat</th>
                                    <th class="px-3 py-3 text-left">Telepon</th>
                                    <th class="px-3 py-3 text-left">Status</th>
                                    <th class="print-hide-col px-3 py-3 text-center">Proses</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10">
                                <template x-for="(row, idx) in kwartirs" :key="row.id_instansi">
                                    <tr class="hover:bg-white/[0.03]">
                                        <td class="px-3 py-2.5 font-mono text-scout-400" x-text="idx + 1"></td>
                                        <td class="px-3 py-2.5 font-bold text-white" x-text="row.name_instansi"></td>
                                        <td class="px-3 py-2.5 text-scout-200" x-text="row.cat_instansi"></td>
                                        <td class="px-3 py-2.5 text-scout-200" x-text="row.wilayah || ('Wilayah ' + row.id_panduwil)"></td>
                                        <td class="px-3 py-2.5 text-scout-300" x-text="row.addr_instansi"></td>
                                        <td class="px-3 py-2.5 font-mono text-scout-300" x-text="row.telp_instansi"></td>
                                        <td class="px-3 py-2.5 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[10px] font-bold whitespace-nowrap" :class="row.status_aktif === 'AKTIF' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-rose-500/15 text-rose-300 border border-rose-500/30'" x-text="row.status_aktif"></span>
                                        </td>
                                        <td class="px-3 py-2.5 text-center">
                                            <div class="inline-flex gap-1.5">
                                                <button type="button" @click="openKwartirModal(row)" class="px-2.5 py-1 rounded-lg bg-sky-500/20 hover:bg-sky-500/30 border border-sky-500/30 text-sky-200 text-[11px] font-bold">Update</button>
                                                <button type="button" @click="deleteRecord('kwartirs', row.id_instansi, row.name_instansi)" class="px-2.5 py-1 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 border border-rose-500/30 text-rose-200 text-[11px] font-bold">Delete</button>
                                            </div>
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
                <div class="rounded-2xl bg-[#1E1610] border border-white/10 p-5 sm:p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-4">
                        <div>
                            <h2 class="text-lg font-extrabold text-white">DATA PENGURUS KWARTIR</h2>
                            <p class="text-xs italic text-amberScout-400">KWARTIR CABANG KABUPATEN BOGOR</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select x-model="pengurusKwartirFilter.instansi_id" @change="loadPengurusKwartir(1)" class="px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-xs font-bold text-white max-w-[220px]">
                                <option value="">-- SEMUA KWARTIR --</option>
                                @foreach($kwarranOptions as $kw)
                                    <option value="{{ $kw->id_instansi }}">{{ $kw->name_instansi }}</option>
                                @endforeach
                            </select>
                            <input type="text" x-model.debounce.300ms="pengurusKwartirFilter.search" @input="loadPengurusKwartir(1)" placeholder="Cari nama, jabatan, NIA..." class="px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white placeholder-scout-400">
                        </div>
                    </div>

                    <div class="no-print flex flex-wrap items-center justify-between gap-2">
                        <div class="text-xs text-scout-300">
                            Showing <strong class="text-white" x-text="pengurusKwartirMeta.from"></strong> to <strong class="text-white" x-text="pengurusKwartirMeta.to"></strong> of <strong class="text-white" x-text="formatNum(pengurusKwartirMeta.total)"></strong> entries
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="exportCsv('pengurus_kwartir')" class="px-3 py-1.5 rounded-xl bg-[#241A12] hover:bg-white/10 border border-white/10 text-xs font-bold text-scout-200">Excel / CSV</button>
                            <button type="button" @click="printCurrentTab()" class="px-3 py-1.5 rounded-xl bg-[#241A12] hover:bg-white/10 border border-white/10 text-xs font-bold text-scout-200">Cetak</button>
                            <button type="button" @click="openPengurusKwartirModal()" class="px-3.5 py-1.5 rounded-xl bg-amberScout-400 hover:bg-amberScout-200 text-xs font-extrabold text-scout-950">+ Tambah</button>
                        </div>
                    </div>

                    <div class="print-table-wrap overflow-x-auto border border-white/10 rounded-2xl bg-[#241A12]">
                        <table class="print-data-table min-w-full divide-y divide-white/10 text-xs whitespace-nowrap">
                            <thead class="bg-[#17110C]/90 text-amberScout-400 uppercase font-extrabold">
                                <tr>
                                    <th class="px-3 py-3 text-left">#</th>
                                    <th class="px-3 py-3 text-left">Kwartir</th>
                                    <th class="px-3 py-3 text-left">Jabatan</th>
                                    <th class="px-3 py-3 text-left">Nomor Anggota</th>
                                    <th class="px-3 py-3 text-left">Nama</th>
                                    <th class="px-3 py-3 text-center">Urutan</th>
                                    <th class="px-3 py-3 text-center">Foto</th>
                                    <th class="print-hide-col px-3 py-3 text-center">Proses</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10">
                                <template x-for="(row, idx) in pengurusKwartir" :key="row.id_kwartirsdm">
                                    <tr class="hover:bg-white/[0.03]">
                                        <td class="px-3 py-2.5 font-mono text-scout-400" x-text="pengurusKwartirMeta.from + idx"></td>
                                        <td class="px-3 py-2.5 font-semibold text-scout-200" x-text="row.kwartir"></td>
                                        <td class="px-3 py-2.5 text-scout-300" x-text="row.jabatan || '-'"></td>
                                        <td class="px-3 py-2.5 font-mono text-scout-300" x-text="row.no_nia || '0'"></td>
                                        <td class="px-3 py-2.5 font-bold text-white" x-text="row.nama"></td>
                                        <td class="px-3 py-2.5 text-center font-mono text-scout-300" x-text="row.urutan"></td>
                                        <td class="px-3 py-2.5">
                                            <div class="mx-auto w-14 h-16 rounded-xl overflow-hidden border border-white/15 bg-[#17110C] flex items-center justify-center shadow-sm">
                                                <template x-if="resolvePengurusPhoto(row)">
                                                    <img :src="resolvePengurusPhoto(row)" :alt="row.nama" class="w-full h-full object-cover object-top">
                                                </template>
                                                <template x-if="!resolvePengurusPhoto(row)">
                                                    <svg class="w-9 h-9 text-scout-500" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                                                    </svg>
                                                </template>
                                            </div>
                                        </td>
                                        <td class="px-3 py-2.5 text-center">
                                            <div class="inline-flex gap-1.5">
                                                <button type="button" @click="openPengurusKwartirModal(row)" class="px-2.5 py-1 rounded-lg bg-sky-500/20 hover:bg-sky-500/30 border border-sky-500/30 text-sky-200 text-[11px] font-bold">Update</button>
                                                <button type="button" @click="deleteRecord('pengurus-kwartir', row.id_kwartirsdm, row.nama)" class="px-2.5 py-1 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 border border-rose-500/30 text-rose-200 text-[11px] font-bold">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <button type="button" :disabled="pengurusKwartirMeta.current_page <= 1" @click="loadPengurusKwartir(pengurusKwartirMeta.current_page - 1)" class="px-3 py-1.5 rounded-xl bg-[#241A12] border border-white/10 text-xs font-bold text-scout-200 disabled:opacity-40">Previous</button>
                        <span class="text-xs font-bold text-scout-300" x-text="`Hal ${pengurusKwartirMeta.current_page} / ${pengurusKwartirMeta.last_page}`"></span>
                        <button type="button" :disabled="pengurusKwartirMeta.current_page >= pengurusKwartirMeta.last_page" @click="loadPengurusKwartir(pengurusKwartirMeta.current_page + 1)" class="px-3 py-1.5 rounded-xl bg-[#241A12] border border-white/10 text-xs font-bold text-scout-200 disabled:opacity-40">Next</button>
                    </div>
                </div>
            </section>

            <!-- ==================== TAB 4: DATABASE GUDEP (1 SMART CLUSTER MAP + DRILL-DOWN) ==================== -->
            <section x-show="activeTab === 'database_gudep'" x-cloak class="space-y-5">
                <div class="rounded-2xl bg-[#1E1610] border border-white/10 p-5 sm:p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-white/10 pb-4">
                        <div>
                            <h2 class="text-lg font-extrabold text-white">DATA GUDEP</h2>
                            <p class="text-xs italic text-amberScout-400">KWARTIR CABANG KABUPATEN BOGOR</p>
                        </div>
                        <div class="text-xs font-semibold">
                            <span x-show="!gudepMapDrillKwarran" class="px-3 py-1 rounded-xl bg-amber-500/15 text-amberScout-300 border border-amber-500/30">
                                Mode Cluster Kecamatan &middot; Klik angka pada peta untuk zoom &amp; lihat sebaran Gudep
                            </span>
                            <span x-show="gudepMapDrillKwarran" class="px-3 py-1 rounded-xl bg-emerald-500/15 text-emerald-300 border border-emerald-500/30" x-text="`Sebaran Gudep: ${gudepMapDrillKwarran}`"></span>
                        </div>
                    </div>

                    <!-- 1 Single Anti-Stacking Map with Cluster Badges + Reset Button + Wilayah Legend -->
                    <div class="no-print relative z-0 rounded-2xl overflow-hidden border border-white/10">
                        <div id="admin-gudep-map" class="w-full h-[420px] bg-[#17110C]"></div>
                        <button
                            type="button"
                            x-show="gudepMapDrillKwarran"
                            @click="resetGudepMapZoom()"
                            class="absolute top-3 right-3 z-[400] px-3.5 py-2 rounded-xl bg-[#17110C]/95 hover:bg-[#241A12] text-amberScout-400 text-xs font-extrabold shadow-xl border border-amber-500/40"
                        >
                            &larr; Kembali ke Semua Kecamatan (40)
                        </button>
                        <div class="absolute bottom-3 left-3 z-[400] flex flex-wrap items-center gap-2 px-3 py-2 rounded-xl bg-[#17110C]/90 backdrop-blur-md border border-white/15 text-[10px] font-bold text-white shadow-lg">
                            <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#3B82F6]"></span>Wilayah I</span>
                            <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#F97316]"></span>Wilayah II</span>
                            <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#10B981]"></span>Wilayah III</span>
                            <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#A855F7]"></span>Wilayah IV</span>
                        </div>
                    </div>

                    <!-- Filter Bar -->
                    <div class="no-print grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5 bg-[#241A12] p-3 rounded-2xl border border-white/10">
                        <select x-model="gudepFilter.wilayah_id" @change="onGudepWilayahChange()" class="px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-xs font-bold text-white">
                            <option value="">-- SEMUA WILAYAH --</option>
                            @foreach($panduWilayah as $w)
                                <option value="{{ $w->id_panduwil }}">{{ strtoupper($w->name_panduwil) }}</option>
                            @endforeach
                        </select>

                        <select x-model="gudepFilter.instansi_id" @change="onGudepKwarranFilterChange()" class="px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-xs font-bold text-white">
                            <option value="">-- KECAMATAN / KWARRAN --</option>
                            @foreach($kwarranOptions->where('cat_instansi', 'KWARRAN') as $kw)
                                <option value="{{ $kw->id_instansi }}">{{ $kw->name_instansi }}</option>
                            @endforeach
                        </select>

                        <select x-model="gudepFilter.desa" @change="loadGudeps(1)" class="px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-xs font-bold text-white">
                            <option value="all">-- DESA/KEL --</option>
                            <template x-for="d in gudepDesaOptions" :key="d">
                                <option :value="d" x-text="d"></option>
                            </template>
                        </select>

                        <select x-model="gudepFilter.status" @change="onGudepStatusChange()" class="px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-xs font-bold text-white">
                            <option value="">-- SEMUA STATUS --</option>
                            <option value="AKTIF">AKTIF</option>
                            <option value="TIDAK AKTIF">TIDAK AKTIF</option>
                        </select>

                        <input type="text" x-model.debounce.300ms="gudepFilter.search" @input="loadGudeps(1)" placeholder="Cari nama gudep, nomor..." class="px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white placeholder-scout-400">
                    </div>

                    <div class="no-print flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2 text-xs text-scout-300">
                            <span>Show</span>
                            <select x-model="gudepFilter.per_page" @change="loadGudeps(1)" class="px-2 py-1 rounded-lg bg-[#17110C] border border-white/15 text-xs font-bold text-white">
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                            <span>| Showing <strong class="text-white" x-text="gudepMeta.from"></strong> to <strong class="text-white" x-text="gudepMeta.to"></strong> of <strong class="text-white" x-text="formatNum(gudepMeta.total)"></strong> entries</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="exportCsv('gudep')" class="px-3 py-1.5 rounded-xl bg-[#241A12] hover:bg-white/10 border border-white/10 text-xs font-bold text-scout-200">Excel / CSV</button>
                            <button type="button" @click="printCurrentTab()" class="px-3 py-1.5 rounded-xl bg-[#241A12] hover:bg-white/10 border border-white/10 text-xs font-bold text-scout-200">Cetak</button>
                            <button type="button" @click="openGudepModal()" class="px-3.5 py-1.5 rounded-xl bg-amberScout-400 hover:bg-amberScout-200 text-xs font-extrabold text-scout-950">+ Tambah</button>
                        </div>
                    </div>

                    <div class="print-table-wrap overflow-x-auto border border-white/10 rounded-2xl bg-[#241A12]">
                        <table class="print-data-table min-w-full divide-y divide-white/10 text-xs whitespace-nowrap">
                            <thead class="bg-[#17110C]/90 text-amberScout-400 uppercase font-extrabold">
                                <tr>
                                    <th class="px-3 py-3 text-left">#</th>
                                    <th class="px-3 py-3 text-left">Gudep</th>
                                    <th class="px-3 py-3 text-left">No. Pa</th>
                                    <th class="px-3 py-3 text-left">No. Pi</th>
                                    <th class="px-3 py-3 text-left">Pangkalan</th>
                                    <th class="px-3 py-3 text-left">Jenjang</th>
                                    <th class="px-3 py-3 text-left">Desa/Kel</th>
                                    <th class="px-3 py-3 text-left">Kecamatan</th>
                                    <th class="px-3 py-3 text-left">Status</th>
                                    <th class="px-3 py-3 text-center">Pembina / Pelatih</th>
                                    <th class="print-hide-col px-3 py-3 text-center">Proses</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10">
                                <template x-for="(row, idx) in gudeps" :key="row.id_gudep">
                                    <tr class="hover:bg-white/[0.03]">
                                        <td class="px-3 py-2.5 font-mono text-scout-400" x-text="gudepMeta.from + idx"></td>
                                        <td class="px-3 py-2.5 font-bold text-white" x-text="row.name_gudep"></td>
                                        <td class="px-3 py-2.5 font-mono text-scout-300" x-text="row.no_gudep_pa || '0'"></td>
                                        <td class="px-3 py-2.5 font-mono text-scout-300" x-text="row.no_gudep_pi || '0'"></td>
                                        <td class="px-3 py-2.5 text-scout-200" x-text="row.st_pangkalan"></td>
                                        <td class="px-3 py-2.5 text-scout-300" x-text="row.jenjang || '-'"></td>
                                        <td class="px-3 py-2.5 text-scout-300" x-text="row.str_desa || '-'"></td>
                                        <td class="px-3 py-2.5 text-scout-200" x-text="row.str_kec || '-'"></td>
                                        <td class="px-3 py-2.5 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[10px] font-bold whitespace-nowrap" :class="row.st_aktif === 'AKTIF' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-rose-500/15 text-rose-300 border border-rose-500/30'" x-text="row.st_aktif"></span>
                                        </td>
                                        <td class="px-3 py-2.5 text-center font-mono text-scout-300" x-text="`${row.jum_pembina} / ${row.jum_pelatih}`"></td>
                                        <td class="px-3 py-2.5 text-center">
                                            <div class="inline-flex gap-1.5">
                                                <button type="button" @click="openGudepModal(row)" class="px-2 py-1 rounded-lg bg-sky-500/20 hover:bg-sky-500/30 border border-sky-500/30 text-sky-200 text-[11px] font-bold">Update</button>
                                                <button type="button" @click="deleteRecord('gudeps', row.id_gudep, row.name_gudep)" class="px-2 py-1 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 border border-rose-500/30 text-rose-200 text-[11px] font-bold">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <button type="button" :disabled="gudepMeta.current_page <= 1" @click="loadGudeps(gudepMeta.current_page - 1)" class="px-3 py-1.5 rounded-xl bg-[#241A12] border border-white/10 text-xs font-bold text-scout-200 disabled:opacity-40">Previous</button>
                        <span class="text-xs font-bold text-scout-300" x-text="`Hal ${gudepMeta.current_page} / ${gudepMeta.last_page}`"></span>
                        <button type="button" :disabled="gudepMeta.current_page >= gudepMeta.last_page" @click="loadGudeps(gudepMeta.current_page + 1)" class="px-3 py-1.5 rounded-xl bg-[#241A12] border border-white/10 text-xs font-bold text-scout-200 disabled:opacity-40">Next</button>
                    </div>
                </div>
            </section>

            <!-- ==================== TAB 5: PENGURUS GUDEP ==================== -->
            <section x-show="activeTab === 'pengurus_gudep'" x-cloak class="space-y-5">
                <div class="rounded-2xl bg-[#1E1610] border border-white/10 p-5 sm:p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-4">
                        <div>
                            <h2 class="text-lg font-extrabold text-white">DATA PENGURUS GUDEP</h2>
                            <p class="text-xs italic text-amberScout-400">KWARTIR CABANG KABUPATEN BOGOR</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select x-model="pengurusGudepFilter.instansi_id" @change="loadPengurusGudep(1)" class="px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-xs font-bold text-white max-w-[220px]">
                                <option value="">-- SEMUA KWARRAN --</option>
                                @foreach($kwarranOptions->where('cat_instansi', 'KWARRAN') as $kw)
                                    <option value="{{ $kw->id_instansi }}">{{ $kw->name_instansi }}</option>
                                @endforeach
                            </select>
                            <input type="text" x-model.debounce.300ms="pengurusGudepFilter.search" @input="loadPengurusGudep(1)" placeholder="Cari nama, gudep, jabatan..." class="px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white placeholder-scout-400">
                        </div>
                    </div>

                    <div class="no-print flex flex-wrap items-center justify-between gap-2">
                        <div class="text-xs text-scout-300">
                            Showing <strong class="text-white" x-text="pengurusGudepMeta.from"></strong> to <strong class="text-white" x-text="pengurusGudepMeta.to"></strong> of <strong class="text-white" x-text="formatNum(pengurusGudepMeta.total)"></strong> entries
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="exportCsv('pengurus_gudep')" class="px-3 py-1.5 rounded-xl bg-[#241A12] hover:bg-white/10 border border-white/10 text-xs font-bold text-scout-200">Excel / CSV</button>
                            <button type="button" @click="printCurrentTab()" class="px-3 py-1.5 rounded-xl bg-[#241A12] hover:bg-white/10 border border-white/10 text-xs font-bold text-scout-200">Cetak</button>
                        </div>
                    </div>

                    <div class="print-table-wrap overflow-x-auto border border-white/10 rounded-2xl bg-[#241A12]">
                        <table class="print-data-table min-w-full divide-y divide-white/10 text-xs whitespace-nowrap">
                            <thead class="bg-[#17110C]/90 text-amberScout-400 uppercase font-extrabold">
                                <tr>
                                    <th class="px-3 py-3 text-left">#</th>
                                    <th class="px-3 py-3 text-left">Gudep</th>
                                    <th class="px-3 py-3 text-left">Kwarran</th>
                                    <th class="px-3 py-3 text-left">Jabatan</th>
                                    <th class="px-3 py-3 text-left">Nomor Anggota</th>
                                    <th class="px-3 py-3 text-left">Nama</th>
                                    <th class="print-hide-col px-3 py-3 text-center">Proses</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10">
                                <template x-for="(row, idx) in pengurusGudep" :key="row.id_gudepsdm">
                                    <tr class="hover:bg-white/[0.03]">
                                        <td class="px-3 py-2.5 font-mono text-scout-400" x-text="pengurusGudepMeta.from + idx"></td>
                                        <td class="px-3 py-2.5 font-bold text-white" x-text="row.gudep || '-'"></td>
                                        <td class="px-3 py-2.5 text-scout-200" x-text="row.kwartir || '-'"></td>
                                        <td class="px-3 py-2.5 text-scout-300" x-text="row.jabatan || '-'"></td>
                                        <td class="px-3 py-2.5 font-mono text-scout-300" x-text="row.no_nia || '-'"></td>
                                        <td class="px-3 py-2.5 font-bold text-white" x-text="row.nama"></td>
                                        <td class="px-3 py-2.5 text-center">
                                            <button type="button" @click="deleteRecord('pengurus-gudep', row.id_gudepsdm, row.nama)" class="px-2.5 py-1 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 border border-rose-500/30 text-rose-200 text-[11px] font-bold">Delete</button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <button type="button" :disabled="pengurusGudepMeta.current_page <= 1" @click="loadPengurusGudep(pengurusGudepMeta.current_page - 1)" class="px-3 py-1.5 rounded-xl bg-[#241A12] border border-white/10 text-xs font-bold text-scout-200 disabled:opacity-40">Previous</button>
                        <span class="text-xs font-bold text-scout-300" x-text="`Hal ${pengurusGudepMeta.current_page} / ${pengurusGudepMeta.last_page}`"></span>
                        <button type="button" :disabled="pengurusGudepMeta.current_page >= pengurusGudepMeta.last_page" @click="loadPengurusGudep(pengurusGudepMeta.current_page + 1)" class="px-3 py-1.5 rounded-xl bg-[#241A12] border border-white/10 text-xs font-bold text-scout-200 disabled:opacity-40">Next</button>
                    </div>
                </div>
            </section>

            <!-- ==================== TAB 6 & 7: ANGGOTA MUDA & ANGGOTA DEWASA ==================== -->
            <section x-show="activeTab === 'anggota_muda' || activeTab === 'anggota_dewasa'" x-cloak class="space-y-5">
                <div class="rounded-2xl bg-[#1E1610] border border-white/10 p-5 sm:p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-4">
                        <div>
                            <h2 class="text-lg font-extrabold text-white" x-text="activeTab === 'anggota_muda' ? 'DATA ANGGOTA MUDA' : 'DATA ANGGOTA DEWASA'"></h2>
                            <p class="text-xs italic text-amberScout-400">KWARTIR CABANG KABUPATEN BOGOR</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <select x-model="anggotaFilter.instansi_id" @change="loadAnggota(1)" class="px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-xs font-bold text-white max-w-[220px]">
                                <option value="">-- SEMUA KWARTIR --</option>
                                @foreach($kwarranOptions as $kw)
                                    <option value="{{ $kw->id_instansi }}">{{ $kw->name_instansi }}</option>
                                @endforeach
                            </select>
                            <input type="text" x-model.debounce.300ms="anggotaFilter.search" @input="loadAnggota(1)" :placeholder="activeTab === 'anggota_dewasa' ? 'Cari nama, NIA, unit tugas...' : 'Cari nama, NIA, gudep...'" class="px-3 py-2 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white placeholder-scout-400">
                        </div>
                    </div>

                    <div class="no-print flex flex-wrap items-center justify-between gap-2">
                        <div class="text-xs text-scout-300">
                            Showing <strong class="text-white" x-text="anggotaMeta.from"></strong> to <strong class="text-white" x-text="anggotaMeta.to"></strong> of <strong class="text-white" x-text="formatNum(anggotaMeta.total)"></strong> entries
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" @click="downloadAnggotaTemplate()" class="px-3 py-1.5 rounded-xl bg-[#241A12] hover:bg-white/10 border border-emerald-500/35 text-xs font-bold text-emerald-300">Inputan Anggota</button>
                            <button type="button" @click="openAnggotaImportModal()" class="px-3 py-1.5 rounded-xl bg-sky-500/15 hover:bg-sky-500/25 border border-sky-500/35 text-xs font-bold text-sky-200">Upload Excel</button>
                            <button type="button" @click="exportCsv('anggota')" class="px-3 py-1.5 rounded-xl bg-[#241A12] hover:bg-white/10 border border-white/10 text-xs font-bold text-scout-200">Excel / CSV</button>
                            <button type="button" @click="printCurrentTab()" class="px-3 py-1.5 rounded-xl bg-[#241A12] hover:bg-white/10 border border-white/10 text-xs font-bold text-scout-200">Cetak</button>
                            <button type="button" @click="openAnggotaModal()" class="px-3.5 py-1.5 rounded-xl bg-amberScout-400 hover:bg-amberScout-200 text-xs font-extrabold text-scout-950">+ Tambah</button>
                        </div>
                    </div>

                    <div class="print-table-wrap overflow-x-auto border border-white/10 rounded-2xl bg-[#241A12]">
                        <table class="print-data-table min-w-full divide-y divide-white/10 text-xs whitespace-nowrap">
                            <thead class="bg-[#17110C]/90 text-amberScout-400 uppercase font-extrabold">
                                <tr>
                                    <th class="px-3 py-3 text-left">#</th>
                                    <th class="px-3 py-3 text-left">Nomor Anggota</th>
                                    <th class="px-3 py-3 text-left">Nama Lengkap</th>
                                    <th class="px-3 py-3 text-left">Jenis Kelamin</th>
                                    <th class="px-3 py-3 text-left">Tempat / Tgl Lahir</th>
                                    <th class="px-3 py-3 text-left">Kwartir</th>
                                    <th class="px-3 py-3 text-left" x-text="activeTab === 'anggota_dewasa' ? 'Unit Tugas' : 'Gudep'"></th>
                                    <th class="px-3 py-3 text-left">Status</th>
                                    <th class="px-3 py-3 text-left">Gol/Kategori</th>
                                    <th class="print-hide-col px-3 py-3 text-center">Proses</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10">
                                <template x-for="(row, idx) in anggotaList" :key="row.id_anggota">
                                    <tr class="hover:bg-white/[0.03]">
                                        <td class="px-3 py-2.5 font-mono text-scout-400" x-text="anggotaMeta.from + idx"></td>
                                        <td class="px-3 py-2.5 font-mono text-scout-300" x-text="row.no_nia || '-'"></td>
                                        <td class="px-3 py-2.5 font-bold text-white" x-text="row.name_anggota"></td>
                                        <td class="px-3 py-2.5 text-scout-200" x-text="row.jenis_kel"></td>
                                        <td class="px-3 py-2.5 text-scout-300" x-text="`${row.tempat_lahir || '-'}, ${(row.tgl_lahir || '').substring(0, 10)}`"></td>
                                        <td class="px-3 py-2.5 text-scout-200" x-text="row.kwartir || '-'"></td>
                                        <td class="px-3 py-2.5 text-scout-300" x-text="activeTab === 'anggota_dewasa' ? (row.unit_tugas || '-') : (row.gudep || row.unit_tugas || '-')"></td>
                                        <td class="px-3 py-2.5 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[10px] font-bold whitespace-nowrap" :class="row.status_aktif === 'AKTIF' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-rose-500/15 text-rose-300 border border-rose-500/30'" x-text="row.status_aktif"></span>
                                        </td>
                                        <td class="px-3 py-2.5 font-semibold text-amberScout-300" x-text="row.golongan || '-'"></td>
                                        <td class="px-3 py-2.5 text-center">
                                            <div class="inline-flex gap-1.5">
                                                <button type="button" @click="openAnggotaModal(row)" class="px-2 py-1 rounded-lg bg-sky-500/20 hover:bg-sky-500/30 border border-sky-500/30 text-sky-200 text-[11px] font-bold">Update</button>
                                                <button type="button" @click="deleteRecord('anggota', row.id_anggota, row.name_anggota)" class="px-2 py-1 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 border border-rose-500/30 text-rose-200 text-[11px] font-bold">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <button type="button" :disabled="anggotaMeta.current_page <= 1" @click="loadAnggota(anggotaMeta.current_page - 1)" class="px-3 py-1.5 rounded-xl bg-[#241A12] border border-white/10 text-xs font-bold text-scout-200 disabled:opacity-40">Previous</button>
                        <span class="text-xs font-bold text-scout-300" x-text="`Hal ${anggotaMeta.current_page} / ${anggotaMeta.last_page}`"></span>
                        <button type="button" :disabled="anggotaMeta.current_page >= anggotaMeta.last_page" @click="loadAnggota(anggotaMeta.current_page + 1)" class="px-3 py-1.5 rounded-xl bg-[#241A12] border border-white/10 text-xs font-bold text-scout-200 disabled:opacity-40">Next</button>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- ==================== MODAL CRUD KWARTIR ==================== -->
    <div x-show="modals.kwartir" x-cloak class="no-print fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-[#241A12] border border-white/15 text-scout-100 rounded-2xl max-w-lg w-full p-5 space-y-4 shadow-2xl" @click.outside="modals.kwartir = false">
            <h3 class="text-base font-extrabold text-white" x-text="forms.kwartir.id_instansi ? 'Update Data Kwartir' : 'Tambah Data Kwartir'"></h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div class="sm:col-span-2">
                    <label class="font-bold text-scout-300 block mb-1">Nama Kwartir *</label>
                    <input type="text" x-model="forms.kwartir.name_instansi" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Kategori</label>
                    <select x-model="forms.kwartir.cat_instansi" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        <option value="KWARRAN">KWARRAN</option>
                        <option value="KWARCAB">KWARCAB</option>
                    </select>
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Wilayah</label>
                    <select x-model="forms.kwartir.id_panduwil" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        <option value="1">Wilayah I</option>
                        <option value="2">Wilayah II</option>
                        <option value="3">Wilayah III</option>
                        <option value="4">Wilayah IV</option>
                    </select>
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
                    <label class="font-bold text-scout-300 block mb-1">Status</label>
                    <select x-model="forms.kwartir.status_aktif" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        <option value="AKTIF">AKTIF</option>
                        <option value="TIDAK AKTIF">TIDAK AKTIF</option>
                    </select>
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Latitude</label>
                    <input type="text" x-model="forms.kwartir.gps_lat" readonly class="w-full px-3 py-2 bg-[#17110C]/60 border border-white/10 rounded-xl text-scout-300 font-mono cursor-not-allowed">
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Longitude</label>
                    <input type="text" x-model="forms.kwartir.gps_long" readonly class="w-full px-3 py-2 bg-[#17110C]/60 border border-white/10 rounded-xl text-scout-300 font-mono cursor-not-allowed">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="modals.kwartir = false" class="px-4 py-2 rounded-xl border border-white/15 text-xs font-bold text-scout-300">Batal</button>
                <button type="button" @click="saveKwartir()" class="px-4 py-2 rounded-xl bg-amberScout-400 text-scout-950 text-xs font-extrabold">Simpan</button>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL CRUD PENGURUS KWARTIR ==================== -->
    <div x-show="modals.pengurusKwartir" x-cloak class="no-print fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-[#241A12] border border-white/15 text-scout-100 rounded-2xl max-w-lg w-full p-5 space-y-4 shadow-2xl" @click.outside="modals.pengurusKwartir = false">
            <h3 class="text-base font-extrabold text-white" x-text="forms.pengurusKwartir.id_kwartirsdm ? 'Update Pengurus Kwartir' : 'Tambah Pengurus Kwartir'"></h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div class="sm:col-span-2">
                    <label class="font-bold text-scout-300 block mb-1">Kwartir *</label>
                    <select x-model="forms.pengurusKwartir.id_instansi" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        @foreach($kwarranOptions as $kw)
                            <option value="{{ $kw->id_instansi }}">{{ $kw->name_instansi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="font-bold text-scout-300 block mb-1">Jabatan *</label>
                    <select x-model="forms.pengurusKwartir.id_pandujab" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        @foreach($jabatanOptions as $jab)
                            <option value="{{ $jab->id_pandujab }}">{{ $jab->name_pandujab }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="font-bold text-scout-300 block mb-1">Nama Pengurus *</label>
                    <input type="text" x-model="forms.pengurusKwartir.name_kwartirsdm" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Nomor Anggota / NIA</label>
                    <input type="text" x-model="forms.pengurusKwartir.no_nia" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white font-mono">
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Urutan</label>
                    <input type="number" x-model="forms.pengurusKwartir.order_kwartirsdm" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="modals.pengurusKwartir = false" class="px-4 py-2 rounded-xl border border-white/15 text-xs font-bold text-scout-300">Batal</button>
                <button type="button" @click="savePengurusKwartir()" class="px-4 py-2 rounded-xl bg-amberScout-400 text-scout-950 text-xs font-extrabold">Simpan</button>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL CRUD GUDEP ==================== -->
    <div x-show="modals.gudep" x-cloak class="no-print fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-[#241A12] border border-white/15 text-scout-100 rounded-2xl max-w-xl w-full p-5 space-y-4 shadow-2xl max-h-[90vh] overflow-y-auto" @click.outside="modals.gudep = false">
            <h3 class="text-base font-extrabold text-white" x-text="forms.gudep.id_gudep ? 'Update Data Gudep' : 'Tambah Data Gudep'"></h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div class="sm:col-span-2">
                    <label class="font-bold text-scout-300 block mb-1">Kwarran / Kecamatan *</label>
                    <select x-model="forms.gudep.id_instansi" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        @foreach($kwarranOptions->where('cat_instansi', 'KWARRAN') as $kw)
                            <option value="{{ $kw->id_instansi }}">{{ $kw->name_instansi }}</option>
                        @endforeach
                    </select>
                </div>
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
                        @foreach($jenjangOptions as $j)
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
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Latitude</label>
                    <input type="text" x-model="forms.gudep.gps_lat" readonly class="w-full px-3 py-2 bg-[#17110C]/60 border border-white/10 rounded-xl text-scout-300 font-mono cursor-not-allowed">
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Longitude</label>
                    <input type="text" x-model="forms.gudep.gps_long" readonly class="w-full px-3 py-2 bg-[#17110C]/60 border border-white/10 rounded-xl text-scout-300 font-mono cursor-not-allowed">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="modals.gudep = false" class="px-4 py-2 rounded-xl border border-white/15 text-xs font-bold text-scout-300">Batal</button>
                <button type="button" @click="saveGudep()" class="px-4 py-2 rounded-xl bg-amberScout-400 text-scout-950 text-xs font-extrabold">Simpan</button>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL CRUD ANGGOTA (IDENTITAS + KEANGGOTAAN MUDA / DEWASA) ==================== -->
    <div x-show="modals.anggota" x-cloak class="no-print fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-[#241A12] border border-white/15 text-scout-100 rounded-2xl max-w-3xl w-full p-5 space-y-4 shadow-2xl max-h-[92vh] overflow-y-auto" @click.outside="modals.anggota = false">
            <div class="flex items-center justify-between border-b border-white/10 pb-3">
                <h3 class="text-base font-extrabold text-white" x-text="(forms.anggota.id_anggota ? 'Update Data ' : 'Tambah Data ') + (forms.anggota.jenis_anggota === 'DEWASA' ? 'Anggota Dewasa' : 'Anggota Muda')"></h3>
                <button type="button" @click="modals.anggota = false" class="text-scout-400 hover:text-white text-lg font-bold px-2">&times;</button>
            </div>

            <!-- SECTION 1: IDENTITAS -->
            <div class="space-y-3">
                <div class="rounded-lg bg-[#17110C] border border-white/10 px-3 py-1.5 text-center text-[11px] font-extrabold uppercase tracking-wider text-amberScout-400">
                    IDENTITAS
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Kecamatan</label>
                        <select x-model="forms.anggota.id_kec" @change="loadAnggotaKels(forms.anggota.id_kec)" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                            <option value="0">--- PILIH ---</option>
                            @foreach(($kecamatanOptions ?? []) as $kec)
                                <option value="{{ $kec->id_kec }}">{{ $kec->name_kec }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Kwartir *</label>
                        <select x-model="forms.anggota.id_instansi" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                            @foreach($kwarranOptions as $kw)
                                <option value="{{ $kw->id_instansi }}">{{ $kw->name_instansi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Nomor Anggota</label>
                        <input type="text" x-model="forms.anggota.no_nia" placeholder="Nomor Anggota" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white font-mono">
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Nama Lengkap *</label>
                        <input type="text" x-model="forms.anggota.name_anggota" placeholder="Nama Lengkap" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Tempat Lahir</label>
                        <input type="text" x-model="forms.anggota.tempat_lahir" placeholder="Tempat Lahir" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Tanggal Lahir</label>
                        <input type="date" x-model="forms.anggota.tgl_lahir" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Jenis Kelamin</label>
                        <select x-model="forms.anggota.jenis_kel" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                            <option value="LAKI-LAKI">LAKI-LAKI</option>
                            <option value="PEREMPUAN">PEREMPUAN</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Status Aktif</label>
                        <select x-model="forms.anggota.status_aktif" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                            <option value="AKTIF">AKTIF</option>
                            <option value="TIDAK AKTIF">TIDAK AKTIF</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Alamat</label>
                        <input type="text" x-model="forms.anggota.addr_anggota" placeholder="Alamat" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Desa / Kelurahan</label>
                        <select x-model="forms.anggota.id_kel" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                            <option value="0">--- PILIH ---</option>
                            <template x-for="kel in kelOptions" :key="kel.id_kel">
                                <option :value="kel.id_kel" x-text="kel.name_kel"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Email</label>
                        <input type="email" x-model="forms.anggota.email_anggota" placeholder="Email" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Telpon</label>
                        <input type="text" x-model="forms.anggota.telp_anggota" placeholder="Telpon" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                    </div>
                </div>
            </div>

            <!-- SECTION 2: KEANGGOTAAN (DIBEDAKAN ANGGOTA DEWASA VS ANGGOTA MUDA) -->
            <div class="space-y-3 pt-1">
                <div class="rounded-lg bg-[#17110C] border border-white/10 px-3 py-1.5 text-center text-[11px] font-extrabold uppercase tracking-wider text-amberScout-400">
                    KEANGGOTAAN
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Jenis Anggota</label>
                        <input type="text" :value="forms.anggota.jenis_anggota" readonly class="w-full px-3 py-2 bg-[#17110C]/60 border border-white/10 rounded-xl text-amberScout-400 font-extrabold cursor-not-allowed">
                    </div>
                    <div>
                        <label class="font-bold text-scout-300 block mb-1">Jenjang *</label>
                        <select x-model="forms.anggota.id_pandulevel" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                            <template x-for="lv in filteredLevelOptions()" :key="lv.id_pandulevel">
                                <option :value="lv.id_pandulevel" x-text="lv.name_pandulevel"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Fields Khusus ANGGOTA DEWASA -->
                    <template x-if="forms.anggota.jenis_anggota === 'DEWASA'">
                        <div class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="font-bold text-scout-300 block mb-1">Unit Tugas</label>
                                <input type="text" x-model="forms.anggota.unit_tugas" placeholder="Unit Tugas" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                            </div>
                            <div>
                                <label class="font-bold text-scout-300 block mb-1">Masa Bakti</label>
                                <input type="text" x-model="forms.anggota.masa_bakti" placeholder="Masa Bakti" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                            </div>
                            <div>
                                <label class="font-bold text-scout-300 block mb-1">Pendidikan Kepramukaan</label>
                                <input type="text" x-model="forms.anggota.sertifikasi" placeholder="Pendidikan Kepramukaan" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                            </div>
                            <div>
                                <label class="font-bold text-scout-300 block mb-1">Keterangan</label>
                                <input type="text" x-model="forms.anggota.comt_anggota" placeholder="Keterangan" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                            </div>
                        </div>
                    </template>

                    <!-- Fields Khusus ANGGOTA MUDA -->
                    <template x-if="forms.anggota.jenis_anggota === 'MUDA'">
                        <div class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="font-bold text-scout-300 block mb-1">Gudep</label>
                                <select x-model="forms.anggota.id_gudep" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                                    <option value="0">--- PILIH GUDEP ---</option>
                                    <template x-for="gd in filteredGudepOptions()" :key="gd.id_gudep">
                                        <option :value="gd.id_gudep" x-text="gd.name_gudep"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="font-bold text-scout-300 block mb-1">Tahun Masuk</label>
                                <input type="number" x-model="forms.anggota.tahun_masuk" placeholder="Tahun Masuk" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white font-mono">
                            </div>
                            <div>
                                <label class="font-bold text-scout-300 block mb-1">Tingkat SKU</label>
                                <select x-model="forms.anggota.id_pandusku" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                                    <option value="0">--- PILIH TINGKAT SKU ---</option>
                                    @foreach(($skuOptions ?? []) as $sku)
                                        <option value="{{ $sku->id_pandusku }}">{{ $sku->name_pandusku }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="font-bold text-scout-300 block mb-1">Jumlah SKK</label>
                                <input type="number" x-model="forms.anggota.jum_skk" min="0" placeholder="0" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white font-mono">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="font-bold text-scout-300 block mb-1">Keterangan</label>
                                <input type="text" x-model="forms.anggota.comt_anggota" placeholder="Keterangan" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t border-white/10">
                <button type="button" @click="modals.anggota = false" class="px-4 py-2 rounded-xl border border-white/15 text-xs font-bold text-scout-300">Kembali</button>
                <button type="button" @click="saveAnggota()" class="px-5 py-2 rounded-xl bg-amberScout-400 hover:bg-amberScout-200 text-scout-950 text-xs font-extrabold">Simpan</button>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL UPLOAD EXCEL ANGGOTA ==================== -->
    <div x-show="modals.anggotaImport" x-cloak class="no-print fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-[#241A12] border border-white/15 text-scout-100 rounded-2xl max-w-lg w-full p-5 space-y-4 shadow-2xl" @click.outside="modals.anggotaImport = false">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-base font-extrabold text-white" x-text="activeTab === 'anggota_dewasa' ? 'Upload Excel Anggota Dewasa' : 'Upload Excel Anggota Muda'"></h3>
                    <p class="text-[11px] text-scout-300 mt-0.5">Unggah file <span class="font-mono text-amberScout-300">.xlsx</span> atau <span class="font-mono text-amberScout-300">.csv</span> sesuai kolom template.</p>
                </div>
                <button type="button" @click="downloadAnggotaTemplate()" class="px-2.5 py-1.5 rounded-xl bg-emerald-500/15 hover:bg-emerald-500/25 border border-emerald-500/35 text-[11px] font-bold text-emerald-300 whitespace-nowrap">
                    Unduh Inputan Anggota
                </button>
            </div>

            <div class="rounded-xl bg-[#17110C] border border-white/10 p-3.5 space-y-2.5">
                <label class="font-bold text-xs text-scout-200 block">Pilih File Excel (.xlsx / .csv) *</label>
                <input
                    type="file"
                    x-ref="anggotaImportInput"
                    accept=".xlsx,.csv"
                    @change="handleAnggotaFileChange($event)"
                    class="w-full text-xs text-scout-300 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amberScout-400 file:text-scout-950 hover:file:bg-amberScout-200 cursor-pointer"
                >
                <p class="text-[11px] text-scout-400">
                    <span x-show="activeTab === 'anggota_dewasa'">Kolom Dewasa: Kecamatan, Desa / Kelurahan, Kwartir, Nomor Anggota, Nama Lengkap, Jenis Kelamin, Tempat Lahir, Tanggal Lahir (<span class="font-mono text-amberScout-300">YYYY-MM-DD</span>), Alamat, Email, Telpon, Jenjang, Unit Tugas, Masa Bakti, Pendidikan Kepramukaan, Keterangan.</span>
                    <span x-show="activeTab !== 'anggota_dewasa'">Kolom Muda: Kecamatan, Desa / Kelurahan, Kwartir, Nomor Anggota, Nama Lengkap, Jenis Kelamin, Tempat Lahir, Tanggal Lahir (<span class="font-mono text-amberScout-300">YYYY-MM-DD</span>), Alamat, Email, Telpon, Jenjang, Gudep, Tahun Masuk, Tingkat SKU, Jumlah SKK, Keterangan.</span>
                </p>
            </div>

            <div x-show="anggotaImportState.error" class="rounded-xl bg-rose-950/80 border border-rose-500/40 px-3 py-2 text-xs text-rose-200" x-text="anggotaImportState.error"></div>

            <div class="flex justify-end gap-2 pt-1">
                <button type="button" @click="modals.anggotaImport = false" class="px-4 py-2 rounded-xl border border-white/15 text-xs font-bold text-scout-300">Batal</button>
                <button
                    type="button"
                    :disabled="anggotaImportState.loading"
                    @click="submitAnggotaImport()"
                    class="px-4 py-2 rounded-xl bg-amberScout-400 hover:bg-amberScout-200 disabled:opacity-50 text-scout-950 text-xs font-extrabold"
                    x-text="anggotaImportState.loading ? 'Mengunggah...' : 'Upload & Impor'"
                ></button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="no-print border-t border-white/10 bg-[#17110C] py-4 px-4 text-center text-xs text-scout-400">
        Diskominfo &copy; {{ date('Y') }} &middot; Smart Scout Kwartir Cabang Gerakan Pramuka Kabupaten Bogor
    </footer>
</div>

@push('scripts')
<script>
function adminPortalApp(config) {
    return {
        activeTab: 'informasi',
        tabs: [
            { id: 'informasi', label: 'INFORMASI' },
            { id: 'database_kwartir', label: 'DATABASE KWARTIR' },
            { id: 'pengurus_kwartir', label: 'PENGURUS KWARTIR' },
            { id: 'database_gudep', label: 'DATABASE GUDEP' },
            { id: 'pengurus_gudep', label: 'PENGURUS GUDEP' },
            { id: 'anggota_muda', label: 'ANGGOTA MUDA' },
            { id: 'anggota_dewasa', label: 'ANGGOTA DEWASA' },
        ],
        summary: config.initialSummary,
        overviewWilayahId: '0',
        openWilayahIds: [],
        toast: { show: false, message: '', type: 'success' },

        isWilayahOpen(id) {
            return this.openWilayahIds.includes(Number(id));
        },

        toggleWilayah(id) {
            const numId = Number(id);
            if (this.openWilayahIds.includes(numId)) {
                this.openWilayahIds = this.openWilayahIds.filter(x => x !== numId);
            } else {
                this.openWilayahIds = [...this.openWilayahIds, numId];
            }
        },

        kwartirs: [],
        kwartirFilter: { wilayah_id: '', search: '' },
        kwartirMap: null,
        kwartirGeoLayer: null,
        kwartirMarkersLayer: null,

        pengurusKwartir: [],
        pengurusKwartirFilter: { instansi_id: '', search: '' },
        pengurusKwartirMeta: { current_page: 1, last_page: 1, total: 0, from: 0, to: 0 },

        gudeps: [],
        gudepDesaOptions: [],
        gudepFilter: { wilayah_id: '', instansi_id: '', desa: 'all', status: '', search: '', per_page: 25 },
        gudepMeta: { current_page: 1, last_page: 1, total: 0, from: 0, to: 0 },
        gudepMap: null,
        gudepGeoLayer: null,
        gudepDistrictLayers: {},
        gudepClusterLayer: null,
        gudepPinLayer: null,
        gudepMapDrillKwarran: '',
        geoJsonData: null,

        wilayahColors: {
            1: '#3B82F6',
            2: '#F97316',
            3: '#10B981',
            4: '#A855F7',
        },

        pengurusGudep: [],
        pengurusGudepFilter: { instansi_id: '', search: '' },
        pengurusGudepMeta: { current_page: 1, last_page: 1, total: 0, from: 0, to: 0 },

        anggotaList: [],
        anggotaFilter: { instansi_id: '', search: '' },
        anggotaMeta: { current_page: 1, last_page: 1, total: 0, from: 0, to: 0 },
        kelOptions: [],

        modals: { kwartir: false, pengurusKwartir: false, gudep: false, anggota: false, anggotaImport: false },
        forms: { kwartir: {}, pengurusKwartir: {}, gudep: {}, anggota: {} },
        anggotaImportState: { file: null, loading: false, error: '' },

        init() {
            fetch(config.routes.geojson).then(r => r.json()).then(d => { this.geoJsonData = d; }).catch(() => {});
        },

        formatNum(n) {
            return Number(n || 0).toLocaleString('en-US');
        },

        filteredGudepOptions() {
            const list = config.gudepOptions || [];
            const instansiId = Number(this.forms.anggota?.id_instansi || 0);
            if (!instansiId) return list;
            const matched = list.filter(g => Number(g.id_instansi) === instansiId);
            return matched.length ? matched : list;
        },

        showToast(message, type = 'success') {
            this.toast = { show: true, message, type };
            setTimeout(() => { this.toast.show = false; }, 3200);
        },

        switchTab(tabId) {
            this.activeTab = tabId;
            if (tabId === 'database_kwartir') {
                this.$nextTick(() => {
                    this.initKwartirMap();
                    this.loadKwartirs();
                });
            } else if (tabId === 'pengurus_kwartir') {
                this.loadPengurusKwartir(1);
            } else if (tabId === 'database_gudep') {
                this.$nextTick(() => {
                    this.initGudepMap();
                    this.loadGudepClusters();
                    this.loadGudeps(1);
                });
            } else if (tabId === 'pengurus_gudep') {
                this.loadPengurusGudep(1);
            } else if (tabId === 'anggota_muda' || tabId === 'anggota_dewasa') {
                this.loadAnggota(1);
            }
        },

        jumpToKwarranGudeps(instansiId, wilayahId) {
            this.gudepFilter.wilayah_id = String(wilayahId);
            this.gudepFilter.instansi_id = String(instansiId);
            this.switchTab('database_gudep');
            this.$nextTick(() => {
                setTimeout(() => this.drillDownToKwarran(instansiId), 200);
            });
        },

        async loadOverview() {
            const res = await fetch(`${config.routes.overview}?wilayah_id=${this.overviewWilayahId}`);
            const json = await res.json();
            if (json.status === 'success') this.summary = json.data;
        },

        genderPies() {
            const make = (title, laki, perempuan) => {
                const tot = Math.max(1, Number(laki) + Number(perempuan));
                const lakiPct = Number(((laki / tot) * 100).toFixed(2));
                const perempuanPct = Number((100 - lakiPct).toFixed(2));
                return { title, laki, perempuan, lakiPct, perempuanPct };
            };
            return [
                make('JUMLAH ANGGOTA', this.summary.laki_total, this.summary.perempuan_total),
                make('ANGGOTA MUDA', this.summary.laki_muda, this.summary.perempuan_muda),
                make('ANGGOTA DEWASA', this.summary.laki_dewasa, this.summary.perempuan_dewasa),
            ];
        },

        pieArcPath(pct) {
            const clamped = Math.max(0.01, Math.min(99.99, Number(pct)));
            const angle = (clamped / 100) * 2 * Math.PI;
            const x = 80 + 66 * Math.sin(angle);
            const y = 80 - 66 * Math.cos(angle);
            const largeArc = clamped > 50 ? 1 : 0;
            return `M 80 80 L 80 14 A 66 66 0 ${largeArc} 1 ${x.toFixed(2)} ${y.toFixed(2)} Z`;
        },

        maxJenjangCount() {
            return Math.max(1, ...(this.summary.jenjang_muda || []).map(i => i.count));
        },
        maxKategoriCount() {
            return Math.max(1, ...(this.summary.kategori_dewasa || []).map(i => i.count));
        },
        barHeight(val, maxVal) {
            return Math.round((Number(val) / Math.max(1, Number(maxVal))) * 92);
        },

        normalizeKecName(raw) {
            return String(raw || '')
                .toUpperCase()
                .replace(/^KWARRAN\s+/i, '')
                .replace(/^KECAMATAN\s+/i, '')
                .replace(/\s+/g, ' ')
                .trim();
        },

        findKwarranByGeoName(geoName) {
            const target = this.normalizeKecName(geoName);
            return config.kwarranOptions.find(k => this.normalizeKecName(k.name_instansi) === target) || null;
        },

        getWilayahColor(wilayahId) {
            return this.wilayahColors[Number(wilayahId)] || '#F59E0B';
        },

        resolvePengurusPhoto(row) {
            const jab = String(row.jabatan || '').toLowerCase();
            if (jab.includes('wakil') && jab.includes('mabicab')) return '{{ asset('images/leaders/waka_mabicab.png') }}';
            if (jab.includes('sekretaris') && jab.includes('mabicab')) return '{{ asset('images/leaders/sek_mabicab.png') }}';
            if (jab.includes('mabicab')) return '{{ asset('images/leaders/ka_mabicab.png') }}';
            if (jab.includes('lpk')) return '{{ asset('images/leaders/ka_lpk.png') }}';
            if (jab.includes('harian')) return '{{ asset('images/leaders/ka_harian.png') }}';
            if (jab.includes('ketua kwarcab')) return '{{ asset('images/leaders/ka_kwarcab.png') }}';
            return null;
        },

        initKwartirMap() {
            if (this.kwartirMap) {
                setTimeout(() => this.kwartirMap.invalidateSize(), 120);
                return;
            }
            this.kwartirMap = L.map('admin-kwartir-map').setView([-6.54, 106.79], 10);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(this.kwartirMap);
            if (this.geoJsonData) {
                this.kwartirGeoLayer = L.geoJSON(this.geoJsonData, {
                    style: (feature) => {
                        const kw = this.findKwarranByGeoName(feature?.properties?.name);
                        const color = this.getWilayahColor(kw?.id_panduwil);
                        return { color, weight: 1.5, opacity: 0.85, fillColor: color, fillOpacity: 0.22 };
                    },
                }).addTo(this.kwartirMap);
            }
            this.kwartirMarkersLayer = L.layerGroup().addTo(this.kwartirMap);
        },

        async loadKwartirs() {
            const params = new URLSearchParams(this.kwartirFilter);
            const res = await fetch(`${config.routes.kwartirs}?${params}`);
            const json = await res.json();
            this.kwartirs = json.data || [];
            if (this.kwartirGeoLayer) {
                const selectedWil = Number(this.kwartirFilter.wilayah_id || 0);
                this.kwartirGeoLayer.eachLayer(layer => {
                    const kw = this.findKwarranByGeoName(layer.feature?.properties?.name);
                    const wilId = Number(kw?.id_panduwil || 0);
                    const color = this.getWilayahColor(wilId);
                    const focused = !selectedWil || wilId === selectedWil;
                    layer.setStyle({
                        color,
                        fillColor: color,
                        weight: focused ? (selectedWil ? 2.5 : 1.5) : 1,
                        opacity: focused ? 0.9 : 0.25,
                        fillOpacity: focused ? (selectedWil ? 0.3 : 0.22) : 0.05,
                    });
                });
            }
            if (this.kwartirMarkersLayer) {
                this.kwartirMarkersLayer.clearLayers();
                this.kwartirs.forEach(row => {
                    const lat = parseFloat(row.gps_lat);
                    const lng = parseFloat(row.gps_long);
                    if (!isNaN(lat) && !isNaN(lng) && lat !== 0 && lng !== 0) {
                        const color = this.getWilayahColor(row.id_panduwil);
                        L.circleMarker([lat, lng], {
                            radius: 7,
                            color: '#FFFFFF',
                            weight: 2,
                            fillColor: color,
                            fillOpacity: 0.95,
                        })
                            .bindPopup(`<div class="text-xs"><strong>${row.name_instansi}</strong><br>${row.wilayah || ''}<br>${row.addr_instansi || ''}<br><span class="text-emerald-700 font-bold">${row.status_aktif}</span></div>`)
                            .addTo(this.kwartirMarkersLayer);
                    }
                });
            }
        },

        initGudepMap() {
            if (this.gudepMap) {
                setTimeout(() => this.gudepMap.invalidateSize(), 120);
                return;
            }
            this.gudepMap = L.map('admin-gudep-map').setView([-6.54, 106.79], 10);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(this.gudepMap);
            if (this.geoJsonData) {
                this.gudepDistrictLayers = {};
                this.gudepGeoLayer = L.geoJSON(this.geoJsonData, {
                    style: (feature) => {
                        const kw = this.findKwarranByGeoName(feature?.properties?.name);
                        const color = this.getWilayahColor(kw?.id_panduwil);
                        return { color, weight: 1.5, opacity: 0.85, fillColor: color, fillOpacity: 0.22 };
                    },
                    onEachFeature: (feature, layer) => {
                        const kw = this.findKwarranByGeoName(feature?.properties?.name);
                        if (kw) {
                            this.gudepDistrictLayers[String(kw.id_instansi)] = layer;
                            layer.on('click', () => {
                                this.gudepFilter.wilayah_id = String(kw.id_panduwil || '');
                                this.gudepFilter.instansi_id = String(kw.id_instansi);
                                this.drillDownToKwarran(kw.id_instansi, kw.name_instansi);
                                this.loadGudeps(1);
                            });
                        }
                    },
                }).addTo(this.gudepMap);
            }
            this.gudepClusterLayer = L.layerGroup().addTo(this.gudepMap);
            this.gudepPinLayer = L.layerGroup().addTo(this.gudepMap);
        },

        styleGudepDistricts(activeInstansiId = null) {
            if (!this.gudepGeoLayer) return;
            const selectedWil = Number(this.gudepFilter.wilayah_id || 0);
            const activeId = activeInstansiId ? String(activeInstansiId) : null;

            this.gudepGeoLayer.eachLayer(layer => {
                const kw = this.findKwarranByGeoName(layer.feature?.properties?.name);
                const kwId = kw ? String(kw.id_instansi) : null;
                const wilId = Number(kw?.id_panduwil || 0);
                const color = this.getWilayahColor(wilId);

                if (activeId) {
                    const isSelected = kwId === activeId;
                    layer.setStyle({
                        color: isSelected ? color : '#94A3B8',
                        fillColor: color,
                        weight: isSelected ? 3.5 : 1,
                        opacity: isSelected ? 1 : 0.25,
                        fillOpacity: isSelected ? 0.36 : 0.04,
                    });
                    if (isSelected) layer.bringToFront();
                } else {
                    const inWilayah = !selectedWil || wilId === selectedWil;
                    layer.setStyle({
                        color,
                        fillColor: color,
                        weight: inWilayah ? (selectedWil ? 2.2 : 1.5) : 1,
                        opacity: inWilayah ? 0.88 : 0.22,
                        fillOpacity: inWilayah ? (selectedWil ? 0.28 : 0.2) : 0.04,
                    });
                }
            });
        },

        async loadGudepClusters() {
            const params = new URLSearchParams({
                map_mode: 'clusters',
                wilayah_id: this.gudepFilter.wilayah_id || '',
                status: this.gudepFilter.status || '',
            });
            const res = await fetch(`${config.routes.gudeps}?${params}`);
            const json = await res.json();
            const clusters = json.clusters || [];

            if (!this.gudepClusterLayer || !this.gudepPinLayer) return;
            this.gudepClusterLayer.clearLayers();
            this.gudepPinLayer.clearLayers();
            this.gudepMapDrillKwarran = '';
            this.styleGudepDistricts(null);

            clusters.forEach(c => {
                const lat = parseFloat(c.gps_lat);
                const lng = parseFloat(c.gps_long);
                if (isNaN(lat) || isNaN(lng) || lat === 0 || lng === 0) return;

                const shortName = (c.name_instansi || '').replace('KWARRAN ', '');
                const color = this.getWilayahColor(c.id_panduwil);
                const icon = L.divIcon({
                    className: '',
                    html: `<div class="gudep-cluster-badge" style="background: ${color}; color: #FFFFFF;" title="${c.name_instansi}: ${c.total_gudep} Gudep"><span>${c.total_gudep}</span><span class="sub">${shortName}</span></div>`,
                    iconSize: [58, 46],
                    iconAnchor: [29, 23],
                });

                const marker = L.marker([lat, lng], { icon });
                marker.on('click', () => {
                    this.gudepFilter.wilayah_id = String(c.id_panduwil || '');
                    this.gudepFilter.instansi_id = String(c.id_instansi);
                    this.drillDownToKwarran(c.id_instansi, c.name_instansi, lat, lng);
                    this.loadGudeps(1);
                });
                marker.addTo(this.gudepClusterLayer);
            });
        },

        async drillDownToKwarran(instansiId, label = '', centerLat = null, centerLng = null) {
            const kw = config.kwarranOptions.find(k => String(k.id_instansi) === String(instansiId));
            const targetLabel = label || kw?.name_instansi || 'Kecamatan Terpilih';
            const lat = centerLat ?? parseFloat(kw?.gps_lat);
            const lng = centerLng ?? parseFloat(kw?.gps_long);
            const wilColor = this.getWilayahColor(kw?.id_panduwil);

            this.gudepMapDrillKwarran = targetLabel;
            if (this.gudepClusterLayer) this.gudepClusterLayer.clearLayers();
            if (this.gudepPinLayer) this.gudepPinLayer.clearLayers();

            this.styleGudepDistricts(instansiId);

            // Zoom tepat ke polygon kecamatan jika tersedia
            const districtLayer = this.gudepDistrictLayers[String(instansiId)];
            if (this.gudepMap && districtLayer) {
                this.gudepMap.flyToBounds(districtLayer.getBounds(), { padding: [24, 24], maxZoom: 13, duration: 0.7 });
            }

            const params = new URLSearchParams({
                map_mode: 'pins',
                instansi_id: instansiId,
                status: this.gudepFilter.status || '',
                desa: this.gudepFilter.desa || 'all',
            });
            const res = await fetch(`${config.routes.gudeps}?${params}`);
            const json = await res.json();
            const pins = json.pins || [];

            const bounds = [];
            pins.forEach(p => {
                const pLat = parseFloat(p.gps_lat);
                const pLng = parseFloat(p.gps_long);
                if (!isNaN(pLat) && !isNaN(pLng) && pLat !== 0 && pLng !== 0) {
                    bounds.push([pLat, pLng]);
                    L.circleMarker([pLat, pLng], {
                        radius: 6,
                        color: '#FFFFFF',
                        weight: 1.6,
                        fillColor: p.st_aktif === 'AKTIF' ? wilColor : '#64748B',
                        fillOpacity: 0.95,
                    })
                        .bindPopup(`<div class="text-xs space-y-0.5"><strong>${p.name_gudep}</strong><div>${p.st_pangkalan} (${p.jenjang || '-'})</div><div>No. Pa/Pi: ${p.no_gudep_pa || 0} / ${p.no_gudep_pi || 0}</div><div>Desa: ${p.str_desa || '-'} · <strong class="${p.st_aktif === 'AKTIF' ? 'text-emerald-700' : 'text-slate-500'}">${p.st_aktif}</strong></div></div>`)
                        .addTo(this.gudepPinLayer);
                }
            });

            if (this.gudepMap && !districtLayer) {
                if (bounds.length > 1) {
                    this.gudepMap.flyToBounds(bounds, { padding: [30, 30], maxZoom: 13, duration: 0.7 });
                } else if (!isNaN(lat) && !isNaN(lng)) {
                    this.gudepMap.flyTo([lat, lng], 13, { duration: 0.7 });
                }
            }
        },

        resetGudepMapZoom() {
            this.gudepFilter.instansi_id = '';
            this.gudepFilter.desa = 'all';
            this.gudepDesaOptions = [];
            if (this.gudepMap) {
                this.gudepMap.flyTo([-6.54, 106.79], 10, { duration: 0.6 });
            }
            this.loadGudepClusters();
            this.loadGudeps(1);
        },

        onGudepWilayahChange() {
            this.gudepFilter.instansi_id = '';
            this.gudepFilter.desa = 'all';
            this.loadGudepClusters();
            this.loadGudeps(1);
        },

        onGudepKwarranFilterChange() {
            this.gudepFilter.desa = 'all';
            if (this.gudepFilter.instansi_id) {
                this.drillDownToKwarran(this.gudepFilter.instansi_id);
            } else {
                this.resetGudepMapZoom();
                return;
            }
            this.loadGudeps(1);
        },

        onGudepStatusChange() {
            if (this.gudepFilter.instansi_id) {
                this.drillDownToKwarran(this.gudepFilter.instansi_id);
            } else {
                this.loadGudepClusters();
            }
            this.loadGudeps(1);
        },

        async loadGudeps(page = 1, loadAll = false) {
            const params = new URLSearchParams({ ...this.gudepFilter, page, ...(loadAll ? { all: 1 } : {}) });
            const res = await fetch(`${config.routes.gudeps}?${params}`);
            const json = await res.json();
            this.gudeps = json.data || [];
            this.gudepMeta = json.meta || this.gudepMeta;
            if (Array.isArray(json.desa_options)) {
                this.gudepDesaOptions = json.desa_options;
            }
        },

        async loadPengurusKwartir(page = 1, loadAll = false) {
            const params = new URLSearchParams({ ...this.pengurusKwartirFilter, page, ...(loadAll ? { all: 1 } : {}) });
            const res = await fetch(`${config.routes.pengurusKwartir}?${params}`);
            const json = await res.json();
            this.pengurusKwartir = json.data || [];
            this.pengurusKwartirMeta = json.meta || this.pengurusKwartirMeta;
        },

        async loadPengurusGudep(page = 1, loadAll = false) {
            const params = new URLSearchParams({ ...this.pengurusGudepFilter, page, ...(loadAll ? { all: 1 } : {}) });
            const res = await fetch(`${config.routes.pengurusGudep}?${params}`);
            const json = await res.json();
            this.pengurusGudep = json.data || [];
            this.pengurusGudepMeta = json.meta || this.pengurusGudepMeta;
        },

        async loadAnggota(page = 1, loadAll = false) {
            const jenis = this.activeTab === 'anggota_dewasa' ? 'DEWASA' : 'MUDA';
            const params = new URLSearchParams({ ...this.anggotaFilter, jenis, page, ...(loadAll ? { all: 1 } : {}) });
            const res = await fetch(`${config.routes.anggota}?${params}`);
            const json = await res.json();
            this.anggotaList = json.data || [];
            this.anggotaMeta = json.meta || this.anggotaMeta;
        },

        async printCurrentTab() {
            const tab = this.activeTab;
            let savedPage = 1;

            if (tab === 'pengurus_kwartir') {
                savedPage = this.pengurusKwartirMeta.current_page || 1;
                await this.loadPengurusKwartir(1, true);
            } else if (tab === 'database_gudep') {
                savedPage = this.gudepMeta.current_page || 1;
                await this.loadGudeps(1, true);
            } else if (tab === 'pengurus_gudep') {
                savedPage = this.pengurusGudepMeta.current_page || 1;
                await this.loadPengurusGudep(1, true);
            } else if (tab === 'anggota_muda' || tab === 'anggota_dewasa') {
                savedPage = this.anggotaMeta.current_page || 1;
                await this.loadAnggota(1, true);
            }

            this.$nextTick(() => {
                setTimeout(async () => {
                    window.print();
                    if (tab === 'pengurus_kwartir') await this.loadPengurusKwartir(savedPage);
                    else if (tab === 'database_gudep') await this.loadGudeps(savedPage);
                    else if (tab === 'pengurus_gudep') await this.loadPengurusGudep(savedPage);
                    else if (tab === 'anggota_muda' || tab === 'anggota_dewasa') await this.loadAnggota(savedPage);
                }, 150);
            });
        },

        openKwartirModal(row = null) {
            this.forms.kwartir = row ? { ...row } : {
                id_instansi: null, name_instansi: '', cat_instansi: 'KWARRAN', id_panduwil: 1,
                addr_instansi: '', telp_instansi: '', mail_instansi: '', status_aktif: 'AKTIF', gps_lat: '', gps_long: '',
            };
            this.modals.kwartir = true;
        },
        async saveKwartir() {
            const isEdit = Boolean(this.forms.kwartir.id_instansi);
            const url = isEdit ? `${config.routes.kwartirs}/${this.forms.kwartir.id_instansi}` : config.routes.kwartirs;
            await this.submitJson(url, isEdit ? 'PUT' : 'POST', this.forms.kwartir, () => {
                this.modals.kwartir = false;
                this.loadKwartirs();
                this.loadOverview();
            });
        },

        openPengurusKwartirModal(row = null) {
            this.forms.pengurusKwartir = row ? {
                id_kwartirsdm: row.id_kwartirsdm,
                id_instansi: row.id_instansi,
                id_pandujab: row.id_pandujab,
                no_nia: row.no_nia,
                name_kwartirsdm: row.nama,
                order_kwartirsdm: row.urutan,
            } : {
                id_kwartirsdm: null, id_instansi: 2, id_pandujab: 18, no_nia: '0', name_kwartirsdm: '', order_kwartirsdm: 1,
            };
            this.modals.pengurusKwartir = true;
        },
        async savePengurusKwartir() {
            const isEdit = Boolean(this.forms.pengurusKwartir.id_kwartirsdm);
            const url = isEdit ? `${config.routes.pengurusKwartir}/${this.forms.pengurusKwartir.id_kwartirsdm}` : config.routes.pengurusKwartir;
            await this.submitJson(url, isEdit ? 'PUT' : 'POST', this.forms.pengurusKwartir, () => {
                this.modals.pengurusKwartir = false;
                this.loadPengurusKwartir(this.pengurusKwartirMeta.current_page);
            });
        },

        openGudepModal(row = null) {
            this.forms.gudep = row ? { ...row } : {
                id_gudep: null, id_instansi: this.gudepFilter.instansi_id || 10, name_gudep: '', st_pangkalan: '',
                no_gudep_pa: '0', no_gudep_pi: '0', id_gudepjenjang: 1, st_aktif: 'AKTIF',
                str_kec: '', str_desa: '', gudep_addr: '', gps_lat: '', gps_long: '', jum_pembina: 0, jum_pelatih: 0,
            };
            this.modals.gudep = true;
        },
        async saveGudep() {
            const isEdit = Boolean(this.forms.gudep.id_gudep);
            const url = isEdit ? `${config.routes.gudeps}/${this.forms.gudep.id_gudep}` : config.routes.gudeps;
            await this.submitJson(url, isEdit ? 'PUT' : 'POST', this.forms.gudep, () => {
                this.modals.gudep = false;
                this.loadGudeps(this.gudepMeta.current_page);
                this.loadOverview();
            });
        },

        filteredLevelOptions() {
            const jenis = this.forms.anggota.jenis_anggota || 'MUDA';
            return (config.levelOptions || []).filter(lv => String(lv.comt_pandulevel || '').toUpperCase() === jenis);
        },

        async loadAnggotaKels(idKec) {
            if (!idKec || Number(idKec) <= 0) {
                this.kelOptions = [];
                this.forms.anggota.id_kel = 0;
                return;
            }
            const res = await fetch(`${config.routes.kels}?id_kec=${encodeURIComponent(idKec)}`);
            const json = await res.json();
            this.kelOptions = json.data || [];
        },

        openAnggotaModal(row = null) {
            const jenis = this.activeTab === 'anggota_dewasa' ? 'DEWASA' : 'MUDA';
            this.forms.anggota = row ? {
                id_anggota: row.id_anggota,
                id_kec: row.id_kec || 0,
                id_kel: row.id_kel || 0,
                no_nia: row.no_nia || '-',
                name_anggota: row.name_anggota || '',
                tempat_lahir: row.tempat_lahir || '',
                tgl_lahir: (row.tgl_lahir || '').substring(0, 10),
                jenis_kel: row.jenis_kel || 'LAKI-LAKI',
                jenis_anggota: row.jenis_anggota || jenis,
                status_aktif: row.status_aktif || 'AKTIF',
                addr_anggota: row.addr_anggota || '-',
                email_anggota: row.email_anggota || '-',
                telp_anggota: row.telp_anggota || '-',
                id_instansi: row.id_instansi || 2,
                id_pandulevel: row.id_pandulevel || (jenis === 'DEWASA' ? 6 : 2),
                id_gudep: row.id_gudep || 0,
                id_pandusku: row.id_pandusku || 0,
                tahun_masuk: row.tahun_masuk || 0,
                jum_skk: row.jum_skk || 0,
                unit_tugas: row.unit_tugas || '',
                masa_bakti: row.masa_bakti || '-',
                sertifikasi: row.sertifikasi || '-',
                comt_anggota: row.comt_anggota || '-',
            } : {
                id_anggota: null,
                id_kec: 0,
                id_kel: 0,
                no_nia: '',
                name_anggota: '',
                tempat_lahir: '',
                tgl_lahir: new Date().toISOString().substring(0, 10),
                jenis_kel: 'LAKI-LAKI',
                jenis_anggota: jenis,
                status_aktif: 'AKTIF',
                addr_anggota: '',
                email_anggota: '',
                telp_anggota: '',
                id_instansi: 2,
                id_pandulevel: jenis === 'DEWASA' ? 6 : 2,
                id_gudep: 0,
                id_pandusku: 0,
                tahun_masuk: new Date().getFullYear(),
                jum_skk: 0,
                unit_tugas: '',
                masa_bakti: '',
                sertifikasi: '',
                comt_anggota: '',
            };
            this.loadAnggotaKels(this.forms.anggota.id_kec);
            this.modals.anggota = true;
        },
        async saveAnggota() {
            const isEdit = Boolean(this.forms.anggota.id_anggota);
            const url = isEdit ? `${config.routes.anggota}/${this.forms.anggota.id_anggota}` : config.routes.anggota;
            await this.submitJson(url, isEdit ? 'PUT' : 'POST', this.forms.anggota, () => {
                this.modals.anggota = false;
                this.loadAnggota(this.anggotaMeta.current_page);
                this.loadOverview();
            });
        },
        downloadAnggotaTemplate() {
            const jenis = this.activeTab === 'anggota_dewasa' ? 'DEWASA' : 'MUDA';
            window.location.href = `${config.routes.anggotaTemplate}?jenis=${encodeURIComponent(jenis)}`;
        },
        openAnggotaImportModal() {
            this.anggotaImportState = { file: null, loading: false, error: '' };
            if (this.$refs.anggotaImportInput) {
                this.$refs.anggotaImportInput.value = '';
            }
            this.modals.anggotaImport = true;
        },
        handleAnggotaFileChange(event) {
            const files = event.target?.files;
            this.anggotaImportState.file = files && files.length ? files[0] : null;
            this.anggotaImportState.error = '';
        },
        async submitAnggotaImport() {
            if (!this.anggotaImportState.file) {
                this.anggotaImportState.error = 'Pilih file Excel (.xlsx atau .csv) terlebih dahulu.';
                return;
            }
            const jenis = this.activeTab === 'anggota_dewasa' ? 'DEWASA' : 'MUDA';
            const formData = new FormData();
            formData.append('jenis', jenis);
            formData.append('file', this.anggotaImportState.file);

            this.anggotaImportState.loading = true;
            this.anggotaImportState.error = '';
            try {
                const res = await fetch(config.routes.anggotaImport, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': config.csrfToken,
                    },
                    body: formData,
                });
                const json = await res.json();
                if (!res.ok) {
                    this.anggotaImportState.error = json.message || 'Gagal mengimpor data Excel.';
                    return;
                }
                this.modals.anggotaImport = false;
                this.showToast(json.message || 'Data berhasil diimpor.');
                this.loadAnggota(1);
                this.loadOverview();
            } catch (e) {
                this.anggotaImportState.error = 'Terjadi kesalahan jaringan saat mengunggah file.';
            } finally {
                this.anggotaImportState.loading = false;
            }
        },

        async deleteRecord(resource, id, label) {
            if (!confirm(`Hapus data "${label}"?`)) return;
            const url = `/portal/api/admin/${resource}/${id}`;
            await this.submitJson(url, 'DELETE', {}, () => {
                if (resource === 'kwartirs') this.loadKwartirs();
                if (resource === 'pengurus-kwartir') this.loadPengurusKwartir(this.pengurusKwartirMeta.current_page);
                if (resource === 'gudeps') this.loadGudeps(this.gudepMeta.current_page);
                if (resource === 'pengurus-gudep') this.loadPengurusGudep(this.pengurusGudepMeta.current_page);
                if (resource === 'anggota') this.loadAnggota(this.anggotaMeta.current_page);
                this.loadOverview();
            });
        },

        async submitJson(url, method, payload, onSuccess) {
            try {
                const res = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': config.csrfToken,
                    },
                    body: method === 'DELETE' ? null : JSON.stringify(payload),
                });
                const json = await res.json();
                if (!res.ok) {
                    this.showToast(json.message || 'Gagal menyimpan data.', 'error');
                    return;
                }
                this.showToast(json.message || 'Berhasil.');
                if (onSuccess) onSuccess();
            } catch (e) {
                this.showToast('Terjadi kesalahan jaringan.', 'error');
            }
        },

        exportCsv(type) {
            const rows = type === 'kwartir' ? this.kwartirs
                : type === 'pengurus_kwartir' ? this.pengurusKwartir
                : type === 'gudep' ? this.gudeps
                : type === 'pengurus_gudep' ? this.pengurusGudep
                : this.anggotaList;
            if (!rows.length) {
                this.showToast('Tidak ada data untuk diekspor.', 'error');
                return;
            }
            const keys = Object.keys(rows[0]);
            const csv = [keys.join(','), ...rows.map(r => keys.map(k => `"${String(r[k] ?? '').replace(/"/g, '""')}"`).join(','))].join('\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = `smart-scout-${type}.csv`;
            a.click();
        },
    };
}
</script>
@endpush
@endsection
