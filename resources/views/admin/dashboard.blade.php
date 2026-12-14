@extends('layouts.app')

@section('title', 'Admin Kwarcab - Smart Scout Kwarcab Kabupaten Bogor')

@push('styles')
<style>
    html { scroll-behavior: auto !important; }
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
    .wilayah-scroll {
        scrollbar-width: thin;
        scrollbar-color: rgba(245, 196, 81, 0.4) rgba(23, 17, 12, 0.7);
    }
    .wilayah-scroll::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .wilayah-scroll::-webkit-scrollbar-track {
        background: rgba(23, 17, 12, 0.7);
        border-radius: 9999px;
    }
    .wilayah-scroll::-webkit-scrollbar-thumb {
        background: rgba(181, 147, 111, 0.45);
        border-radius: 9999px;
    }
    .wilayah-scroll::-webkit-scrollbar-thumb:hover {
        background: rgba(245, 196, 81, 0.75);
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
            kwartirProfileBase: {{ \Illuminate\Support\Js::from(url('/portal/kwartir')) }},
            instansiProfileBase: {{ \Illuminate\Support\Js::from(url('/portal/api/satudata/instansi')) }},
            mediaBase: {{ \Illuminate\Support\Js::from(rtrim(asset(''), '/')) }},
            dynamicMediaBase: {{ \Illuminate\Support\Js::from('/media') }},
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
            <section x-show="activeTab === 'informasi'" x-cloak class="space-y-6">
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

                    <!-- Banner: DATA PER WILAYAH DAN KWARRAN + Toggle Filter -->
                    <div class="rounded-xl bg-[#241A12] border border-amber-500/30 py-2.5 px-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-amberScout-400">
                            DATA PER WILAYAH DAN KWARRAN
                        </span>
                        <div class="no-print inline-flex items-center gap-1 p-1 rounded-xl bg-[#17110C] border border-white/10 self-start sm:self-auto" role="group" aria-label="Filter status gudep per wilayah">
                            <button
                                type="button"
                                @click="wilayahStatusFilter = 'aktif'"
                                :aria-pressed="wilayahStatusFilter === 'aktif'"
                                :class="wilayahStatusFilter === 'aktif' ? 'bg-emerald-500 text-scout-950 font-extrabold shadow-sm' : 'text-scout-300 hover:text-white font-semibold'"
                                class="px-3 py-1 rounded-lg text-[11px] transition-colors"
                            >Aktif</button>
                            <button
                                type="button"
                                @click="wilayahStatusFilter = 'tidak_aktif'"
                                :aria-pressed="wilayahStatusFilter === 'tidak_aktif'"
                                :class="wilayahStatusFilter === 'tidak_aktif' ? 'bg-rose-500 text-white font-extrabold shadow-sm' : 'text-scout-300 hover:text-white font-semibold'"
                                class="px-3 py-1 rounded-lg text-[11px] transition-colors"
                            >Tidak aktif</button>
                        </div>
                    </div>

                    <!-- Wilayah #1 - #4 Cards (2 Independent Columns Desktop -> Zero Empty Gap, 1 Column Mobile) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-start">
                        <template x-for="colIdx in [0, 1]" :key="colIdx">
                            <div class="flex flex-col gap-4">
                                <template x-for="wil in (summary.wilayah_groups || []).filter((_, i) => i % 2 === colIdx)" :key="wil.id_panduwil">
                                    <div class="flex flex-col rounded-2xl border border-white/10 bg-[#241A12] overflow-hidden shadow-lg">
                                <!-- Card Header (Clickable Accordion) + Combined Progress Bar -->
                                <button
                                    type="button"
                                    @click="toggleWilayah(wil.id_panduwil)"
                                    :aria-expanded="isWilayahOpen(wil.id_panduwil)"
                                    class="w-full text-left px-4 py-3.5 bg-[#2B1F16] hover:bg-[#35261B] border-b border-white/10 space-y-2.5 transition-colors"
                                >
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-2">
                                            <svg
                                                class="w-3.5 h-3.5 text-amberScout-400 transition-transform duration-300 ease-in-out shrink-0"
                                                :class="isWilayahOpen(wil.id_panduwil) ? 'rotate-0' : '-rotate-90'"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                                aria-hidden="true"
                                            >
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                            </svg>
                                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-amberScout-400" x-text="wil.label"></h3>
                                        </span>
                                        <span class="text-[11px] font-bold text-scout-200 tabular-nums" x-text="wilayahHeaderSummary(wil)"></span>
                                    </div>
                                    <div class="h-2 rounded-full bg-[#17110C] overflow-hidden flex" :title="`Aktif: ${formatNum(wil.gudep_aktif)} · Tidak Aktif: ${formatNum(wil.gudep_tidak_aktif)}`">
                                        <div
                                            class="h-full transition-all duration-300"
                                            :class="progressBarColorClass(wil.gudep_aktif_pct)"
                                            :style="`width: ${wil.gudep_total > 0 ? Math.max(2, wilayahHeaderBarPct(wil)) : 0}%`"
                                        ></div>
                                    </div>
                                </button>

                                <!-- Card Body: Smooth CSS Grid Accordion + Semantic Table -->
                                <div
                                    class="grid transition-[grid-template-rows,opacity] duration-300 ease-in-out"
                                    :class="isWilayahOpen(wil.id_panduwil) ? 'grid-rows-[1fr] opacity-100 flex-1' : 'grid-rows-[0fr] opacity-0'"
                                >
                                    <div class="overflow-hidden min-h-0 flex flex-col">
                                        <div class="flex-1 overflow-x-auto wilayah-scroll bg-[#17110C]/60">
                                    <table class="w-full h-full text-xs border-collapse">
                                        <thead class="sticky top-0 z-10 bg-[#1B140E] border-b border-white/10 text-[10px] font-extrabold uppercase tracking-wider text-amberScout-300">
                                            <tr>
                                                <th scope="col" class="px-3 py-2.5 text-left">
                                                    <button type="button" @click="toggleWilayahSort('name')" class="inline-flex items-center gap-1 hover:text-white uppercase">
                                                        <span>KWARRAN</span>
                                                        <span class="text-[9px]" x-text="wilayahSortIndicator('name')"></span>
                                                    </button>
                                                </th>
                                                <th scope="col" class="px-3 py-2.5 text-left">
                                                    <button type="button" @click="toggleWilayahSort('gudep')" class="inline-flex items-center gap-1 hover:text-white uppercase whitespace-nowrap">
                                                        <span x-text="wilayahStatusFilter === 'tidak_aktif' ? 'GUDEP TDK AKTIF' : 'GUDEP AKTIF'"></span>
                                                        <span class="text-[9px]" x-text="wilayahSortIndicator('gudep')"></span>
                                                    </button>
                                                </th>
                                                <th scope="col" class="hidden md:table-cell px-2.5 py-2.5 text-right">
                                                    <button type="button" @click="toggleWilayahSort('anggota')" class="inline-flex items-center justify-end gap-1 hover:text-white uppercase">
                                                        <span>ANGGOTA</span>
                                                        <span class="text-[9px]" x-text="wilayahSortIndicator('anggota')"></span>
                                                    </button>
                                                </th>
                                                <th scope="col" class="hidden md:table-cell px-2.5 py-2.5 text-right">
                                                    <button type="button" @click="toggleWilayahSort('angmuda')" class="inline-flex items-center justify-end gap-1 hover:text-white uppercase">
                                                        <span>ANGMUDA</span>
                                                        <span class="text-[9px]" x-text="wilayahSortIndicator('angmuda')"></span>
                                                    </button>
                                                </th>
                                                <th scope="col" class="hidden md:table-cell px-2.5 py-2.5 text-right">
                                                    <button type="button" @click="toggleWilayahSort('angwasa')" class="inline-flex items-center justify-end gap-1 hover:text-white uppercase">
                                                        <span>ANGWASA</span>
                                                        <span class="text-[9px]" x-text="wilayahSortIndicator('angwasa')"></span>
                                                    </button>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-white/[0.07]">
                                            <template x-for="kw in sortedKwarrans(wil)" :key="kw.id_instansi">
                                                <tr class="hover:bg-white/[0.04] transition-colors">
                                                    <th scope="row" class="px-3 py-2 text-left font-bold text-white align-top">
                                                        <div class="flex items-center justify-between gap-1.5">
                                                            <button
                                                                type="button"
                                                                @click="jumpToKwarranGudeps(kw.id_instansi, wil.id_panduwil)"
                                                                class="text-left font-bold text-white hover:text-amberScout-400 underline-offset-2 hover:underline transition-colors"
                                                                x-text="kw.name_instansi"
                                                            ></button>
                                                            <button
                                                                type="button"
                                                                @click="toggleMobileKwarranRow(kw.id_instansi)"
                                                                :aria-expanded="isMobileKwarranExpanded(kw.id_instansi)"
                                                                aria-label="Tampilkan rincian anggota"
                                                                class="md:hidden px-1.5 py-0.5 rounded bg-white/[0.06] border border-white/10 text-[10px] text-scout-300 shrink-0"
                                                                x-text="isMobileKwarranExpanded(kw.id_instansi) ? '▲' : '▼'"
                                                            ></button>
                                                        </div>
                                                        <div x-show="isMobileKwarranExpanded(kw.id_instansi)" x-cloak class="md:hidden mt-2 pt-2 border-t border-white/10 grid grid-cols-3 gap-2 text-[11px] font-normal">
                                                            <div>
                                                                <span class="text-scout-400 block text-[10px]">Anggota</span>
                                                                <span class="tabular-nums" :class="Number(kw.total_anggota) > 0 ? 'text-white font-semibold' : 'text-scout-500/60'" x-text="formatNum(kw.total_anggota)"></span>
                                                            </div>
                                                            <div>
                                                                <span class="text-scout-400 block text-[10px]">Angmuda</span>
                                                                <span class="tabular-nums" :class="Number(kw.angmuda) > 0 ? 'text-white font-semibold' : 'text-scout-500/60'" x-text="formatNum(kw.angmuda)"></span>
                                                            </div>
                                                            <div>
                                                                <span class="text-scout-400 block text-[10px]">Angwasa</span>
                                                                <span class="tabular-nums" :class="Number(kw.angwasa) > 0 ? 'text-white font-semibold' : 'text-scout-500/60'" x-text="formatNum(kw.angwasa)"></span>
                                                            </div>
                                                        </div>
                                                    </th>
                                                    <td class="px-3 py-2 align-top">
                                                        <div class="min-w-[118px] space-y-1">
                                                            <div class="flex items-center justify-between gap-2 text-[11px] tabular-nums">
                                                                <span :class="kwGudepDisplayCount(kw) > 0 ? 'text-white font-semibold' : 'text-scout-500/60'" x-text="`${formatNum(kwGudepDisplayCount(kw))}/${formatNum(kw.total_gudep)}`"></span>
                                                                <span class="font-mono text-[10px] font-bold text-scout-200" x-text="`${kwGudepDisplayPct(kw)}%`"></span>
                                                            </div>
                                                            <div class="h-1.5 rounded-full bg-[#241A12] overflow-hidden">
                                                                <div
                                                                    class="h-full rounded-full transition-all duration-300"
                                                                    :class="progressBarColorClass(kwGudepBarColorPct(kw))"
                                                                    :style="`width: ${kwGudepDisplayPct(kw) > 0 ? Math.max(3, kwGudepDisplayPct(kw)) : 0}%`"
                                                                ></div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="hidden md:table-cell px-2.5 py-2 text-right tabular-nums align-top" :class="Number(kw.total_anggota) > 0 ? 'text-white font-semibold' : 'text-scout-500/60'" x-text="formatNum(kw.total_anggota)"></td>
                                                    <td class="hidden md:table-cell px-2.5 py-2 text-right tabular-nums align-top" :class="Number(kw.angmuda) > 0 ? 'text-white font-semibold' : 'text-scout-500/60'" x-text="formatNum(kw.angmuda)"></td>
                                                    <td class="hidden md:table-cell px-2.5 py-2 text-right tabular-nums align-top" :class="Number(kw.angwasa) > 0 ? 'text-white font-semibold' : 'text-scout-500/60'" x-text="formatNum(kw.angwasa)"></td>
                                                </tr>
                                            </template>
                                            <template x-if="sortedKwarrans(wil).length === 0">
                                                <tr>
                                                    <td colspan="5" class="px-3 py-4 text-center text-xs text-scout-400">Tidak ada Kwarran untuk filter ini.</td>
                                                </tr>
                                            </template>
                                        </tbody>
                                        <tfoot class="bg-[#241A12] border-t border-white/15 font-extrabold text-white">
                                            <tr>
                                                <th scope="row" class="px-3 py-2.5 text-left text-[11px] uppercase tracking-wider text-amberScout-400">TOTAL</th>
                                                <td class="px-3 py-2.5">
                                                    <div class="flex items-center justify-between gap-2 text-[11px] tabular-nums">
                                                        <span x-text="`${formatNum(wilayahTotals(wil).gudepCount)}/${formatNum(wilayahTotals(wil).gudepTotal)}`"></span>
                                                        <span class="font-mono text-[10px] text-amberScout-300" x-text="`${wilayahTotals(wil).gudepPct}%`"></span>
                                                    </div>
                                                </td>
                                                <td class="hidden md:table-cell px-2.5 py-2.5 text-right tabular-nums" :class="wilayahTotals(wil).anggota > 0 ? 'text-white' : 'text-scout-500/60'" x-text="formatNum(wilayahTotals(wil).anggota)"></td>
                                                <td class="hidden md:table-cell px-2.5 py-2.5 text-right tabular-nums" :class="wilayahTotals(wil).angmuda > 0 ? 'text-white' : 'text-scout-500/60'" x-text="formatNum(wilayahTotals(wil).angmuda)"></td>
                                                <td class="hidden md:table-cell px-2.5 py-2.5 text-right tabular-nums" :class="wilayahTotals(wil).angwasa > 0 ? 'text-white' : 'text-scout-500/60'" x-text="formatNum(wilayahTotals(wil).angwasa)"></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                        </div>
                                    </div>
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
                <div x-show="!kwartirProfile" class="rounded-2xl bg-[#1E1610] border border-white/10 p-5 sm:p-6 space-y-4">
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
                                        <td class="px-3 py-2.5">
                                            <button type="button" @click="openKwartirProfile(row.id_instansi)" class="font-bold text-amberScout-300 hover:text-amberScout-200 hover:underline transition-colors text-left" x-text="row.name_instansi"></button>
                                        </td>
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

                <!-- PROFIL KWARTIR (Tampil saat nama kwartir diklik) -->
                <div x-show="kwartirProfile" x-cloak class="space-y-5">
                    <div class="rounded-2xl bg-[#1E1610] border border-white/10 p-5 sm:p-6 space-y-5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-4">
                            <div>
                                <h2 class="text-xl font-extrabold text-white tracking-tight">PROFIL KWARTIR</h2>
                                <p class="text-xs font-bold uppercase tracking-wider text-amberScout-400" x-text="kwartirProfile?.instansi?.name_instansi || '-'"></p>
                            </div>
                            <button type="button" @click="kwartirProfile = null" class="px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/15 text-xs font-bold text-scout-200 inline-flex items-center gap-1.5 self-start sm:self-auto">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                <span>Kembali ke Data Kwartir</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
                            <!-- Left Column: Foto + Detail Identitas + Sosmed -->
                            <div class="xl:col-span-4 rounded-2xl bg-[#241A12] border border-white/10 p-4 space-y-4 text-xs">
                                <div class="rounded-xl bg-[#17110C] border border-white/10 overflow-hidden flex items-center justify-center p-2">
                                    <template x-if="kwartirProfile?.instansi?.foto && kwartirProfile.instansi.foto !== '-'">
                                        <img :src="resolveMediaUrl(kwartirProfile.instansi.foto)" :alt="kwartirProfile.instansi?.name_instansi || 'Foto Kwartir'" class="w-full h-44 object-cover rounded-lg">
                                    </template>
                                    <template x-if="!kwartirProfile?.instansi?.foto || kwartirProfile.instansi.foto === '-'">
                                        <img src="{{ asset('images/logo-smart-scout.png') }}" alt="Smart Scout" class="h-32 w-auto object-contain py-2">
                                    </template>
                                </div>

                                <dl class="divide-y divide-white/10">
                                    <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Nomor SK</dt><dd class="text-white font-bold text-right" x-text="kwartirProfile?.instansi?.no_sk || '-'"></dd></div>
                                    <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Tanggal SK</dt><dd class="text-white font-bold font-mono text-right" x-text="kwartirProfile?.instansi?.tgl_sk ? String(kwartirProfile.instansi.tgl_sk).slice(0, 10) : '-'"></dd></div>
                                    <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Masa Bakti</dt><dd class="text-white font-bold font-mono" x-text="`${kwartirProfile?.instansi?.masabakti_start || 2025} - ${kwartirProfile?.instansi?.masabakti_end || 2030}`"></dd></div>
                                    <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Status</dt><dd class="font-bold" :class="kwartirProfile?.instansi?.status_aktif === 'AKTIF' ? 'text-emerald-400' : 'text-rose-400'" x-text="kwartirProfile?.instansi?.status_aktif || 'AKTIF'"></dd></div>
                                    <div class="py-2 space-y-0.5"><dt class="text-scout-400 font-semibold">Alamat</dt><dd class="text-scout-200 leading-relaxed" x-text="kwartirProfile?.instansi?.addr_instansi || '-'"></dd></div>
                                    <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Kecamatan</dt><dd class="text-scout-200 font-semibold text-right" x-text="kwartirProfile?.instansi?.kecamatan || '-'"></dd></div>
                                    <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Telp.</dt><dd class="text-white font-mono text-right" x-text="kwartirProfile?.instansi?.telp_instansi || '-'"></dd></div>
                                    <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Email</dt><dd class="text-scout-200 break-all text-right" x-text="kwartirProfile?.instansi?.mail_instansi || '-'"></dd></div>
                                </dl>

                                <!-- Social Media Icons -->
                                <div class="pt-1 flex flex-wrap items-center gap-2">
                                    <!-- Facebook -->
                                    <a :href="formatSocialUrl(kwartirProfile?.instansi?.media_fb, 'fb') || '#'" :target="formatSocialUrl(kwartirProfile?.instansi?.media_fb, 'fb') ? '_blank' : '_self'" @click="if (!formatSocialUrl(kwartirProfile?.instansi?.media_fb, 'fb')) $event.preventDefault()" class="w-8 h-8 rounded-lg inline-flex items-center justify-center bg-[#1877F2] text-white shadow-md shadow-[#1877F2]/35 hover:brightness-110 transition-all" title="Facebook">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.9.3-1.5 1.6-1.5h1.7V4.9c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3V11H7.5v3h2.6v8h3.4z"/></svg>
                                    </a>
                                    <!-- Instagram -->
                                    <a :href="formatSocialUrl(kwartirProfile?.instansi?.media_ig, 'ig') || '#'" :target="formatSocialUrl(kwartirProfile?.instansi?.media_ig, 'ig') ? '_blank' : '_self'" @click="if (!formatSocialUrl(kwartirProfile?.instansi?.media_ig, 'ig')) $event.preventDefault()" class="w-8 h-8 rounded-lg inline-flex items-center justify-center bg-gradient-to-tr from-[#F58529] via-[#DD2A7B] to-[#8134AF] text-white shadow-md shadow-[#DD2A7B]/35 hover:brightness-110 transition-all" title="Instagram">
                                        <svg class="w-4 h-4 fill-none stroke-current" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" class="fill-current stroke-none"/></svg>
                                    </a>
                                    <!-- YouTube -->
                                    <a :href="formatSocialUrl(kwartirProfile?.instansi?.media_yt, 'yt') || '#'" :target="formatSocialUrl(kwartirProfile?.instansi?.media_yt, 'yt') ? '_blank' : '_self'" @click="if (!formatSocialUrl(kwartirProfile?.instansi?.media_yt, 'yt')) $event.preventDefault()" class="w-8 h-8 rounded-lg inline-flex items-center justify-center bg-[#FF0000] text-white shadow-md shadow-[#FF0000]/35 hover:brightness-110 transition-all" title="YouTube">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4a2.5 2.5 0 0 0-1.8 1.8C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8zM10 15V9l5.2 3-5.2 3z"/></svg>
                                    </a>
                                    <!-- X / Twitter -->
                                    <a :href="formatSocialUrl(kwartirProfile?.instansi?.media_x, 'x') || '#'" :target="formatSocialUrl(kwartirProfile?.instansi?.media_x, 'x') ? '_blank' : '_self'" @click="if (!formatSocialUrl(kwartirProfile?.instansi?.media_x, 'x')) $event.preventDefault()" class="w-8 h-8 rounded-lg inline-flex items-center justify-center bg-[#1DA1F2] text-white shadow-md shadow-[#1DA1F2]/35 hover:brightness-110 transition-all" title="X / Twitter">
                                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                    </a>
                                    <!-- TikTok -->
                                    <a :href="formatSocialUrl(kwartirProfile?.instansi?.media_tiktok, 'tiktok') || '#'" :target="formatSocialUrl(kwartirProfile?.instansi?.media_tiktok, 'tiktok') ? '_blank' : '_self'" @click="if (!formatSocialUrl(kwartirProfile?.instansi?.media_tiktok, 'tiktok')) $event.preventDefault()" class="w-8 h-8 rounded-lg inline-flex items-center justify-center bg-[#010101] border border-cyan-400/50 text-white shadow-md shadow-cyan-400/25 hover:brightness-125 transition-all" title="TikTok">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.27 6.27 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.73a8.19 8.19 0 0 0 4.77 1.52V6.81a4.84 4.84 0 0 1-1.01-.12z"/></svg>
                                    </a>
                                </div>
                            </div>

                            <!-- Right Column: Pimpinan & Pengurus + Anggota -->
                            <div class="xl:col-span-8 space-y-5">
                                <!-- PIMPINAN & PENGURUS -->
                                <div class="rounded-2xl bg-[#241A12] border border-white/10 overflow-hidden">
                                    <div class="bg-[#2B1F16] border-b border-white/10 py-3 px-5 text-center text-xs font-extrabold uppercase tracking-wider text-amberScout-400" x-text="kwartirProfile?.is_kwarcab ? 'PIMPINAN & PENGURUS KWARCAB' : 'PIMPINAN & PENGURUS KWARRAN'"></div>
                                    <div class="p-4 sm:p-5 grid grid-cols-2 sm:grid-cols-3 gap-3.5 max-h-[360px] overflow-y-auto wilayah-scroll">
                                        <template x-for="p in (kwartirProfile?.pengurus || [])" :key="p.id_kwartirsdm">
                                            <div class="rounded-xl bg-[#17110C] border border-white/10 p-3 flex flex-col items-center text-center space-y-2">
                                                <div class="w-16 h-20 rounded-xl overflow-hidden bg-[#241A12] border border-white/15 flex items-center justify-center">
                                                    <template x-if="resolveKwartirLeaderPhoto(p)">
                                                        <img :src="resolveKwartirLeaderPhoto(p)" :alt="p.nama" class="w-full h-full object-cover object-top">
                                                    </template>
                                                    <template x-if="!resolveKwartirLeaderPhoto(p)">
                                                        <svg class="w-10 h-10 text-scout-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                                                    </template>
                                                </div>
                                                <div>
                                                    <div class="text-xs font-bold text-white leading-snug" x-text="p.nama"></div>
                                                    <div class="text-[10px] font-semibold text-amberScout-400 uppercase mt-0.5" x-text="p.jabatan || 'PENGURUS'"></div>
                                                </div>
                                            </div>
                                        </template>
                                        <template x-if="(kwartirProfile?.pengurus || []).length === 0">
                                            <div class="col-span-full text-center text-xs text-scout-400 py-8">Belum ada data pengurus tercatat.</div>
                                        </template>
                                    </div>
                                </div>

                                <!-- ANGGOTA -->
                                <div class="rounded-2xl bg-[#241A12] border border-white/10 overflow-hidden">
                                    <div class="bg-[#2B1F16] border-b border-white/10 py-2.5 px-4 text-center text-xs font-extrabold uppercase tracking-wider text-amberScout-400">
                                        ANGGOTA
                                    </div>
                                    <div class="p-4 sm:p-5 space-y-5">
                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                            <div class="rounded-xl bg-[#17110C] border border-white/10 p-3.5">
                                                <div class="text-2xl font-extrabold text-white tabular-nums" x-text="formatNum(kwartirProfile?.anggota_stats?.total)"></div>
                                                <div class="text-[11px] text-scout-400 font-semibold">Jumlah Anggota</div>
                                            </div>
                                            <div class="rounded-xl bg-[#17110C] border border-white/10 p-3.5">
                                                <div class="text-2xl font-extrabold text-emerald-400 tabular-nums" x-text="formatNum(kwartirProfile?.anggota_stats?.aktif)"></div>
                                                <div class="text-[11px] text-scout-300 font-semibold">Anggota Aktif</div>
                                            </div>
                                            <div class="rounded-xl bg-[#17110C] border border-white/10 p-3.5">
                                                <div class="text-2xl font-extrabold text-scout-300 tabular-nums" x-text="formatNum(kwartirProfile?.anggota_stats?.tidak_aktif)"></div>
                                                <div class="text-[11px] text-scout-400 font-semibold">Anggota Tidak Aktif</div>
                                            </div>
                                        </div>

                                        <!-- ANGGOTA MUDA -->
                                        <div class="space-y-2.5 pt-2 border-t border-white/10">
                                            <div class="flex items-center justify-between text-[11px] font-extrabold uppercase tracking-wider">
                                                <span class="text-sky-400">PUTRA</span>
                                                <span class="text-amberScout-400">ANGGOTA MUDA</span>
                                                <span class="text-rose-400">PUTRI</span>
                                            </div>
                                            <template x-for="r in (kwartirProfile?.anggota_stats?.muda?.rows || [])" :key="r.label">
                                                <div class="grid grid-cols-12 items-center gap-2 text-xs">
                                                    <div class="col-span-3 text-right font-mono text-[11px] text-scout-200 tabular-nums" x-text="`${formatNum(r.putra)} (${r.putra_pct}%)`"></div>
                                                    <div class="col-span-2 flex justify-end"><div class="w-full h-2.5 bg-[#17110C] rounded-l-full overflow-hidden flex justify-end"><div class="h-full bg-sky-500 rounded-l-full" :style="`width: ${r.putra_pct}%`"></div></div></div>
                                                    <div class="col-span-2 text-center font-bold text-white text-[11px]" x-text="r.label"></div>
                                                    <div class="col-span-2"><div class="w-full h-2.5 bg-[#17110C] rounded-r-full overflow-hidden"><div class="h-full bg-rose-500 rounded-r-full" :style="`width: ${r.putri_pct}%`"></div></div></div>
                                                    <div class="col-span-3 font-mono text-[11px] text-scout-200 tabular-nums" x-text="`${formatNum(r.putri)} (${r.putri_pct}%)`"></div>
                                                </div>
                                            </template>
                                        </div>

                                        <!-- ANGGOTA DEWASA -->
                                        <div class="space-y-2.5 pt-3 border-t border-white/10">
                                            <div class="flex items-center justify-between text-[11px] font-extrabold uppercase tracking-wider">
                                                <span class="text-sky-400">PUTRA</span>
                                                <span class="text-amberScout-400">ANGGOTA DEWASA</span>
                                                <span class="text-rose-400">PUTRI</span>
                                            </div>
                                            <template x-for="r in (kwartirProfile?.anggota_stats?.dewasa?.rows || [])" :key="r.label">
                                                <div class="grid grid-cols-12 items-center gap-2 text-xs">
                                                    <div class="col-span-3 text-right font-mono text-[11px] text-scout-200 tabular-nums" x-text="`${formatNum(r.putra)} (${r.putra_pct}%)`"></div>
                                                    <div class="col-span-2 flex justify-end"><div class="w-full h-2.5 bg-[#17110C] rounded-l-full overflow-hidden flex justify-end"><div class="h-full bg-sky-500 rounded-l-full" :style="`width: ${r.putra_pct}%`"></div></div></div>
                                                    <div class="col-span-2 text-center font-bold text-white text-[11px]" x-text="r.label"></div>
                                                    <div class="col-span-2"><div class="w-full h-2.5 bg-[#17110C] rounded-r-full overflow-hidden"><div class="h-full bg-rose-500 rounded-r-full" :style="`width: ${r.putri_pct}%`"></div></div></div>
                                                    <div class="col-span-3 font-mono text-[11px] text-scout-200 tabular-nums" x-text="`${formatNum(r.putri)} (${r.putri_pct}%)`"></div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
                        <button type="button" :disabled="Number(pengurusKwartirMeta.current_page) <= 1" @click="loadPengurusKwartir(Number(pengurusKwartirMeta.current_page) - 1)" class="px-3 py-1.5 rounded-xl bg-[#241A12] border border-white/10 text-xs font-bold text-scout-200 disabled:opacity-40">Previous</button>
                        <div class="inline-flex items-center gap-1.5 text-xs font-bold text-scout-300">
                            <span>Hal</span>
                            <input type="number" min="1" :max="Math.max(1, Number(pengurusKwartirMeta.last_page || 1))" :value="pengurusKwartirMeta.current_page" @keydown.enter.prevent="jumpToPage(pengurusKwartirMeta, (p) => loadPengurusKwartir(p), $event.target.value); $event.target.blur()" @change="jumpToPage(pengurusKwartirMeta, (p) => loadPengurusKwartir(p), $event.target.value)" aria-label="Nomor halaman pengurus kwartir" class="w-14 px-2 py-1 rounded-lg bg-[#17110C] border border-white/15 text-center font-mono text-white focus:border-amberScout-400 focus:outline-none">
                            <span x-text="`/ ${pengurusKwartirMeta.last_page}`"></span>
                        </div>
                        <button type="button" :disabled="Number(pengurusKwartirMeta.current_page) >= Number(pengurusKwartirMeta.last_page)" @click="loadPengurusKwartir(Number(pengurusKwartirMeta.current_page) + 1)" class="px-3 py-1.5 rounded-xl bg-[#241A12] border border-white/10 text-xs font-bold text-scout-200 disabled:opacity-40">Next</button>
                    </div>
                </div>
            </section>

            <!-- ==================== TAB 4: DATABASE GUDEP (1 SMART CLUSTER MAP + DRILL-DOWN) ==================== -->
            <section x-show="activeTab === 'database_gudep'" x-cloak class="space-y-5">
                <div class="rounded-2xl bg-[#1E1610] border border-white/10 p-5 sm:p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-white/10 pb-4">
                        <div class="flex flex-col items-start gap-2.5">
                            <button
                                type="button"
                                x-show="cameFromInformasi"
                                x-cloak
                                @click="backToInformasi()"
                                class="no-print px-3 py-1.5 rounded-xl bg-[#241A12] hover:bg-white/10 border border-amber-500/40 text-amberScout-300 hover:text-amberScout-200 text-xs font-extrabold inline-flex items-center gap-1.5 transition-colors"
                            >
                                <span>&larr;</span>
                                <span>Kembali</span>
                            </button>
                            <div>
                                <h2 class="text-lg font-extrabold text-white">DATA GUDEP</h2>
                                <p class="text-xs italic text-amberScout-400">KWARTIR CABANG KABUPATEN BOGOR</p>
                            </div>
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
                        <button type="button" :disabled="Number(gudepMeta.current_page) <= 1" @click="loadGudeps(Number(gudepMeta.current_page) - 1)" class="px-3 py-1.5 rounded-xl bg-[#241A12] border border-white/10 text-xs font-bold text-scout-200 disabled:opacity-40">Previous</button>
                        <div class="inline-flex items-center gap-1.5 text-xs font-bold text-scout-300">
                            <span>Hal</span>
                            <input type="number" min="1" :max="Math.max(1, Number(gudepMeta.last_page || 1))" :value="gudepMeta.current_page" @keydown.enter.prevent="jumpToPage(gudepMeta, (p) => loadGudeps(p), $event.target.value); $event.target.blur()" @change="jumpToPage(gudepMeta, (p) => loadGudeps(p), $event.target.value)" aria-label="Nomor halaman gudep" class="w-14 px-2 py-1 rounded-lg bg-[#17110C] border border-white/15 text-center font-mono text-white focus:border-amberScout-400 focus:outline-none">
                            <span x-text="`/ ${gudepMeta.last_page}`"></span>
                        </div>
                        <button type="button" :disabled="Number(gudepMeta.current_page) >= Number(gudepMeta.last_page)" @click="loadGudeps(Number(gudepMeta.current_page) + 1)" class="px-3 py-1.5 rounded-xl bg-[#241A12] border border-white/10 text-xs font-bold text-scout-200 disabled:opacity-40">Next</button>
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
                            <button type="button" @click="openPengurusGudepModal()" class="px-3.5 py-1.5 rounded-xl bg-amberScout-400 hover:bg-amberScout-200 text-xs font-extrabold text-scout-950">+ Tambah</button>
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
                                            <div class="inline-flex gap-1.5">
                                                <button type="button" @click="openPengurusGudepModal(row)" class="px-2.5 py-1 rounded-lg bg-sky-500/20 hover:bg-sky-500/30 border border-sky-500/30 text-sky-200 text-[11px] font-bold">Update</button>
                                                <button type="button" @click="deleteRecord('pengurus-gudep', row.id_gudepsdm, row.nama)" class="px-2.5 py-1 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 border border-rose-500/30 text-rose-200 text-[11px] font-bold">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <button type="button" :disabled="Number(pengurusGudepMeta.current_page) <= 1" @click="loadPengurusGudep(Number(pengurusGudepMeta.current_page) - 1)" class="px-3 py-1.5 rounded-xl bg-[#241A12] border border-white/10 text-xs font-bold text-scout-200 disabled:opacity-40">Previous</button>
                        <div class="inline-flex items-center gap-1.5 text-xs font-bold text-scout-300">
                            <span>Hal</span>
                            <input type="number" min="1" :max="Math.max(1, Number(pengurusGudepMeta.last_page || 1))" :value="pengurusGudepMeta.current_page" @keydown.enter.prevent="jumpToPage(pengurusGudepMeta, (p) => loadPengurusGudep(p), $event.target.value); $event.target.blur()" @change="jumpToPage(pengurusGudepMeta, (p) => loadPengurusGudep(p), $event.target.value)" aria-label="Nomor halaman pengurus gudep" class="w-14 px-2 py-1 rounded-lg bg-[#17110C] border border-white/15 text-center font-mono text-white focus:border-amberScout-400 focus:outline-none">
                            <span x-text="`/ ${pengurusGudepMeta.last_page}`"></span>
                        </div>
                        <button type="button" :disabled="Number(pengurusGudepMeta.current_page) >= Number(pengurusGudepMeta.last_page)" @click="loadPengurusGudep(Number(pengurusGudepMeta.current_page) + 1)" class="px-3 py-1.5 rounded-xl bg-[#241A12] border border-white/10 text-xs font-bold text-scout-200 disabled:opacity-40">Next</button>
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
                            <button type="button" @click="downloadAnggotaTemplate()" class="px-3 py-1.5 rounded-xl bg-[#241A12] hover:bg-white/10 border border-emerald-500/35 text-xs font-bold text-emerald-300">Excel</button>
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
                        <button type="button" :disabled="Number(anggotaMeta.current_page) <= 1" @click="loadAnggota(Number(anggotaMeta.current_page) - 1)" class="px-3 py-1.5 rounded-xl bg-[#241A12] border border-white/10 text-xs font-bold text-scout-200 disabled:opacity-40">Previous</button>
                        <div class="inline-flex items-center gap-1.5 text-xs font-bold text-scout-300">
                            <span>Hal</span>
                            <input type="number" min="1" :max="Math.max(1, Number(anggotaMeta.last_page || 1))" :value="anggotaMeta.current_page" @keydown.enter.prevent="jumpToPage(anggotaMeta, (p) => loadAnggota(p), $event.target.value); $event.target.blur()" @change="jumpToPage(anggotaMeta, (p) => loadAnggota(p), $event.target.value)" aria-label="Nomor halaman anggota" class="w-14 px-2 py-1 rounded-lg bg-[#17110C] border border-white/15 text-center font-mono text-white focus:border-amberScout-400 focus:outline-none">
                            <span x-text="`/ ${anggotaMeta.last_page}`"></span>
                        </div>
                        <button type="button" :disabled="Number(anggotaMeta.current_page) >= Number(anggotaMeta.last_page)" @click="loadAnggota(Number(anggotaMeta.current_page) + 1)" class="px-3 py-1.5 rounded-xl bg-[#241A12] border border-white/10 text-xs font-bold text-scout-200 disabled:opacity-40">Next</button>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- ==================== MODAL CRUD KWARTIR ==================== -->
    <div x-show="modals.kwartir" x-cloak class="no-print fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-[#241A12] border border-white/15 text-scout-100 rounded-2xl max-w-2xl w-full p-5 space-y-4 shadow-2xl max-h-[92vh] overflow-y-auto wilayah-scroll" @click.outside="modals.kwartir = false">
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
                    <p class="text-[11px] italic text-scout-400">
                        Format File: bmp, png, jpg, jpeg, webp (maks. 2 MB)
                    </p>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t border-white/10">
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
                <div class="sm:col-span-2 relative" @click.outside="pengurusAnggotaDropdownOpen = false">
                    <label class="font-bold text-scout-300 block mb-1">Nama Pengurus *</label>
                    <input
                        type="text"
                        x-model="forms.pengurusKwartir.name_kwartirsdm"
                        @focus="pengurusAnggotaDropdownOpen = true; loadPengurusAnggotaOptions(forms.pengurusKwartir.name_kwartirsdm, 'kwartir', forms.pengurusKwartir.id_kwartirsdm)"
                        @input.debounce.300ms="forms.pengurusKwartir.id_anggota = ''; pengurusAnggotaDropdownOpen = true; loadPengurusAnggotaOptions(forms.pengurusKwartir.name_kwartirsdm, 'kwartir', forms.pengurusKwartir.id_kwartirsdm)"
                        placeholder="Ketik nama atau NIA Anggota Dewasa..."
                        autocomplete="off"
                        class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white placeholder-scout-400"
                    >
                    <div
                        x-show="pengurusAnggotaDropdownOpen"
                        x-cloak
                        class="absolute left-0 right-0 mt-1 max-h-52 overflow-y-auto wilayah-scroll rounded-xl bg-[#17110C] border border-white/15 shadow-2xl z-50 divide-y divide-white/10"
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
                    <p class="text-[11px] mt-1" :class="forms.pengurusKwartir.id_anggota ? 'text-emerald-400' : 'text-amberScout-400/90'" x-text="forms.pengurusKwartir.id_anggota ? 'Terhubung ke data Anggota terdaftar.' : 'Ketik lalu pilih nama dari dropdown Anggota terdaftar.'"></p>
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Nomor Anggota / NIA</label>
                    <input type="text" x-model="forms.pengurusKwartir.no_nia" readonly placeholder="-" class="w-full px-3 py-2 bg-[#17110C]/60 border border-white/10 rounded-xl text-scout-200 font-mono cursor-not-allowed">
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Urutan</label>
                    <input type="number" x-model="forms.pengurusKwartir.order_kwartirsdm" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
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

    <!-- ==================== MODAL CRUD GUDEP ==================== -->
    <div x-show="modals.gudep" x-cloak class="no-print fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-[#241A12] border border-white/15 text-scout-100 rounded-2xl max-w-2xl w-full p-5 space-y-4 shadow-2xl max-h-[92vh] overflow-y-auto wilayah-scroll" @click.outside="modals.gudep = false">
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
                    <p class="text-[11px] italic text-scout-400">
                        Format File: bmp, png, jpg, jpeg, webp (maks. 2 MB)
                    </p>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t border-white/10">
                <button type="button" @click="modals.gudep = false" class="px-4 py-2 rounded-xl border border-white/15 text-xs font-bold text-scout-300">Batal</button>
                <button type="button" @click="saveGudep()" class="px-4 py-2 rounded-xl bg-amberScout-400 text-scout-950 text-xs font-extrabold">Simpan</button>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL CRUD PENGURUS GUDEP ==================== -->
    <div x-show="modals.pengurusGudep" x-cloak class="no-print fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-[#241A12] border border-white/15 text-scout-100 rounded-2xl max-w-2xl w-full p-5 space-y-4 shadow-2xl max-h-[92vh] overflow-y-auto wilayah-scroll" @click.outside="modals.pengurusGudep = false">
            <div class="flex items-center justify-between border-b border-white/10 pb-3">
                <h3 class="text-base font-extrabold text-white" x-text="forms.pengurusGudep.id_gudepsdm ? 'Update Data Pengurus Gudep' : 'Tambah Data Pengurus Gudep'"></h3>
                <button type="button" @click="modals.pengurusGudep = false" class="text-scout-400 hover:text-white text-lg font-bold px-2">&times;</button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Nama Gudep *</label>
                    <select x-model="forms.pengurusGudep.id_gudep" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        @foreach(($gudepOptions ?? []) as $gd)
                            <option value="{{ $gd->id_gudep }}">{{ $gd->name_gudep }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="font-bold text-scout-300 block mb-1">Jabatan *</label>
                    <select x-model="forms.pengurusGudep.id_pandujab" class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
                        @foreach($jabatanOptions as $jab)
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
                        @focus="pengurusAnggotaDropdownOpen = true; loadPengurusAnggotaOptions(forms.pengurusGudep.name_gudepsdm, 'gudep', forms.pengurusGudep.id_gudepsdm)"
                        @input.debounce.300ms="forms.pengurusGudep.id_anggota = ''; pengurusAnggotaDropdownOpen = true; loadPengurusAnggotaOptions(forms.pengurusGudep.name_gudepsdm, 'gudep', forms.pengurusGudep.id_gudepsdm)"
                        placeholder="Ketik nama atau NIA Anggota Muda / Dewasa..."
                        autocomplete="off"
                        class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white placeholder-scout-400"
                    >
                    <div
                        x-show="pengurusAnggotaDropdownOpen"
                        x-cloak
                        class="absolute left-0 right-0 mt-1 max-h-52 overflow-y-auto wilayah-scroll rounded-xl bg-[#17110C] border border-white/15 shadow-2xl z-50 divide-y divide-white/10"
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
                                <label class="font-bold text-scout-300 block mb-1">Tingkat SKU *</label>
                                <select x-model="forms.anggota.id_pandusku" required class="w-full px-3 py-2 bg-[#17110C] border border-white/15 rounded-xl text-white">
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

            <div x-show="anggotaImportState.error" class="rounded-xl bg-rose-950/80 border border-rose-500/40 px-3 py-2.5 text-xs text-rose-200 space-y-1.5">
                <div class="font-bold" x-text="anggotaImportState.error"></div>
                <ul x-show="anggotaImportState.errors && anggotaImportState.errors.length" class="max-h-36 overflow-y-auto wilayah-scroll list-disc pl-4 space-y-1 text-[11px] text-rose-100">
                    <template x-for="(err, idx) in anggotaImportState.errors" :key="idx">
                        <li x-text="err"></li>
                    </template>
                </ul>
            </div>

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

    <!-- ==================== DRAWER RINCIAN GUDEP KWARRAN (KANAN) ==================== -->
    <div
        x-show="kwarranDrawer.open"
        x-cloak
        @keydown.escape.window="kwarranDrawer.open = false"
        class="no-print fixed inset-0 z-50 flex justify-end bg-black/65 backdrop-blur-sm"
        @click.self="kwarranDrawer.open = false"
        role="dialog"
        aria-modal="true"
        :aria-label="kwarranDrawer.kwarran ? `Daftar Gudep ${kwarranDrawer.kwarran.name_instansi}` : 'Daftar Gudep Kwarran'"
    >
        <div
            x-show="kwarranDrawer.open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="w-full max-w-xl h-full bg-[#1E1610] border-l border-white/15 shadow-2xl flex flex-col text-scout-100"
        >
            <div class="px-5 py-4 bg-[#2B1F16] border-b border-white/10 flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <div class="text-[10px] font-extrabold uppercase tracking-wider text-amberScout-400" x-text="kwarranDrawer.wilayahLabel"></div>
                    <h3 class="text-base font-extrabold text-white truncate mt-0.5" x-text="kwarranDrawer.kwarran?.name_instansi || ''"></h3>
                    <p class="text-[11px] text-scout-300 mt-0.5 tabular-nums" x-text="kwarranDrawer.kwarran ? `${formatNum(kwarranDrawer.kwarran.gudep_aktif)} Aktif · ${formatNum(kwarranDrawer.kwarran.gudep_tidak_aktif)} Tidak Aktif · Total ${formatNum(kwarranDrawer.kwarran.total_gudep)} Gudep` : ''"></p>
                </div>
                <button
                    type="button"
                    @click="kwarranDrawer.open = false"
                    aria-label="Tutup panel rincian Kwarran"
                    class="w-8 h-8 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-scout-300 hover:text-white flex items-center justify-center text-lg font-bold shrink-0"
                >&times;</button>
            </div>

            <div class="px-5 py-3 border-b border-white/10 bg-[#17110C]/70 flex flex-col sm:flex-row gap-2">
                <input
                    type="text"
                    x-model="kwarranDrawer.search"
                    placeholder="Cari nama gudep, pangkalan, desa..."
                    class="flex-1 px-3 py-1.5 rounded-xl bg-[#241A12] border border-white/15 text-xs text-white placeholder-scout-400"
                >
                <select x-model="kwarranDrawer.status" class="px-3 py-1.5 rounded-xl bg-[#241A12] border border-white/15 text-xs font-bold text-white">
                    <option value="all">Semua Status</option>
                    <option value="AKTIF">Aktif</option>
                    <option value="TIDAK AKTIF">Tidak Aktif</option>
                </select>
            </div>

            <div class="flex-1 overflow-y-auto wilayah-scroll p-4 space-y-2">
                <template x-if="kwarranDrawer.loading">
                    <div class="py-12 text-center text-xs text-scout-300">Memuat daftar Gugus Depan...</div>
                </template>
                <template x-if="!kwarranDrawer.loading && kwarranDrawer.error">
                    <div class="rounded-xl bg-rose-950/70 border border-rose-500/40 p-3.5 text-xs text-rose-200" x-text="kwarranDrawer.error"></div>
                </template>
                <template x-if="!kwarranDrawer.loading && !kwarranDrawer.error && filteredDrawerGudeps().length === 0">
                    <div class="py-12 text-center text-xs text-scout-400">Tidak ada Gugus Depan yang sesuai filter.</div>
                </template>
                <template x-for="(gd, idx) in filteredDrawerGudeps()" :key="gd.id_gudep">
                    <div class="rounded-xl bg-[#241A12] border border-white/10 px-3.5 py-2.5 flex items-start justify-between gap-3">
                        <div class="min-w-0 space-y-0.5">
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-mono text-scout-400" x-text="`#${idx + 1}`"></span>
                                <span class="text-xs font-bold text-white truncate" x-text="gd.name_gudep"></span>
                            </div>
                            <div class="text-[11px] text-scout-300 truncate" x-text="[gd.st_pangkalan, gd.jenjang, gd.str_desa].filter(Boolean).join(' · ') || '-'"></div>
                            <div class="text-[10px] font-mono text-scout-400" x-text="`PA: ${gd.no_gudep_pa || '0'} · PI: ${gd.no_gudep_pi || '0'}`"></div>
                        </div>
                        <span
                            class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-bold whitespace-nowrap shrink-0"
                            :class="gd.st_aktif === 'AKTIF' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-rose-500/15 text-rose-300 border border-rose-500/30'"
                            x-text="gd.st_aktif"
                        ></span>
                    </div>
                </template>
            </div>

            <div class="px-5 py-3.5 bg-[#17110C] border-t border-white/10 flex items-center justify-between gap-3">
                <span class="text-[11px] text-scout-400 tabular-nums" x-text="`Menampilkan ${formatNum(filteredDrawerGudeps().length)} Gudep`"></span>
                <button
                    type="button"
                    @click="if (kwarranDrawer.kwarran) { const kw = kwarranDrawer.kwarran; kwarranDrawer.open = false; jumpToKwarranGudeps(kw.id_instansi, kw.id_panduwil); }"
                    class="px-3.5 py-2 rounded-xl bg-amberScout-400 hover:bg-amberScout-200 text-scout-950 text-xs font-extrabold transition-colors"
                >
                    Kelola di Database Gudep &rarr;
                </button>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
function adminPortalApp(config) {
    const TAB_STORAGE_KEY = 'scout_admin_active_tab';
    const VALID_TABS = [
        'informasi',
        'database_kwartir',
        'pengurus_kwartir',
        'database_gudep',
        'pengurus_gudep',
        'anggota_muda',
        'anggota_dewasa',
    ];
    let initialTab = 'informasi';
    try {
        const storedTab = window.sessionStorage.getItem(TAB_STORAGE_KEY) || '';
        if (VALID_TABS.includes(storedTab)) {
            initialTab = storedTab;
        }
        if (window.location.hash) {
            window.history.replaceState(null, '', window.location.pathname + window.location.search);
        }
    } catch (e) {}

    return {
        activeTab: initialTab,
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
        cameFromInformasi: false,
        openWilayahIds: [1, 2, 3, 4],
        wilayahStatusFilter: 'aktif',
        wilayahSort: { col: 'name', dir: 'asc' },
        expandedMobileKwarranIds: [],
        kwarranDrawer: { open: false, kwarran: null, wilayahLabel: '', gudeps: [], loading: false, error: '', search: '', status: 'all' },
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

        wilayahHeaderSummary(wil) {
            const total = Number(wil.gudep_total || 0);
            const aktif = Number(wil.gudep_aktif || 0);
            const tidakAktif = Number(wil.gudep_tidak_aktif || 0);
            if (this.wilayahStatusFilter === 'tidak_aktif') {
                const pct = total > 0 ? Number(((tidakAktif / total) * 100).toFixed(1)) : 0;
                return `${wil.kwarran_count} KWARRAN · ${this.formatNum(total)} GUDEP · ${pct}% tidak aktif`;
            }
            const pct = total > 0 ? Number(((aktif / total) * 100).toFixed(1)) : 0;
            return `${wil.kwarran_count} KWARRAN · ${this.formatNum(total)} GUDEP · ${pct}% aktif`;
        },

        wilayahHeaderBarPct(wil) {
            const total = Number(wil.gudep_total || 0);
            if (total <= 0) return 0;
            if (this.wilayahStatusFilter === 'tidak_aktif') {
                return Number(((Number(wil.gudep_tidak_aktif || 0) / total) * 100).toFixed(1));
            }
            return Number(((Number(wil.gudep_aktif || 0) / total) * 100).toFixed(1));
        },

        progressBarColorClass(pctAktif) {
            const val = Number(pctAktif || 0);
            if (val > 75) return 'bg-emerald-500';
            if (val >= 40) return 'bg-amberScout-400';
            return 'bg-rose-500/80';
        },

        kwGudepDisplayCount(kw) {
            return this.wilayahStatusFilter === 'tidak_aktif'
                ? Number(kw.gudep_tidak_aktif || 0)
                : Number(kw.gudep_aktif || 0);
        },

        kwGudepDisplayPct(kw) {
            const total = Number(kw.total_gudep || 0);
            if (total <= 0) return 0;
            return Number(((this.kwGudepDisplayCount(kw) / total) * 100).toFixed(1));
        },

        kwGudepBarColorPct(kw) {
            const total = Number(kw.total_gudep || 0);
            if (total <= 0) return 0;
            return Number(((Number(kw.gudep_aktif || 0) / total) * 100).toFixed(1));
        },

        toggleWilayahSort(col) {
            if (this.wilayahSort.col === col) {
                this.wilayahSort.dir = this.wilayahSort.dir === 'asc' ? 'desc' : 'asc';
            } else {
                this.wilayahSort = { col, dir: col === 'name' ? 'asc' : 'desc' };
            }
        },

        wilayahSortIndicator(col) {
            if (this.wilayahSort.col !== col) return '↕';
            return this.wilayahSort.dir === 'asc' ? '▲' : '▼';
        },

        sortedKwarrans(wil) {
            const list = [...(wil.kwarrans || [])];
            const { col, dir } = this.wilayahSort;
            const factor = dir === 'asc' ? 1 : -1;

            list.sort((a, b) => {
                if (col === 'name') {
                    return String(a.name_instansi || '').localeCompare(String(b.name_instansi || '')) * factor;
                }
                const val = (item) => {
                    if (col === 'gudep') return this.kwGudepDisplayCount(item);
                    if (col === 'anggota') return Number(item.total_anggota || 0);
                    if (col === 'angmuda') return Number(item.angmuda || 0);
                    if (col === 'angwasa') return Number(item.angwasa || 0);
                    return 0;
                };
                return (val(a) - val(b)) * factor;
            });

            return list;
        },

        wilayahTotals(wil) {
            const rows = this.sortedKwarrans(wil);
            const gudepTotal = rows.reduce((acc, kw) => acc + Number(kw.total_gudep || 0), 0);
            const gudepCount = rows.reduce((acc, kw) => acc + this.kwGudepDisplayCount(kw), 0);
            const anggota = rows.reduce((acc, kw) => acc + Number(kw.total_anggota || 0), 0);
            const angmuda = rows.reduce((acc, kw) => acc + Number(kw.angmuda || 0), 0);
            const angwasa = rows.reduce((acc, kw) => acc + Number(kw.angwasa || 0), 0);
            const gudepPct = gudepTotal > 0 ? Number(((gudepCount / gudepTotal) * 100).toFixed(1)) : 0;

            return { gudepCount, gudepTotal, gudepPct, anggota, angmuda, angwasa };
        },

        isMobileKwarranExpanded(id) {
            return this.expandedMobileKwarranIds.includes(Number(id));
        },

        toggleMobileKwarranRow(id) {
            const numId = Number(id);
            if (this.expandedMobileKwarranIds.includes(numId)) {
                this.expandedMobileKwarranIds = this.expandedMobileKwarranIds.filter(x => x !== numId);
            } else {
                this.expandedMobileKwarranIds = [...this.expandedMobileKwarranIds, numId];
            }
        },

        async openKwarranDrawer(kw, wil) {
            this.kwarranDrawer = {
                open: true,
                kwarran: kw,
                wilayahLabel: wil.label || `WILAYAH #${kw.id_panduwil}`,
                gudeps: [],
                loading: true,
                error: '',
                search: '',
                status: this.wilayahStatusFilter === 'aktif' ? 'AKTIF' : (this.wilayahStatusFilter === 'tidak_aktif' ? 'TIDAK AKTIF' : 'all'),
            };
            try {
                const params = new URLSearchParams({
                    instansi_id: kw.id_instansi,
                    all: '1',
                });
                const res = await fetch(`${config.routes.gudeps}?${params}`);
                const json = await res.json();
                if (!res.ok || json.status !== 'success') {
                    this.kwarranDrawer.error = json.message || 'Gagal memuat daftar Gugus Depan.';
                } else {
                    this.kwarranDrawer.gudeps = json.data || [];
                }
            } catch (e) {
                this.kwarranDrawer.error = 'Terjadi kesalahan jaringan saat memuat data Gudep.';
            } finally {
                this.kwarranDrawer.loading = false;
            }
        },

        filteredDrawerGudeps() {
            const list = this.kwarranDrawer.gudeps || [];
            const term = String(this.kwarranDrawer.search || '').trim().toLowerCase();
            const status = this.kwarranDrawer.status;

            return list.filter((gd) => {
                if (status !== 'all' && String(gd.st_aktif || '').toUpperCase() !== status) {
                    return false;
                }
                if (term !== '') {
                    const haystack = [gd.name_gudep, gd.st_pangkalan, gd.str_desa, gd.jenjang].filter(Boolean).join(' ').toLowerCase();
                    if (!haystack.includes(term)) return false;
                }
                return true;
            });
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

        modals: { kwartir: false, pengurusKwartir: false, gudep: false, pengurusGudep: false, anggota: false, anggotaImport: false },
        forms: { kwartir: {}, pengurusKwartir: {}, gudep: {}, pengurusGudep: {}, anggota: {} },
        kwartirFoto: null,
        pengurusKwartirFoto: null,
        gudepFoto: null,
        pengurusGudepFoto: null,
        pengurusAnggotaOptions: [],
        pengurusAnggotaDropdownOpen: false,
        kwartirProfile: null,
        anggotaImportState: { file: null, loading: false, error: '', errors: [] },

        init() {
            fetch(config.routes.geojson).then(r => r.json()).then(d => { this.geoJsonData = d; }).catch(() => {});
            if (this.activeTab !== 'informasi') {
                this.$nextTick(() => this.switchTab(this.activeTab));
            }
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
            if (!VALID_TABS.includes(tabId)) {
                tabId = 'informasi';
            }
            if (tabId !== 'database_gudep') {
                this.cameFromInformasi = false;
            }
            this.activeTab = tabId;
            try {
                window.sessionStorage.setItem(TAB_STORAGE_KEY, tabId);
            } catch (e) {}
            if (tabId === 'database_kwartir') {
                this.kwartirProfile = null;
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
            this.cameFromInformasi = true;
            this.gudepFilter.wilayah_id = String(wilayahId);
            this.gudepFilter.instansi_id = String(instansiId);
            this.switchTab('database_gudep');
            this.$nextTick(() => {
                setTimeout(() => this.drillDownToKwarran(instansiId), 200);
            });
        },

        backToInformasi() {
            this.cameFromInformasi = false;
            this.switchTab('informasi');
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

        jumpToPage(meta, loaderFn, rawVal) {
            const last = Math.max(1, Number(meta?.last_page || 1));
            const parsed = parseInt(String(rawVal || '').trim(), 10);
            const target = Number.isNaN(parsed) ? Number(meta?.current_page || 1) : Math.min(last, Math.max(1, parsed));
            loaderFn(target);
        },

        async fetchPaginatedResource(key, url, onSuccess) {
            this._reqSeq = this._reqSeq || {};
            this._abortControllers = this._abortControllers || {};
            const seq = (this._reqSeq[key] = (this._reqSeq[key] || 0) + 1);
            if (this._abortControllers[key]) {
                this._abortControllers[key].abort();
            }
            const controller = new AbortController();
            this._abortControllers[key] = controller;

            try {
                const res = await fetch(url, { signal: controller.signal });
                const json = await res.json();
                if (seq !== this._reqSeq[key]) return;
                onSuccess(json);
            } catch (err) {
                if (err?.name !== 'AbortError') {
                    console.error(`Failed loading ${key}:`, err);
                }
            }
        },

        async loadGudeps(page = 1, loadAll = false) {
            const safePage = Math.max(1, Number(page) || 1);
            const params = new URLSearchParams({ ...this.gudepFilter, page: safePage, ...(loadAll ? { all: 1 } : {}) });
            await this.fetchPaginatedResource('gudeps', `${config.routes.gudeps}?${params}`, (json) => {
                this.gudeps = json.data || [];
                this.gudepMeta = json.meta || this.gudepMeta;
                if (Array.isArray(json.desa_options)) {
                    this.gudepDesaOptions = json.desa_options;
                }
            });
        },

        async loadPengurusKwartir(page = 1, loadAll = false) {
            const safePage = Math.max(1, Number(page) || 1);
            const params = new URLSearchParams({ ...this.pengurusKwartirFilter, page: safePage, ...(loadAll ? { all: 1 } : {}) });
            await this.fetchPaginatedResource('pengurusKwartir', `${config.routes.pengurusKwartir}?${params}`, (json) => {
                this.pengurusKwartir = json.data || [];
                this.pengurusKwartirMeta = json.meta || this.pengurusKwartirMeta;
            });
        },

        async loadPengurusGudep(page = 1, loadAll = false) {
            const safePage = Math.max(1, Number(page) || 1);
            const params = new URLSearchParams({ ...this.pengurusGudepFilter, page: safePage, ...(loadAll ? { all: 1 } : {}) });
            await this.fetchPaginatedResource('pengurusGudep', `${config.routes.pengurusGudep}?${params}`, (json) => {
                this.pengurusGudep = json.data || [];
                this.pengurusGudepMeta = json.meta || this.pengurusGudepMeta;
            });
        },

        async loadAnggota(page = 1, loadAll = false) {
            const safePage = Math.max(1, Number(page) || 1);
            const jenis = this.activeTab === 'anggota_dewasa' ? 'DEWASA' : 'MUDA';
            const params = new URLSearchParams({ ...this.anggotaFilter, jenis, page: safePage, ...(loadAll ? { all: 1 } : {}) });
            await this.fetchPaginatedResource('anggota', `${config.routes.anggota}?${params}`, (json) => {
                this.anggotaList = json.data || [];
                this.anggotaMeta = json.meta || this.anggotaMeta;
            });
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

        async openKwartirProfile(id) {
            try {
                const res = await fetch(`${config.routes.instansiProfileBase}/${id}`, {
                    headers: { 'Accept': 'application/json' },
                });
                const json = await res.json();
                if (!res.ok || json.status !== 'success') {
                    this.showToast(json.message || 'Gagal memuat profil kwartir.', 'error');
                    return;
                }
                this.kwartirProfile = json.data;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } catch (e) {
                this.showToast('Terjadi kesalahan jaringan saat memuat profil kwartir.', 'error');
            }
        },
        resolveMediaUrl(path) {
            const clean = String(path || '').replace(/^\/+/, '');
            if (!clean || clean === '-') return '';
            if (/^https?:\/\//i.test(clean)) return clean;
            return `${config.routes.dynamicMediaBase}/${clean}`;
        },
        resolveKwartirLeaderPhoto(p) {
            if (p?.foto && p.foto !== '-') {
                return this.resolveMediaUrl(p.foto);
            }
            const jab = String(p?.jabatan || '').toLowerCase();
            if (jab.includes('wakil') && jab.includes('mabicab')) return '{{ asset('images/leaders/waka_mabicab.png') }}';
            if (jab.includes('sekretaris') && jab.includes('mabicab')) return '{{ asset('images/leaders/sek_mabicab.png') }}';
            if (jab.includes('mabicab')) return '{{ asset('images/leaders/ka_mabicab.png') }}';
            if (jab.includes('lpk')) return '{{ asset('images/leaders/ka_lpk.png') }}';
            if (jab.includes('harian')) return '{{ asset('images/leaders/ka_harian.png') }}';
            if (jab.includes('ketua kwarcab')) return '{{ asset('images/leaders/ka_kwarcab.png') }}';
            return null;
        },
        formatSocialUrl(val, platform) {
            const raw = String(val || '').trim();
            if (!raw || raw === '-') {
                return null;
            }
            if (/^https?:\/\//i.test(raw)) {
                return raw;
            }
            const handle = raw.replace(/^@/, '');
            const bases = {
                fb: `https://facebook.com/${handle}`,
                ig: `https://instagram.com/${handle}`,
                yt: `https://youtube.com/${handle}`,
                x: `https://x.com/${handle}`,
                tiktok: `https://tiktok.com/@${handle}`,
            };
            return bases[platform] || null;
        },

        openKwartirModal(row = null) {
            this.forms.kwartir = row ? {
                ...row,
                media_fb: row.media_fb ?? '-',
                media_ig: row.media_ig ?? '-',
                media_yt: row.media_yt ?? '-',
                media_x: row.media_x ?? '-',
                media_tiktok: row.media_tiktok ?? '-',
                foto: row.foto ?? '',
            } : {
                id_instansi: null, name_instansi: '', cat_instansi: 'KWARRAN', id_panduwil: 1,
                addr_instansi: '', telp_instansi: '', mail_instansi: '', status_aktif: 'AKTIF', gps_lat: '', gps_long: '',
                media_fb: '-', media_ig: '-', media_yt: '-', media_x: '-', media_tiktok: '-', foto: '',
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
            const isEdit = Boolean(this.forms.kwartir.id_instansi);
            const url = isEdit ? `${config.routes.kwartirs}/${this.forms.kwartir.id_instansi}` : config.routes.kwartirs;
            await this.submitMultipartForm(url, isEdit ? 'PUT' : 'POST', this.forms.kwartir, this.kwartirFoto, () => {
                this.modals.kwartir = false;
                this.loadKwartirs();
                this.loadOverview();
            });
        },

        async loadPengurusAnggotaOptions(search = '', target = 'kwartir', exceptId = null) {
            try {
                const params = new URLSearchParams({
                    jenis: target === 'kwartir' ? 'DEWASA' : 'ALL',
                    exclude_pengurus: target,
                    except_pengurus_id: exceptId ? String(exceptId) : '',
                    all: '1',
                    search: String(search || '').trim(),
                });
                const res = await fetch(`${config.routes.anggota}?${params}`);
                const json = await res.json();
                this.pengurusAnggotaOptions = json.data || [];
            } catch (e) {
                this.pengurusAnggotaOptions = [];
            }
        },
        selectPengurusAnggota(formKey, anggota) {
            if (!anggota) {
                return;
            }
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

        openPengurusKwartirModal(row = null) {
            this.forms.pengurusKwartir = row ? {
                id_kwartirsdm: row.id_kwartirsdm,
                id_instansi: String(row.id_instansi || '2'),
                id_anggota: row.id_anggota ? String(row.id_anggota) : '',
                id_pandujab: String(row.id_pandujab || '18'),
                no_nia: row.no_nia || '0',
                name_kwartirsdm: row.nama || '',
                order_kwartirsdm: row.urutan ?? 1,
                foto: row.foto ?? '',
            } : {
                id_kwartirsdm: null, id_instansi: '2', id_anggota: '', id_pandujab: '18', no_nia: '0', name_kwartirsdm: '', order_kwartirsdm: 1, foto: '',
            };
            this.pengurusKwartirFoto = null;
            this.pengurusAnggotaDropdownOpen = false;
            this.loadPengurusAnggotaOptions(row?.nama || '', 'kwartir', row?.id_kwartirsdm || null);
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
            const isEdit = Boolean(this.forms.pengurusKwartir.id_kwartirsdm);
            const url = isEdit ? `${config.routes.pengurusKwartir}/${this.forms.pengurusKwartir.id_kwartirsdm}` : config.routes.pengurusKwartir;
            await this.submitMultipartForm(url, isEdit ? 'PUT' : 'POST', this.forms.pengurusKwartir, this.pengurusKwartirFoto, () => {
                this.modals.pengurusKwartir = false;
                this.loadPengurusKwartir(this.pengurusKwartirMeta.current_page);
            });
        },

        openGudepModal(row = null) {
            this.forms.gudep = row ? {
                ...row,
                media_fb: row.media_fb ?? '-',
                media_ig: row.media_ig ?? '-',
                media_yt: row.media_yt ?? '-',
                media_x: row.media_x ?? '-',
                media_tiktok: row.media_tiktok ?? '-',
                foto: row.foto ?? '',
            } : {
                id_gudep: null, id_instansi: this.gudepFilter.instansi_id || 10, name_gudep: '', st_pangkalan: '',
                no_gudep_pa: '0', no_gudep_pi: '0', id_gudepjenjang: 1, st_aktif: 'AKTIF',
                str_kec: '', str_desa: '', gudep_addr: '', gps_lat: '', gps_long: '', jum_pembina: 0, jum_pelatih: 0,
                media_fb: '-', media_ig: '-', media_yt: '-', media_x: '-', media_tiktok: '-', foto: '',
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
            const isEdit = Boolean(this.forms.gudep.id_gudep);
            const url = isEdit ? `${config.routes.gudeps}/${this.forms.gudep.id_gudep}` : config.routes.gudeps;
            await this.submitMultipartForm(url, isEdit ? 'PUT' : 'POST', this.forms.gudep, this.gudepFoto, () => {
                this.modals.gudep = false;
                this.loadGudeps(this.gudepMeta.current_page);
                this.loadOverview();
            });
        },
        async submitMultipartForm(url, method, payload, fotoFile, onSuccess) {
            try {
                const formData = new FormData();
                if (method === 'PUT') {
                    formData.append('_method', 'PUT');
                }
                Object.entries(payload || {}).forEach(([key, value]) => {
                    if (key === 'foto') {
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
                        'X-CSRF-TOKEN': config.csrfToken,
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
                    onSuccess(json);
                }
            } catch (e) {
                this.showToast('Terjadi kesalahan jaringan saat menyimpan data.', 'error');
            }
        },

        openPengurusGudepModal(row = null) {
            const firstGudepId = (config.gudepOptions && config.gudepOptions.length > 0) ? String(config.gudepOptions[0].id_gudep) : '1';
            this.forms.pengurusGudep = row ? {
                id_gudepsdm: row.id_gudepsdm,
                id_gudep: String(row.id_gudep || firstGudepId),
                id_anggota: row.id_anggota ? String(row.id_anggota) : '',
                id_pandujab: String(row.id_pandujab || '1'),
                no_nia: row.no_nia || '-',
                name_gudepsdm: row.nama || '',
                order_gudepsdm: row.urutan ?? 1,
                comt_gudepsdm: row.keterangan || '-',
                foto: row.foto ?? '',
            } : {
                id_gudepsdm: null,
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
            this.loadPengurusAnggotaOptions(row?.nama || '', 'gudep', row?.id_gudepsdm || null);
            if (this.$refs.pengurusGudepFotoInput) {
                this.$refs.pengurusGudepFotoInput.value = '';
            }
            this.modals.pengurusGudep = true;
        },
        handlePengurusGudepFotoChange(event) {
            const files = event.target?.files;
            this.pengurusGudepFoto = files && files.length ? files[0] : null;
        },
        async savePengurusGudep() {
            const isEdit = Boolean(this.forms.pengurusGudep.id_gudepsdm);
            const url = isEdit
                ? `${config.routes.pengurusGudep}/${this.forms.pengurusGudep.id_gudepsdm}`
                : config.routes.pengurusGudep;

            const formData = new FormData();
            if (isEdit) {
                formData.append('_method', 'PUT');
            }
            formData.append('id_gudep', this.forms.pengurusGudep.id_gudep ?? '');
            formData.append('id_pandujab', this.forms.pengurusGudep.id_pandujab ?? '');
            formData.append('no_nia', this.forms.pengurusGudep.no_nia ?? '-');
            formData.append('name_gudepsdm', this.forms.pengurusGudep.name_gudepsdm ?? '');
            formData.append('order_gudepsdm', this.forms.pengurusGudep.order_gudepsdm ?? 0);
            formData.append('comt_gudepsdm', this.forms.pengurusGudep.comt_gudepsdm ?? '-');
            if (this.pengurusGudepFoto) {
                formData.append('foto', this.pengurusGudepFoto);
            }

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': config.csrfToken,
                    },
                    body: formData,
                });
                const json = await res.json();
                if (!res.ok) {
                    this.showToast(json.message || 'Gagal menyimpan Pengurus Gudep.', 'error');
                    return;
                }
                this.modals.pengurusGudep = false;
                this.showToast(json.message || 'Berhasil.');
                this.loadPengurusGudep(isEdit ? this.pengurusGudepMeta.current_page : 1);
            } catch (e) {
                this.showToast('Terjadi kesalahan jaringan.', 'error');
            }
        },

        filteredLevelOptions() {
            const jenis = this.forms.anggota.jenis_anggota || 'MUDA';
            return (config.levelOptions || []).filter(lv => String(lv.comt_pandulevel || '').toUpperCase() === jenis);
        },

        async loadAnggotaKels(idKec, targetKelId = null) {
            const kecParam = Number(idKec) > 0 ? `?id_kec=${encodeURIComponent(idKec)}` : '';
            const res = await fetch(`${config.routes.kels}${kecParam}`);
            const json = await res.json();
            this.kelOptions = json.data || [];
            this.$nextTick(() => {
                if (targetKelId !== null) {
                    this.forms.anggota.id_kel = String(targetKelId || 0);
                } else if (!this.kelOptions.some(k => String(k.id_kel) === String(this.forms.anggota.id_kel))) {
                    this.forms.anggota.id_kel = '0';
                }
            });
        },

        async openAnggotaModal(row = null) {
            const jenis = this.activeTab === 'anggota_dewasa' ? 'DEWASA' : 'MUDA';
            const savedKecId = row ? (row.id_kec || 0) : 0;
            const savedKelId = row ? (row.id_kel || 0) : 0;

            this.forms.anggota = row ? {
                id_anggota: row.id_anggota,
                id_kec: String(savedKecId),
                id_kel: String(savedKelId),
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
                id_instansi: String(row.id_instansi || 2),
                id_pandulevel: String(row.id_pandulevel || (jenis === 'DEWASA' ? 6 : 2)),
                id_gudep: String(row.id_gudep || 0),
                id_pandusku: String(row.id_pandusku || 0),
                tahun_masuk: row.tahun_masuk || 0,
                jum_skk: row.jum_skk || 0,
                unit_tugas: row.unit_tugas || '',
                masa_bakti: row.masa_bakti || '-',
                sertifikasi: row.sertifikasi || '-',
                comt_anggota: row.comt_anggota || '-',
            } : {
                id_anggota: null,
                id_kec: '0',
                id_kel: '0',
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
                id_instansi: '2',
                id_pandulevel: String(jenis === 'DEWASA' ? 6 : 2),
                id_gudep: '0',
                id_pandusku: '0',
                tahun_masuk: new Date().getFullYear(),
                jum_skk: 0,
                unit_tugas: '',
                masa_bakti: '',
                sertifikasi: '',
                comt_anggota: '',
            };
            this.modals.anggota = true;
            await this.loadAnggotaKels(savedKecId, savedKelId);
        },
        async saveAnggota() {
            const jenis = this.forms.anggota.jenis_anggota || 'MUDA';
            if (jenis === 'MUDA' && (!this.forms.anggota.id_pandusku || Number(this.forms.anggota.id_pandusku) < 1)) {
                this.showToast('Tingkat SKU wajib dipilih.', 'error');
                return;
            }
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
            this.anggotaImportState = { file: null, loading: false, error: '', errors: [] };
            if (this.$refs.anggotaImportInput) {
                this.$refs.anggotaImportInput.value = '';
            }
            this.modals.anggotaImport = true;
        },
        handleAnggotaFileChange(event) {
            const files = event.target?.files;
            this.anggotaImportState.file = files && files.length ? files[0] : null;
            this.anggotaImportState.error = '';
            this.anggotaImportState.errors = [];
        },
        async submitAnggotaImport() {
            if (!this.anggotaImportState.file) {
                this.anggotaImportState.error = 'Pilih file Excel (.xlsx atau .csv) terlebih dahulu.';
                this.anggotaImportState.errors = [];
                return;
            }
            const jenis = this.activeTab === 'anggota_dewasa' ? 'DEWASA' : 'MUDA';
            const formData = new FormData();
            formData.append('jenis', jenis);
            formData.append('file', this.anggotaImportState.file);

            this.anggotaImportState.loading = true;
            this.anggotaImportState.error = '';
            this.anggotaImportState.errors = [];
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
                    this.anggotaImportState.errors = Array.isArray(json.errors) ? json.errors : [];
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
