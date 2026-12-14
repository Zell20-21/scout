@extends('layouts.app')

@section('title', 'Satu Data - Smart Scout Kwarcab Kabupaten Bogor')

@push('styles')
<style>
    .satudata-scroll {
        scrollbar-width: thin;
        scrollbar-color: rgba(245, 196, 81, 0.35) rgba(23, 17, 12, 0.65);
    }
    .satudata-scroll::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .satudata-scroll::-webkit-scrollbar-track {
        background: rgba(23, 17, 12, 0.65);
        border-radius: 9999px;
    }
    .satudata-scroll::-webkit-scrollbar-thumb {
        background: rgba(181, 147, 111, 0.45);
        border-radius: 9999px;
    }
    .satudata-scroll::-webkit-scrollbar-thumb:hover {
        background: rgba(245, 196, 81, 0.75);
    }
    @page { size: A4 landscape; margin: 12mm; }
    @media print {
        .no-print, header, aside, footer, button, input, select { display: none !important; }
        body { background: #FFFFFF !important; color: #0F172A !important; }
        .print-surface, .print-surface * { background: #FFFFFF !important; color: #0F172A !important; box-shadow: none !important; }
        table.print-data-table { width: 100% !important; border-collapse: collapse !important; font-size: 9.5px !important; }
        table.print-data-table th { background: #E2E8F0 !important; border: 1px solid #94A3B8 !important; padding: 6px !important; }
        table.print-data-table td { border: 1px solid #CBD5E1 !important; padding: 5px 6px !important; }
    }
</style>
@endpush

@section('content')
<div
    x-data="satuDataApp({
        initialInstansiId: {{ (int) $initialInstansiId }},
        initialProfile: {{ \Illuminate\Support\Js::from($initialProfile) }},
        routes: {
            instansiBase: {{ \Illuminate\Support\Js::from(url('/portal/api/satudata/instansi')) }},
            gudepBase: {{ \Illuminate\Support\Js::from(url('/portal/api/satudata/gudep')) }},
            mediaBase: {{ \Illuminate\Support\Js::from(rtrim(asset(''), '/')) }},
            dynamicMediaBase: {{ \Illuminate\Support\Js::from(url('/index.php/media')) }},
            geojson: {{ \Illuminate\Support\Js::from(asset('data/bogor-kecamatan.geojson')) }}
        }
    })"
    x-init="init()"
    class="min-h-screen bg-scout-950 text-scout-100 flex flex-col"
>
    <!-- Top Header -->
    <header class="no-print sticky top-0 z-30 bg-[#17110C]/95 backdrop-blur-xl border-b border-white/10">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                @if(empty($isScopedKwarran))
                    <button type="button" @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-xl bg-white/10 text-white" aria-label="Toggle Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                @endif
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                    <img src="{{ asset('images/logo-smart-scout.png') }}" alt="Smart Scout" class="h-11 w-auto object-contain">
                    <div class="leading-tight hidden sm:block">
                        <div class="text-sm font-extrabold tracking-tight text-white flex items-center gap-2">
                            <span>Portal <span class="text-amberScout-400">Satu Data</span></span>
                            @if(!empty($isScopedKwarran))
                                <span class="px-2 py-0.5 rounded-full bg-amberScout-400/15 border border-amberScout-400/35 text-[10px] font-bold text-amberScout-300 uppercase tracking-wider">Kwarran</span>
                            @endif
                        </div>
                        <p class="text-[10px] font-medium text-scout-300">{{ !empty($isScopedKwarran) ? ($user->instansi ?? 'Kwartir Ranting') : 'Kwartir Cabang Kabupaten Bogor' }}</p>
                    </div>
                </a>
            </div>

            <!-- Compact Avatar Account & Action Menu -->
            <div class="flex items-center gap-2.5 shrink-0">
                @if($user->role === 'kwarcab')
                    <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded-xl bg-amberScout-400/15 hover:bg-amberScout-400/25 border border-amberScout-400/40 text-amberScout-200 text-xs font-bold transition-colors inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        <span>Kembali ke Admin</span>
                    </a>
                @endif
                <div class="relative shrink-0" x-data="{ accountMenuOpen: false }" @keydown.escape.window="accountMenuOpen = false">
                <button
                    type="button"
                    @click="accountMenuOpen = !accountMenuOpen"
                    :aria-expanded="accountMenuOpen"
                    aria-label="Menu Akun & Navigasi"
                    title="{{ $user->instansi ?? $user->name }}"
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
                    class="absolute right-0 mt-2 w-60 rounded-2xl bg-[#241A12] border border-white/15 shadow-2xl p-2 space-y-1 z-50"
                >
                    <div class="px-3 py-2 rounded-xl bg-[#17110C]/80 border border-white/10">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0" aria-hidden="true"></span>
                            <span class="text-xs font-extrabold text-white truncate">{{ $user->instansi ?? $user->name }}</span>
                        </div>
                        <div class="text-[10px] font-mono text-amberScout-400 truncate mt-0.5 pl-4">SATU DATA</div>
                    </div>

                    <a href="{{ route('home') }}" class="w-full px-3 py-2 rounded-xl hover:bg-white/10 text-xs font-semibold text-scout-200 hover:text-white transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4 text-scout-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span>Beranda</span>
                    </a>

                    <form action="{{ route('portal.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full px-3 py-2 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 text-rose-200 text-xs font-bold transition-colors flex items-center gap-2 text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
                </div>
                @if(!empty($isScopedKwarran))
                    <form action="{{ route('portal.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 border border-rose-500/35 text-rose-200 text-xs font-bold transition-colors">
                            Keluar
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </header>

    <!-- Main Layout: Sidebar (Kwarcab + 40 Kwarran, hidden when scoped to 1 Kwarran) + Profile Workspace -->
    <div class="print-surface flex-1 max-w-[1440px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col lg:flex-row gap-6">

        @if(empty($isScopedKwarran))
        <!-- Left Sidebar: PROFIL KWARCAB + 40 KWARRAN -->
        <aside :class="sidebarOpen ? 'block' : 'hidden lg:block'" class="no-print w-full lg:w-[245px] shrink-0">
            <div class="rounded-2xl bg-[#1E1610] border border-white/10 p-3 space-y-1.5 lg:sticky lg:top-20 max-h-[calc(100vh-6rem)] overflow-y-auto satudata-scroll">
                @foreach($sidebarInstansi as $item)
                    <button
                        type="button"
                        @click="selectInstansi({{ (int) $item->id_instansi }})"
                        :class="!gudepProfile && Number(selectedInstansiId) === {{ (int) $item->id_instansi }}
                            ? 'bg-amberScout-400 text-scout-950 border-amberScout-400 font-extrabold shadow-sm'
                            : 'bg-[#241A12] hover:bg-white/10 text-scout-200 border-white/10 font-semibold'"
                        class="w-full px-3.5 py-2.5 rounded-xl border text-[11px] tracking-wide text-left transition-all"
                    >
                        {{ $item->cat_instansi === 'KWARCAB' ? 'PROFIL KWARCAB' : $item->name_instansi }}
                    </button>
                @endforeach

                <form action="{{ route('portal.logout') }}" method="POST" class="pt-2">
                    @csrf
                    <button type="submit" class="w-full px-3.5 py-2.5 rounded-xl border border-rose-500/30 bg-rose-500/15 hover:bg-rose-500/25 text-rose-200 text-[11px] font-extrabold tracking-wide text-center transition">
                        KELUAR
                    </button>
                </form>
            </div>
        </aside>
        @endif

        <!-- Right Main Workspace -->
        <main class="flex-1 min-w-0 space-y-6">

            <!-- Error State -->
            <div x-show="errorMessage" x-cloak class="rounded-2xl bg-rose-500/15 border border-rose-500/30 p-4 text-xs font-bold text-rose-200 flex items-center justify-between gap-3">
                <span x-text="errorMessage"></span>
                <button type="button" @click="errorMessage = ''" class="px-2.5 py-1 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 text-rose-100">Tutup</button>
            </div>

            <!-- Loading State -->
            <div x-show="loading" x-cloak class="rounded-2xl bg-[#1E1610] border border-white/10 p-8 text-center text-xs font-bold text-amberScout-400">
                Memuat data profil dari database...
            </div>

            <!-- ==================== VIEW A: PROFIL KWARCAB / PROFIL KWARRAN ==================== -->
            <div x-show="!loading && !gudepProfile" class="space-y-5">
                <div class="space-y-6">
                    <div class="border-b border-white/10 pb-4">
                        <h1 class="text-xl font-extrabold text-white tracking-tight" x-text="profile.is_kwarcab ? 'PROFIL KWARTIR CABANG' : ('PROFIL ' + (profile.instansi?.name_instansi || 'KWARRAN'))"></h1>
                        <p class="text-xs italic text-amberScout-400 mt-0.5">KABUPATEN BOGOR</p>
                    </div>

                    <!-- ROW 1: Identitas Instansi + Pimpinan & Pengurus (Equal Height) -->
                    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-stretch">
                        <!-- Identitas Card -->
                        <div class="xl:col-span-4 h-full rounded-2xl bg-[#241A12] border border-white/10 p-4 sm:p-5 flex flex-col justify-between gap-4 text-xs">
                            <div class="rounded-xl bg-[#17110C] border border-white/10 p-4 flex items-center justify-center">
                                <template x-if="profile.instansi?.foto && profile.instansi.foto !== '-'">
                                    <img :src="resolveMediaUrl(profile.instansi.foto)" :alt="profile.instansi?.name_instansi || 'Foto Kwartir'" class="w-full h-36 object-cover rounded-xl">
                                </template>
                                <template x-if="!profile.instansi?.foto || profile.instansi.foto === '-'">
                                    <img src="{{ asset('images/logo-smart-scout.png') }}" alt="Smart Scout" class="h-28 w-auto object-contain">
                                </template>
                            </div>
                            <dl class="divide-y divide-white/10 flex-1 flex flex-col justify-center">
                                <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Nomor SK</dt><dd class="text-white font-bold text-right" x-text="profile.instansi?.no_sk || '-'"></dd></div>
                                <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Masa Bakti</dt><dd class="text-white font-bold font-mono" x-text="`${profile.instansi?.masabakti_start || 2025} - ${profile.instansi?.masabakti_end || 2030}`"></dd></div>
                                <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Status</dt><dd class="text-emerald-400 font-bold" x-text="profile.instansi?.status_aktif || 'AKTIF'"></dd></div>
                                <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Wilayah</dt><dd class="text-amberScout-300 font-bold" x-text="profile.instansi?.wilayah || '-'"></dd></div>
                                <div class="py-2 space-y-0.5"><dt class="text-scout-400 font-semibold">Alamat</dt><dd class="text-scout-200 leading-relaxed" x-text="profile.instansi?.addr_instansi || '-'"></dd></div>
                                <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Telp.</dt><dd class="text-white font-mono" x-text="profile.instansi?.telp_instansi || '-'"></dd></div>
                                <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Email</dt><dd class="text-scout-200 break-all text-right" x-text="profile.instansi?.mail_instansi || '-'"></dd></div>
                            </dl>
                            <div class="no-print rounded-xl overflow-hidden border border-white/10 bg-[#17110C]">
                                <iframe
                                    title="Lokasi Kwartir"
                                    :src="instansiGoogleMapUrl()"
                                    class="w-full h-44 border-0"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    allowfullscreen
                                ></iframe>
                            </div>
                        </div>

                        <!-- PIMPINAN & PENGURUS -->
                        <div class="xl:col-span-8 h-full rounded-2xl bg-[#241A12] border border-white/10 overflow-hidden flex flex-col">
                            <div class="bg-[#2B1F16] border-b border-white/10 py-3 px-5 text-center text-xs font-extrabold uppercase tracking-wider text-amberScout-400" x-text="profile.is_kwarcab ? 'PIMPINAN & PENGURUS KWARCAB' : 'PENGURUS & MABIRAN'"></div>
                            <div class="p-4 sm:p-5 grid grid-cols-2 sm:grid-cols-3 gap-3.5 flex-1 content-start max-h-[420px] overflow-y-auto satudata-scroll">
                                <template x-for="p in (profile.pengurus || [])" :key="p.id_kwartirsdm">
                                    <div class="rounded-xl bg-[#17110C] border border-white/10 p-3 flex flex-col items-center text-center space-y-2">
                                        <div class="w-16 h-20 rounded-xl overflow-hidden bg-[#241A12] border border-white/15 flex items-center justify-center">
                                            <template x-if="resolveLeaderPhoto(p)">
                                                <img :src="resolveLeaderPhoto(p)" :alt="p.nama" class="w-full h-full object-cover object-top">
                                            </template>
                                            <template x-if="!resolveLeaderPhoto(p)">
                                                <svg class="w-10 h-10 text-scout-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                                            </template>
                                        </div>
                                        <div>
                                            <div class="text-xs font-bold text-white leading-snug" x-text="p.nama"></div>
                                            <div class="text-[10px] font-semibold text-amberScout-400 uppercase mt-0.5" x-text="p.jabatan || 'PENGURUS'"></div>
                                        </div>
                                    </div>
                                </template>
                                <template x-if="(profile.pengurus || []).length === 0">
                                    <div class="col-span-full text-center text-xs text-scout-400 py-8">Belum ada data pengurus tercatat.</div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- ROW 2: GUDEP + ANGGOTA (Equal Height) -->
                    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-stretch">
                        <!-- GUDEP Summary Card -->
                        <div class="xl:col-span-4 h-full rounded-2xl bg-[#241A12] border border-white/10 overflow-hidden flex flex-col">
                            <div class="bg-[#2B1F16] border-b border-white/10 py-2.5 px-4 text-center text-xs font-extrabold uppercase tracking-wider text-amberScout-400">
                                GUDEP
                            </div>
                            <div class="p-4 space-y-3 flex-1 flex flex-col justify-between">
                                <div class="space-y-3">
                                    <div class="rounded-xl bg-[#17110C] border border-white/10 p-3">
                                        <div class="text-2xl font-extrabold text-white tabular-nums" x-text="formatNum(profile.gudep_stats?.total)"></div>
                                        <div class="text-[11px] text-scout-400 font-semibold">Jumlah Gugus Depan</div>
                                    </div>
                                    <div class="rounded-xl bg-[#17110C] border border-white/10 p-3">
                                        <div class="text-2xl font-extrabold text-emerald-400 tabular-nums" x-text="formatNum(profile.gudep_stats?.aktif)"></div>
                                        <div class="text-[11px] text-scout-300 font-semibold" x-text="`Gudep Aktif (${profile.gudep_stats?.aktif_pct ?? 0}%)`"></div>
                                    </div>
                                    <div class="rounded-xl bg-[#17110C] border border-white/10 p-3">
                                        <div class="text-2xl font-extrabold text-scout-300 tabular-nums" x-text="formatNum(profile.gudep_stats?.tidak_aktif)"></div>
                                        <div class="text-[11px] text-scout-400 font-semibold" x-text="`Gudep Tidak Aktif (${profile.gudep_stats?.tidak_aktif_pct ?? 0}%)`"></div>
                                    </div>
                                </div>

                                <!-- KELOMPOK GUDEP AKTIF -->
                                <div class="pt-3 border-t border-white/10 space-y-2.5">
                                    <div class="text-[11px] font-extrabold uppercase tracking-wider text-center text-amberScout-400">KELOMPOK GUDEP AKTIF</div>
                                    <template x-for="kg in (profile.gudep_stats?.kelompok || [])" :key="kg.label">
                                        <div class="rounded-xl bg-[#17110C] border border-white/10 px-3 py-2 space-y-1.5 text-[11px]">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="text-scout-200 font-semibold truncate" x-text="kg.label"></span>
                                                <div class="flex items-center gap-2 shrink-0 tabular-nums">
                                                    <span class="text-[10px] text-scout-400 font-mono" x-text="`${kg.aktif}/${kg.total}`"></span>
                                                    <span class="px-1.5 py-0.5 rounded bg-emerald-500/15 border border-emerald-500/30 text-[10px] font-extrabold text-emerald-300" x-text="`${kg.pct}%`"></span>
                                                </div>
                                            </div>
                                            <div class="h-1.5 rounded-full bg-[#241A12] overflow-hidden">
                                                <div class="h-full bg-emerald-500 rounded-full transition-all duration-300" :style="`width: ${kg.pct > 0 ? Math.max(2, kg.pct) : 0}%`"></div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- ANGGOTA SUMMARY + MUDA/DEWASA BARS -->
                        <div class="xl:col-span-8 h-full rounded-2xl bg-[#241A12] border border-white/10 overflow-hidden flex flex-col">
                            <div class="bg-[#2B1F16] border-b border-white/10 py-2.5 px-4 text-center text-xs font-extrabold uppercase tracking-wider text-amberScout-400">
                                ANGGOTA
                            </div>
                            <div class="p-4 sm:p-5 space-y-4 flex-1 flex flex-col justify-between">
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div class="rounded-xl bg-[#17110C] border border-white/10 p-3.5">
                                        <div class="text-2xl font-extrabold text-white tabular-nums" x-text="formatNum(profile.anggota_stats?.total)"></div>
                                        <div class="text-[11px] text-scout-400 font-semibold">Jumlah Anggota</div>
                                    </div>
                                    <div class="rounded-xl bg-[#17110C] border border-white/10 p-3.5">
                                        <div class="text-2xl font-extrabold text-emerald-400 tabular-nums" x-text="formatNum(profile.anggota_stats?.aktif)"></div>
                                        <div class="text-[11px] text-scout-300 font-semibold">Anggota Aktif</div>
                                    </div>
                                    <div class="rounded-xl bg-[#17110C] border border-white/10 p-3.5">
                                        <div class="text-2xl font-extrabold text-scout-300 tabular-nums" x-text="formatNum(profile.anggota_stats?.tidak_aktif)"></div>
                                        <div class="text-[11px] text-scout-400 font-semibold">Anggota Tidak Aktif</div>
                                    </div>
                                </div>

                                <!-- ANGGOTA MUDA & ANGGOTA DEWASA -->
                                <div class="space-y-4">
                                    <template x-for="group in [{ title: 'ANGGOTA MUDA', data: profile.anggota_stats?.muda }, { title: 'ANGGOTA DEWASA', data: profile.anggota_stats?.dewasa }]" :key="group.title">
                                        <div class="rounded-xl bg-[#17110C] border border-white/10 p-4 space-y-2.5">
                                            <div class="flex items-center justify-between text-[11px] font-extrabold uppercase tracking-wider border-b border-white/10 pb-2">
                                                <span class="text-sky-400">Putra</span>
                                                <span class="text-amberScout-400" x-text="group.title"></span>
                                                <span class="text-rose-400">Putri</span>
                                            </div>
                                            <template x-for="row in (group.data?.rows || [])" :key="row.label">
                                                <div class="grid grid-cols-12 items-center gap-2.5 text-[11px]">
                                                    <div class="col-span-2 text-right font-mono text-scout-300 tabular-nums" x-text="`${row.putra} (${row.putra_pct}%)`"></div>
                                                    <div class="col-span-3 h-3 rounded bg-[#241A12] overflow-hidden flex justify-end">
                                                        <div class="h-full bg-sky-500" :style="`width: ${Math.min(100, row.putra_pct * 2)}%`"></div>
                                                    </div>
                                                    <div class="col-span-2 text-center font-bold text-white" x-text="row.label"></div>
                                                    <div class="col-span-3 h-3 rounded bg-[#241A12] overflow-hidden">
                                                        <div class="h-full bg-rose-500" :style="`width: ${Math.min(100, row.putri_pct * 2)}%`"></div>
                                                    </div>
                                                    <div class="col-span-2 font-mono text-scout-300 tabular-nums" x-text="`${row.putri} (${row.putri_pct}%)`"></div>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ROW 3: DATA KWARRAN / DATA GUDEP + MAP (Full Width) -->
                    <div class="rounded-2xl bg-[#241A12] border border-white/10 overflow-hidden">
                                <div class="bg-[#2B1F16] border-b border-white/10 py-2.5 px-4 text-center text-xs font-extrabold uppercase tracking-wider text-amberScout-400" x-text="profile.is_kwarcab ? 'DATA KWARRAN' : 'DATA GUDEP (KLIK UNTUK PROFIL GUDEP)'"></div>
                                <div class="p-4 space-y-4">
                                    <div class="no-print relative z-0 rounded-xl overflow-hidden border border-white/10">
                                        <div id="satudata-main-map" class="w-full h-[320px] bg-[#17110C]"></div>
                                    </div>

                                    <div class="no-print flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-2 text-xs text-scout-300">
                                            <span>Show</span>
                                            <select x-model.number="pageSize" @change="currentPage = 1" class="px-2.5 py-1.5 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white">
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                            </select>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <input type="text" x-model="tableSearch" @input="currentPage = 1" placeholder="Cari data..." class="px-3 py-1.5 rounded-xl bg-[#17110C] border border-white/15 text-xs text-white placeholder-scout-400">
                                            <button type="button" @click="exportCsv()" class="px-3 py-1.5 rounded-xl bg-[#17110C] hover:bg-white/10 border border-white/10 text-xs font-bold text-scout-200">Excel / CSV</button>
                                            <button type="button" @click="window.print()" class="px-3 py-1.5 rounded-xl bg-[#17110C] hover:bg-white/10 border border-white/10 text-xs font-bold text-scout-200">Cetak</button>
                                        </div>
                                    </div>

                                    <!-- Table for KWARCAB (40 Kwarran) -->
                                    <template x-if="profile.is_kwarcab">
                                        <div class="overflow-x-auto satudata-scroll border border-white/10 rounded-xl bg-[#17110C]">
                                            <table class="print-data-table min-w-full divide-y divide-white/10 text-xs whitespace-nowrap">
                                                <thead class="bg-[#1B140E] text-amberScout-400 uppercase font-extrabold">
                                                    <tr>
                                                        <th class="sticky left-0 z-20 bg-[#1B140E] w-[46px] min-w-[46px] px-3.5 py-3 text-left">#</th>
                                                        <th class="sticky left-[46px] z-20 bg-[#1B140E] w-[96px] min-w-[96px] px-3.5 py-3 text-left">Wilayah</th>
                                                        <th class="sticky left-[142px] z-20 bg-[#1B140E] px-3.5 py-3 text-left border-r border-white/10 shadow-[4px_0_12px_rgba(0,0,0,0.45)]">Kwartir</th>
                                                        <th class="px-3.5 py-3 text-left">Alamat</th>
                                                        <th class="px-3.5 py-3 text-left">Telpon</th>
                                                        <th class="px-3.5 py-3 text-right">Jumlah Anggota</th>
                                                        <th class="px-3.5 py-3 text-right">Jumlah Gudep Aktif</th>
                                                        <th class="px-3.5 py-3 text-left">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-white/10">
                                                    <template x-for="(row, idx) in paginatedRows()" :key="'kw-' + row.id_instansi">
                                                        <tr @click="selectInstansi(row.id_instansi)" class="group cursor-pointer hover:bg-white/[0.04]">
                                                            <td class="sticky left-0 z-10 bg-[#17110C] group-hover:bg-[#231A12] w-[46px] min-w-[46px] px-3.5 py-2.5 font-mono text-scout-400" x-text="((currentPage - 1) * pageSize) + idx + 1"></td>
                                                            <td class="sticky left-[46px] z-10 bg-[#17110C] group-hover:bg-[#231A12] w-[96px] min-w-[96px] px-3.5 py-2.5 text-scout-300" x-text="row.wilayah || '-'"></td>
                                                            <td class="sticky left-[142px] z-10 bg-[#17110C] group-hover:bg-[#231A12] px-3.5 py-2.5 font-bold text-amberScout-300 underline underline-offset-2 border-r border-white/10 shadow-[4px_0_12px_rgba(0,0,0,0.45)]" x-text="row.name_instansi"></td>
                                                            <td class="px-3.5 py-2.5 text-scout-300" x-text="row.addr_instansi || '-'"></td>
                                                            <td class="px-3.5 py-2.5 font-mono text-scout-300" x-text="row.telp_instansi || '-'"></td>
                                                            <td class="px-3.5 py-2.5 text-right font-mono font-bold text-amberScout-300 tabular-nums" x-text="formatNum(row.jumlah_anggota)"></td>
                                                            <td class="px-3.5 py-2.5 text-right font-mono font-bold text-emerald-300 tabular-nums" x-text="formatNum(row.jumlah_gudep_aktif)"></td>
                                                            <td class="px-3.5 py-2.5">
                                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[10px] font-bold" :class="row.status_aktif === 'AKTIF' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-rose-500/15 text-rose-300 border border-rose-500/30'" x-text="row.status_aktif"></span>
                                                            </td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </div>
                                    </template>

                                    <!-- Table for KWARRAN (Gudep List -> Click opens PROFIL GUDEP) -->
                                    <template x-if="!profile.is_kwarcab">
                                        <div class="overflow-x-auto satudata-scroll border border-white/10 rounded-xl bg-[#17110C]">
                                            <table class="print-data-table min-w-full divide-y divide-white/10 text-xs whitespace-nowrap">
                                                <thead class="bg-[#1B140E] text-amberScout-400 uppercase font-extrabold">
                                                    <tr>
                                                        <th class="px-3.5 py-3 text-left">#</th>
                                                        <th class="px-3.5 py-3 text-left">Gudep</th>
                                                        <th class="px-3.5 py-3 text-left">No. Pa / Pi</th>
                                                        <th class="px-3.5 py-3 text-left">Pangkalan</th>
                                                        <th class="px-3.5 py-3 text-left">Jenjang</th>
                                                        <th class="px-3.5 py-3 text-right">Jumlah Anggota</th>
                                                        <th class="px-3.5 py-3 text-left">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-white/10">
                                                    <template x-for="(row, idx) in paginatedRows()" :key="'gd-' + row.id_gudep">
                                                        <tr @click="selectGudep(row.id_gudep)" class="cursor-pointer hover:bg-white/[0.04]">
                                                            <td class="px-3.5 py-2.5 font-mono text-scout-400" x-text="((currentPage - 1) * pageSize) + idx + 1"></td>
                                                            <td class="px-3.5 py-2.5 font-bold text-amberScout-300 underline underline-offset-2" x-text="row.name_gudep"></td>
                                                            <td class="px-3.5 py-2.5 font-mono text-scout-300" x-text="`${row.no_gudep_pa || 0} / ${row.no_gudep_pi || 0}`"></td>
                                                            <td class="px-3.5 py-2.5 text-scout-200" x-text="row.st_pangkalan"></td>
                                                            <td class="px-3.5 py-2.5 text-scout-300" x-text="row.jenjang || '-'"></td>
                                                            <td class="px-3.5 py-2.5 text-right font-mono font-bold text-amberScout-300 tabular-nums" x-text="formatNum(row.jumlah_anggota)"></td>
                                                            <td class="px-3.5 py-2.5">
                                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[10px] font-bold" :class="row.st_aktif === 'AKTIF' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-rose-500/15 text-rose-300 border border-rose-500/30'" x-text="row.st_aktif"></span>
                                                            </td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </div>
                                    </template>

                                    <!-- Pagination Footer -->
                                    <div class="no-print flex flex-wrap items-center justify-between gap-2 text-xs text-scout-300 pt-1">
                                        <span x-text="paginationSummary()"></span>
                                        <div class="flex items-center gap-1.5">
                                            <button type="button" @click="if (currentPage > 1) currentPage--" :disabled="currentPage <= 1" class="px-3 py-1.5 rounded-lg bg-[#17110C] border border-white/10 disabled:opacity-40 hover:bg-white/10">Previous</button>
                                            <span class="px-2 font-mono text-amberScout-400" x-text="`${currentPage} / ${totalPages()}`"></span>
                                            <button type="button" @click="if (currentPage < totalPages()) currentPage++" :disabled="currentPage >= totalPages()" class="px-3 py-1.5 rounded-lg bg-[#17110C] border border-white/10 disabled:opacity-40 hover:bg-white/10">Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                </div>
            </div>

            <!-- ==================== VIEW B: PROFIL GUDEP (GAMBAR 3) ==================== -->
            <div x-show="!loading && gudepProfile" x-cloak class="space-y-5">
                <div class="space-y-6">
                    <div class="border-b border-white/10 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h1 class="text-xl font-extrabold text-white tracking-tight">PROFIL GUDEP</h1>
                            <p class="text-xs font-bold text-amberScout-400 mt-0.5" x-text="gudepProfile?.gudep?.name_gudep"></p>
                        </div>
                        <button type="button" @click="backFromGudep()" class="no-print px-4 py-2 rounded-xl bg-[#241A12] hover:bg-white/10 border border-white/15 text-xs font-bold text-white">
                            &larr; Kembali ke Profil Kwarran
                        </button>
                    </div>

                    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
                        <!-- Left 4 Cols: Gudep Info + Mini Map -->
                        <div class="xl:col-span-4 space-y-4">
                            <div class="rounded-2xl bg-[#241A12] border border-white/10 p-4 space-y-3 text-xs">
                                <template x-if="gudepProfile?.gudep?.foto && gudepProfile.gudep.foto !== '-'">
                                    <div class="rounded-xl bg-[#17110C] border border-white/10 overflow-hidden p-1.5">
                                        <img :src="resolveMediaUrl(gudepProfile.gudep.foto)" :alt="gudepProfile.gudep?.name_gudep || 'Foto Gudep'" class="w-full h-40 object-cover rounded-lg">
                                    </div>
                                </template>
                                <dl class="divide-y divide-white/10">
                                    <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Pangkalan</dt><dd class="text-white font-bold text-right" x-text="gudepProfile?.gudep?.st_pangkalan || '-'"></dd></div>
                                    <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">No. Gudep Putra</dt><dd class="text-white font-mono" x-text="gudepProfile?.gudep?.no_gudep_pa || '0'"></dd></div>
                                    <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">No. Gudep Putri</dt><dd class="text-white font-mono" x-text="gudepProfile?.gudep?.no_gudep_pi || '0'"></dd></div>
                                    <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Jenjang</dt><dd class="text-amberScout-300 font-bold" x-text="gudepProfile?.gudep?.jenjang || '-'"></dd></div>
                                    <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Status</dt><dd class="text-emerald-400 font-bold" x-text="gudepProfile?.gudep?.st_aktif || '-'"></dd></div>
                                    <div class="py-2 space-y-0.5"><dt class="text-scout-400 font-semibold">Alamat</dt><dd class="text-scout-200" x-text="gudepProfile?.gudep?.gudep_addr || '-'"></dd></div>
                                    <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Desa/Kelurahan</dt><dd class="text-white" x-text="gudepProfile?.gudep?.str_desa || '-'"></dd></div>
                                    <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Kecamatan</dt><dd class="text-white" x-text="gudepProfile?.gudep?.str_kec || '-'"></dd></div>
                                    <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Telp.</dt><dd class="text-white font-mono" x-text="gudepProfile?.gudep?.gudep_telp || '-'"></dd></div>
                                    <div class="py-2 flex justify-between gap-2"><dt class="text-scout-400 font-semibold">Email</dt><dd class="text-scout-200 break-all text-right" x-text="gudepProfile?.gudep?.gudep_mail || '-'"></dd></div>
                                </dl>
                            </div>

                            <div class="no-print rounded-2xl overflow-hidden border border-white/10 bg-[#17110C]">
                                <iframe
                                    title="Lokasi Gudep"
                                    :src="gudepGoogleMapUrl()"
                                    class="w-full h-56 border-0"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    allowfullscreen
                                ></iframe>
                            </div>
                        </div>

                        <!-- Right 8 Cols: Pengurus Gudep + Anggota Muda/Dewasa + Data Anggota -->
                        <div class="xl:col-span-8 space-y-5">
                            <div class="rounded-2xl bg-[#241A12] border border-white/10 overflow-hidden">
                                <div class="bg-[#2B1F16] border-b border-white/10 py-2.5 px-4 text-center text-xs font-extrabold uppercase tracking-wider text-amberScout-400">PENGURUS GUDEP</div>
                                <div class="p-4 grid grid-cols-2 sm:grid-cols-3 gap-3">
                                    <template x-for="pg in (gudepProfile?.pengurus || [])" :key="pg.id_gudepsdm">
                                        <div class="rounded-xl bg-[#17110C] border border-white/10 p-3 flex flex-col items-center text-center space-y-1.5">
                                            <div class="w-12 h-12 rounded-full overflow-hidden bg-[#241A12] border border-white/15 flex items-center justify-center">
                                                <template x-if="pg.foto && pg.foto !== '-'">
                                                    <img :src="resolveMediaUrl(pg.foto)" :alt="pg.nama" class="w-full h-full object-cover object-top">
                                                </template>
                                                <template x-if="!pg.foto || pg.foto === '-'">
                                                    <svg class="w-7 h-7 text-scout-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                                                </template>
                                            </div>
                                            <div class="text-xs font-bold text-white" x-text="pg.nama"></div>
                                            <div class="text-[10px] font-semibold text-amberScout-400 uppercase" x-text="pg.jabatan || 'PENGURUS'"></div>
                                        </div>
                                    </template>
                                    <template x-if="(gudepProfile?.pengurus || []).length === 0">
                                        <div class="col-span-full text-center text-xs text-scout-400 py-3">Belum ada data pengurus gudep.</div>
                                    </template>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="rounded-2xl bg-[#241A12] border border-white/10 p-4 space-y-2 text-xs">
                                    <div class="font-extrabold text-sky-300 uppercase text-center border-b border-white/10 pb-2">ANGGOTA MUDA (<span x-text="gudepProfile?.muda_total ?? 0"></span>)</div>
                                    <template x-for="m in (gudepProfile?.muda_levels || [])" :key="m.label">
                                        <div class="flex justify-between"><span class="text-scout-300" x-text="m.label"></span><span class="font-bold text-white font-mono" x-text="m.count"></span></div>
                                    </template>
                                </div>
                                <div class="rounded-2xl bg-[#241A12] border border-white/10 p-4 space-y-2 text-xs">
                                    <div class="font-extrabold text-amberScout-300 uppercase text-center border-b border-white/10 pb-2">ANGGOTA DEWASA (<span x-text="gudepProfile?.dewasa_total ?? 0"></span>)</div>
                                    <template x-for="d in (gudepProfile?.dewasa_levels || [])" :key="d.label">
                                        <div class="flex justify-between"><span class="text-scout-300" x-text="d.label"></span><span class="font-bold text-white font-mono" x-text="d.count"></span></div>
                                    </template>
                                </div>
                            </div>

                            <div class="rounded-2xl bg-[#241A12] border border-white/10 overflow-hidden">
                                <div class="bg-[#2B1F16] border-b border-white/10 py-2.5 px-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <span class="text-xs font-extrabold uppercase tracking-wider text-amberScout-400">DATA ANGGOTA</span>
                                    <div class="flex items-center gap-2">
                                        <select x-model.number="anggotaPageSize" @change="anggotaPage = 1" class="px-2.5 py-1 rounded-lg bg-[#17110C] border border-white/15 text-[11px] text-white focus:border-amberScout-400 focus:outline-none">
                                            <option value="10">Show 10</option>
                                            <option value="25">Show 25</option>
                                            <option value="50">Show 50</option>
                                        </select>
                                        <input type="text" x-model.debounce.150ms="anggotaSearch" @input="anggotaPage = 1" placeholder="Cari nama / NIA..." class="w-40 sm:w-48 px-2.5 py-1 rounded-lg bg-[#17110C] border border-white/15 text-[11px] text-white placeholder:text-scout-400 focus:border-amberScout-400 focus:outline-none">
                                    </div>
                                </div>
                                <div class="p-4 overflow-x-auto space-y-3">
                                    <table class="print-data-table min-w-full divide-y divide-white/10 text-xs">
                                        <thead class="bg-[#17110C] text-amberScout-400 uppercase font-extrabold">
                                            <tr>
                                                <th class="px-3 py-2 text-left">#</th>
                                                <th class="px-3 py-2 text-left">NIA</th>
                                                <th class="px-3 py-2 text-left">Nama</th>
                                                <th class="px-3 py-2 text-left">Jenis Kel</th>
                                                <th class="px-3 py-2 text-left">Jenjang</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-white/10">
                                            <template x-for="(ag, idx) in paginatedGudepAnggota()" :key="ag.id_anggota">
                                                <tr>
                                                    <td class="px-3 py-2 font-mono text-scout-400" x-text="((anggotaPage - 1) * anggotaPageSize) + idx + 1"></td>
                                                    <td class="px-3 py-2 font-mono text-scout-300" x-text="ag.no_nia || '-'"></td>
                                                    <td class="px-3 py-2 font-bold text-white" x-text="ag.name_anggota"></td>
                                                    <td class="px-3 py-2 text-scout-300" x-text="ag.jenis_kel"></td>
                                                    <td class="px-3 py-2 text-amberScout-300" x-text="ag.jenjang || '-'"></td>
                                                </tr>
                                            </template>
                                            <template x-if="filteredGudepAnggota().length === 0">
                                                <tr><td colspan="5" class="px-3 py-4 text-center text-scout-400">Belum ada data anggota terdaftar di Gudep ini.</td></tr>
                                            </template>
                                        </tbody>
                                    </table>
                                    <div x-show="filteredGudepAnggota().length > 0" class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pt-2 border-t border-white/10 text-xs text-scout-300">
                                        <span x-text="gudepAnggotaSummary()"></span>
                                        <div class="flex items-center gap-2">
                                            <button type="button" @click="if (anggotaPage > 1) anggotaPage--" :disabled="anggotaPage <= 1" class="px-3 py-1.5 rounded-lg bg-[#17110C] border border-white/10 text-white disabled:opacity-40">Previous</button>
                                            <div class="inline-flex items-center gap-1.5 font-mono">
                                                <span>Hal</span>
                                                <input type="number" min="1" :max="totalGudepAnggotaPages()" :value="anggotaPage" @keydown.enter.prevent="anggotaPage = Math.min(totalGudepAnggotaPages(), Math.max(1, parseInt($event.target.value || '1', 10) || 1)); $event.target.blur()" @change="anggotaPage = Math.min(totalGudepAnggotaPages(), Math.max(1, parseInt($event.target.value || '1', 10) || 1))" aria-label="Nomor halaman anggota" class="w-12 px-1.5 py-1 rounded-lg bg-[#17110C] border border-white/15 text-center text-white focus:border-amberScout-400 focus:outline-none">
                                                <span x-text="'/ ' + totalGudepAnggotaPages()"></span>
                                            </div>
                                            <button type="button" @click="if (anggotaPage < totalGudepAnggotaPages()) anggotaPage++" :disabled="anggotaPage >= totalGudepAnggotaPages()" class="px-3 py-1.5 rounded-lg bg-[#17110C] border border-white/10 text-white disabled:opacity-40">Next</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

</div>

@push('scripts')
<script>
function satuDataApp(config) {
    // Simpan instance Leaflet & GeoJSON di luar reactive Proxy Alpine agar ringan dan tidak freeze
    let mainMap = null;
    let mainMarkers = null;
    let gudepMap = null;
    let gudepMarkerLayer = null;
    let geoJsonLayer = null;
    let activeController = null;

    return {
        sidebarOpen: false,
        loading: false,
        errorMessage: '',
        selectedInstansiId: config.initialInstansiId,
        profile: config.initialProfile,
        gudepProfile: null,
        tableSearch: '',
        pageSize: 10,
        currentPage: 1,
        anggotaSearch: '',
        anggotaPageSize: 10,
        anggotaPage: 1,

        init() {
            this.$nextTick(() => this.renderMainMap());
            fetch(config.routes.geojson)
                .then(r => (r.ok ? r.json() : null))
                .then(d => {
                    if (d && mainMap && !geoJsonLayer) {
                        geoJsonLayer = L.geoJSON(d, {
                            style: { color: '#F59E0B', weight: 1.2, fillColor: '#D97706', fillOpacity: 0.14 },
                        }).addTo(mainMap);
                    }
                })
                .catch(() => {});
        },

        formatNum(n) {
            return Number(n || 0).toLocaleString('en-US');
        },

        resolveMediaUrl(path) {
            const clean = String(path || '').replace(/^\/+/, '');
            if (!clean || clean === '-') return '';
            if (/^https?:\/\//i.test(clean)) return clean;
            if (clean.startsWith('storage/') || clean.startsWith('images/') || clean.startsWith('upl/')) return `${config.routes.mediaBase}/${clean}`;
            return `${config.routes.dynamicMediaBase}/${clean}`;
        },

        resolveLeaderPhoto(p) {
            if (p?.foto && p.foto !== '-') return this.resolveMediaUrl(p.foto);
            const jab = String(p.jabatan || '').toLowerCase();
            if (jab.includes('wakil') && jab.includes('mabicab')) return '{{ asset('images/leaders/waka_mabicab.png') }}';
            if (jab.includes('sekretaris') && jab.includes('mabicab')) return '{{ asset('images/leaders/sek_mabicab.png') }}';
            if (jab.includes('mabicab')) return '{{ asset('images/leaders/ka_mabicab.png') }}';
            if (jab.includes('lpk')) return '{{ asset('images/leaders/ka_lpk.png') }}';
            if (jab.includes('harian')) return '{{ asset('images/leaders/ka_harian.png') }}';
            if (jab.includes('ketua kwarcab')) return '{{ asset('images/leaders/ka_kwarcab.png') }}';
            return null;
        },

        async selectInstansi(id) {
            if (activeController) activeController.abort();
            activeController = new AbortController();

            this.sidebarOpen = false;
            this.gudepProfile = null;
            this.selectedInstansiId = id;
            this.tableSearch = '';
            this.currentPage = 1;
            this.errorMessage = '';
            this.anggotaSearch = '';
            this.anggotaPage = 1;
            this.loading = true;

            try {
                const res = await fetch(`${config.routes.instansiBase}/${id}`, {
                    signal: activeController.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) throw new Error(`Gagal memuat data (HTTP ${res.status})`);
                const json = await res.json();
                if (json.status === 'success') {
                    this.profile = json.data;
                } else {
                    this.errorMessage = 'Data profil instansi tidak tersedia.';
                }
            } catch (err) {
                if (err.name === 'AbortError') return;
                this.errorMessage = err.message || 'Terjadi kesalahan saat memuat profil.';
            } finally {
                this.loading = false;
                this.$nextTick(() => this.renderMainMap());
            }
        },

        async selectGudep(id) {
            if (activeController) activeController.abort();
            activeController = new AbortController();

            this.errorMessage = '';
            this.anggotaSearch = '';
            this.anggotaPage = 1;
            this.loading = true;

            try {
                const res = await fetch(`${config.routes.gudepBase}/${id}`, {
                    signal: activeController.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) throw new Error(`Gagal memuat profil gudep (HTTP ${res.status})`);
                const json = await res.json();
                if (json.status === 'success') {
                    this.gudepProfile = json.data;
                } else {
                    this.errorMessage = 'Data profil gudep tidak tersedia.';
                }
            } catch (err) {
                if (err.name === 'AbortError') return;
                this.errorMessage = err.message || 'Terjadi kesalahan saat memuat profil gudep.';
            } finally {
                this.loading = false;
                this.$nextTick(() => this.renderGudepMap());
            }
        },

        backFromGudep() {
            this.gudepProfile = null;
            this.$nextTick(() => this.renderMainMap());
        },

        filteredRows() {
            const term = this.tableSearch.trim().toLowerCase();
            const isKwarcab = Boolean(this.profile?.is_kwarcab);
            const list = [...(isKwarcab ? (this.profile?.kwarran_list || []) : (this.profile?.gudep_list || []))];

            const filtered = !term
                ? list
                : list.filter(r => {
                    if (isKwarcab) {
                        return String(r.name_instansi || '').toLowerCase().includes(term)
                            || String(r.wilayah || '').toLowerCase().includes(term)
                            || String(r.addr_instansi || '').toLowerCase().includes(term)
                            || String(r.telp_instansi || '').toLowerCase().includes(term);
                    }

                    return String(r.name_gudep || '').toLowerCase().includes(term)
                        || String(r.no_gudep_pa || '').toLowerCase().includes(term)
                        || String(r.no_gudep_pi || '').toLowerCase().includes(term)
                        || String(r.st_pangkalan || '').toLowerCase().includes(term)
                        || String(r.jenjang || '').toLowerCase().includes(term);
                });

            if (!isKwarcab) {
                filtered.sort((a, b) => {
                    const countDiff = Number(b.jumlah_anggota || 0) - Number(a.jumlah_anggota || 0);
                    if (countDiff !== 0) return countDiff;
                    const aAktif = String(a.st_aktif || '').toUpperCase() === 'AKTIF' ? 0 : 1;
                    const bAktif = String(b.st_aktif || '').toUpperCase() === 'AKTIF' ? 0 : 1;
                    if (aAktif !== bAktif) return aAktif - bAktif;
                    return String(a.name_gudep || '').localeCompare(String(b.name_gudep || ''));
                });
            }

            return filtered;
        },

        totalPages() {
            return Math.max(1, Math.ceil(this.filteredRows().length / this.pageSize));
        },

        paginatedRows() {
            const rows = this.filteredRows();
            const start = (this.currentPage - 1) * this.pageSize;
            return rows.slice(start, start + this.pageSize);
        },

        paginationSummary() {
            const total = this.filteredRows().length;
            if (total === 0) return 'Showing 0 of 0 entries';
            const start = ((this.currentPage - 1) * this.pageSize) + 1;
            const end = Math.min(total, this.currentPage * this.pageSize);
            return `Showing ${start} to ${end} of ${total} entries`;
        },

        filteredGudepAnggota() {
            const rows = this.gudepProfile?.anggota || [];
            const term = this.anggotaSearch.trim().toLowerCase();
            if (!term) return rows;
            return rows.filter((ag) =>
                String(ag.name_anggota || '').toLowerCase().includes(term)
                || String(ag.no_nia || '').toLowerCase().includes(term)
                || String(ag.jenjang || '').toLowerCase().includes(term)
            );
        },

        totalGudepAnggotaPages() {
            return Math.max(1, Math.ceil(this.filteredGudepAnggota().length / Math.max(1, Number(this.anggotaPageSize || 10))));
        },

        paginatedGudepAnggota() {
            const rows = this.filteredGudepAnggota();
            const size = Math.max(1, Number(this.anggotaPageSize || 10));
            const safePage = Math.min(this.totalGudepAnggotaPages(), Math.max(1, Number(this.anggotaPage || 1)));
            const start = (safePage - 1) * size;
            return rows.slice(start, start + size);
        },

        gudepAnggotaSummary() {
            const total = this.filteredGudepAnggota().length;
            if (total === 0) return 'Menampilkan 0 dari 0 anggota';
            const size = Math.max(1, Number(this.anggotaPageSize || 10));
            const safePage = Math.min(this.totalGudepAnggotaPages(), Math.max(1, Number(this.anggotaPage || 1)));
            const start = ((safePage - 1) * size) + 1;
            const end = Math.min(total, safePage * size);
            return `Menampilkan ${start}–${end} dari ${total} anggota`;
        },

        normalizeBogorCoords(latRaw, lngRaw) {
            let lat = parseFloat(latRaw);
            let lng = parseFloat(lngRaw);
            if (isNaN(lat) || isNaN(lng)) return null;

            if (lat >= 95 && lat <= 115 && lng >= -11 && lng <= 11) {
                [lat, lng] = [lng, lat];
            }
            if (lat >= 5.5 && lat <= 8.0) {
                lat = -lat;
            }

            if (lat < -7.5 || lat > -5.8 || lng < 106.0 || lng > 107.6) {
                return null;
            }

            return [lat, lng];
        },

        renderMainMap() {
            const el = document.getElementById('satudata-main-map');
            if (!el || typeof L === 'undefined' || this.loading || this.gudepProfile) return;

            if (!mainMap) {
                mainMap = L.map(el, { preferCanvas: true }).setView([-6.54, 106.79], 10);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(mainMap);
                mainMarkers = L.layerGroup().addTo(mainMap);
            } else {
                setTimeout(() => mainMap.invalidateSize(), 100);
            }

            mainMarkers.clearLayers();
            const isKwarcab = Boolean(this.profile?.is_kwarcab);
            const rows = isKwarcab ? (this.profile?.kwarran_list || []) : (this.profile?.gudep_list || []);
            const bounds = [];

            rows.slice(0, 1000).forEach(r => {
                const coords = this.normalizeBogorCoords(r.gps_lat, r.gps_long);
                if (coords) {
                    const [lat, lng] = coords;
                    bounds.push([lat, lng]);
                    const label = isKwarcab ? r.name_instansi : r.name_gudep;
                    const marker = L.circleMarker([lat, lng], {
                        radius: isKwarcab ? 6 : 5,
                        color: '#FFFFFF',
                        weight: 1.5,
                        fillColor: isKwarcab ? '#F59E0B' : '#10B981',
                        fillOpacity: 0.9,
                    }).bindPopup(`<div class="text-xs font-bold">${label}</div>`);
                    marker.on('click', () => {
                        if (isKwarcab) this.selectInstansi(r.id_instansi);
                        else this.selectGudep(r.id_gudep);
                    });
                    marker.addTo(mainMarkers);
                }
            });

            if (bounds.length > 1) {
                mainMap.fitBounds(bounds, { padding: [25, 25], maxZoom: 13 });
            } else if (bounds.length === 1) {
                mainMap.setView(bounds[0], 13);
            } else {
                const instCoords = this.normalizeBogorCoords(this.profile?.instansi?.gps_lat, this.profile?.instansi?.gps_long);
                if (instCoords) {
                    mainMap.setView(instCoords, 12);
                    L.circleMarker(instCoords, {
                        radius: 7,
                        color: '#FFFFFF',
                        weight: 2,
                        fillColor: '#F59E0B',
                        fillOpacity: 0.9,
                    }).bindPopup(`<div class="text-xs font-bold">${this.profile?.instansi?.name_instansi || 'Kwartir'}</div>`).addTo(mainMarkers);
                } else {
                    mainMap.setView([-6.54, 106.79], 10);
                }
            }
        },

        renderGudepMap() {},

        buildGoogleMapEmbedUrl(latRaw, lngRaw, fallbackParts) {
            const coords = this.normalizeBogorCoords(latRaw, lngRaw);
            if (coords) {
                return `https://maps.google.com/maps?q=${coords[0]},${coords[1]}&t=k&z=16&output=embed`;
            }
            const q = (fallbackParts || [])
                .map(v => String(v || '').trim())
                .filter(v => v !== '' && v !== '-')
                .join(', ') || 'Kabupaten Bogor';
            return `https://maps.google.com/maps?q=${encodeURIComponent(q)}&t=k&z=15&output=embed`;
        },

        instansiGoogleMapUrl() {
            const inst = this.profile?.instansi;
            if (!inst) return '';
            return this.buildGoogleMapEmbedUrl(inst.gps_lat, inst.gps_long, [
                inst.name_instansi,
                inst.addr_instansi,
                'Kabupaten Bogor',
            ]);
        },

        gudepGoogleMapUrl() {
            const gd = this.gudepProfile?.gudep;
            if (!gd) return '';
            return this.buildGoogleMapEmbedUrl(gd.gps_lat, gd.gps_long, [
                gd.st_pangkalan || gd.name_gudep,
                gd.str_desa,
                gd.str_kec,
                'Kabupaten Bogor',
            ]);
        },

        exportCsv() {
            const rows = this.filteredRows();
            if (!rows.length) return;
            const keys = Object.keys(rows[0]);
            const csv = [keys.join(','), ...rows.map(r => keys.map(k => `"${String(r[k] ?? '').replace(/"/g, '""')}"`).join(','))].join('\n');
            const a = document.createElement('a');
            a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
            a.download = 'satu-data-smartscout.csv';
            a.click();
        },
    };
}
</script>
@endpush
@endsection
