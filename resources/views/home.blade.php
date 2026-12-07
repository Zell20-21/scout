@extends('layouts.app')

@section('title', 'Smart Scout')

@section('content')
<div
    x-data="scoutApp()"
    x-init="initApp()"
    @keydown.escape.window="closeAllModals()"
    @keydown.arrow-left.window="if (leaderModalOpen) { stepLeader(-1); }"
    @keydown.arrow-right.window="if (leaderModalOpen) { stepLeader(1); }"
    class="min-h-[100dvh] flex flex-col overflow-x-clip bg-scout-950 text-scout-100"
>

    <!-- ================= FLOATING ADAPTIVE FROSTED-GLASS NAVBAR (HEADROOM AUTO-HIDE) ================= -->
    @php
        $navItems = [
            ['id' => 'hero', 'label' => 'Beranda'],
            ['id' => 'pimpinan', 'label' => 'Pimpinan'],
            ['id' => 'wilayah', 'label' => 'Wilayah & Kwarran'],
            ['id' => 'satudata', 'label' => 'Satu Data'],
            ['id' => 'kontak', 'label' => 'Kontak'],
        ];
    @endphp
    <header
        x-ref="siteHeader"
        @focusin="if ($event.target && $event.target.matches && $event.target.matches(':focus-visible')) { navHidden = false; }"
        @click.outside="mobileMenuOpen = false"
        :class="navHidden && !mobileMenuOpen ? 'is-nav-hidden' : ''"
        class="scout-nav-header scout-safe-header fixed top-0 inset-x-0 z-40 pointer-events-none"
    >
        <div
            :class="{ 'is-scrolled': navScrolled, 'is-over-hero': !navScrolled }"
            class="scout-nav-shell is-over-hero pointer-events-auto w-full lg:w-fit max-w-7xl mx-auto rounded-2xl px-2 sm:px-2.5 min-h-[52px] sm:min-h-[54px] py-1 flex items-center justify-end lg:justify-center gap-2 sm:gap-3"
        >
            <!-- Desktop Single-Line Tactile Navigation Rail with Sliding Active Pill -->
            <nav
                x-ref="desktopNav"
                class="relative hidden lg:flex items-center gap-0.5 text-[13px] font-semibold"
                aria-label="Navigasi Utama"
            >
                <span x-ref="navIndicator" class="scout-nav-indicator" aria-hidden="true"></span>
                @foreach($navItems as $nav)
                    <a
                        href="#{{ $nav['id'] }}"
                        data-nav-id="{{ $nav['id'] }}"
                        @click.prevent="selectNavSection('{{ $nav['id'] }}')"
                        :aria-current="activeSection === '{{ $nav['id'] }}' ? 'location' : false"
                        :class="activeSection === '{{ $nav['id'] }}'
                            ? 'text-white'
                            : 'text-white/75 hover:text-white hover:bg-white/[0.08]'"
                        class="scout-nav-link inline-flex items-center justify-center min-h-[38px] lg:px-3 xl:px-4 py-2 rounded-[0.6875rem] whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400"
                    >
                        <span>{{ $nav['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <!-- Right Persistent Action + Mobile/Tablet Menu Trigger (Zero Collision at 320px) -->
            <div class="flex items-center gap-1.5 sm:gap-2 flex-shrink-0">
                @auth
                    <a
                        href="{{ route('dashboard') }}"
                        data-route-veil="login"
                        data-veil-title="Dashboard e-Pandu"
                        data-veil-subtitle="Membuka ruang kerja pengurus..."
                        class="scout-nav-cta group inline-flex items-center justify-center gap-1.5 sm:gap-2 min-h-[42px] px-3 sm:px-4 py-2 rounded-xl text-xs font-extrabold tracking-tight bg-amberScout-400 hover:bg-amberScout-200 text-scout-950 whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400"
                    >
                        <span>Dashboard</span>
                        <svg class="w-3.5 h-3.5 hidden sm:block transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                @else
                    <a
                        href="{{ route('portal.login.form') }}"
                        data-navbar-login
                        data-route-veil="login"
                        data-veil-title="Portal e-Pandu"
                        data-veil-subtitle="Membuka halaman autentikasi pengurus..."
                        class="scout-nav-cta group inline-flex items-center justify-center gap-1.5 sm:gap-2 min-h-[42px] px-3 sm:px-4 py-2 rounded-xl text-xs font-extrabold tracking-tight bg-amberScout-400 hover:bg-amberScout-200 text-scout-950 whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400"
                    >
                        <svg class="w-3.5 h-3.5 hidden sm:block transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                        </svg>
                        <span class="sm:hidden">Masuk</span>
                        <span class="hidden sm:inline">Masuk e-Pandu</span>
                    </a>
                @endauth

                <button
                    type="button"
                    @click="mobileMenuOpen = !mobileMenuOpen; if (mobileMenuOpen) { navHidden = false; }"
                    :aria-expanded="mobileMenuOpen"
                    aria-controls="mobile-nav-menu"
                    :aria-label="mobileMenuOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                    class="lg:hidden inline-flex items-center justify-center gap-2 min-w-[44px] min-h-[42px] px-2.5 sm:px-3.5 py-2 rounded-xl border border-white/25 bg-white/10 text-white hover:bg-white/20 text-xs font-bold transition-all active:scale-[0.96] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400"
                >
                    <span class="flex flex-col items-center justify-center gap-[4px] w-4 h-4" aria-hidden="true">
                        <span
                            class="scout-menu-bar"
                            :class="mobileMenuOpen ? 'translate-y-[5.75px] rotate-45' : ''"
                        ></span>
                        <span
                            class="scout-menu-bar"
                            :class="mobileMenuOpen ? 'opacity-0 scale-x-0' : ''"
                        ></span>
                        <span
                            class="scout-menu-bar"
                            :class="mobileMenuOpen ? '-translate-y-[5.75px] -rotate-45' : ''"
                        ></span>
                    </span>
                    <span class="hidden min-[380px]:inline" x-text="mobileMenuOpen ? 'Tutup' : 'Menu'">Menu</span>
                </button>
            </div>

            <!-- Integrated Reading Progress Hairline (Visible Below Hero) -->
            <div class="scout-nav-progress" aria-hidden="true">
                <div x-ref="navProgressFill" class="scout-nav-progress-fill"></div>
            </div>
        </div>

        <!-- Glass Mobile & Tablet Navigation Drawer (2-Col on Tablet, Bounded Height for Landscape Phones) -->
        <nav
            id="mobile-nav-menu"
            x-show="mobileMenuOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.98]"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 -translate-y-2 scale-[0.98]"
            aria-label="Navigasi Mobile dan Tablet"
            class="lg:hidden pointer-events-auto max-w-7xl mx-auto mt-2.5 rounded-2xl border bg-scout-950/95 border-white/15 text-white shadow-[0_24px_52px_-16px_rgba(0,0,0,0.68)] backdrop-blur-2xl p-2.5 sm:p-3 max-h-[calc(100dvh-5.5rem)] overflow-y-auto overscroll-contain"
        >
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1 sm:gap-1.5">
                @foreach($navItems as $nav)
                    <a
                        href="#{{ $nav['id'] }}"
                        @click.prevent="selectNavSection('{{ $nav['id'] }}'); mobileMenuOpen = false"
                        :aria-current="activeSection === '{{ $nav['id'] }}' ? 'location' : false"
                        :class="navScrolled
                            ? (activeSection === '{{ $nav['id'] }}' ? 'bg-white text-scout-950 font-bold shadow-sm border border-scout-200/80' : 'text-scout-800 hover:bg-scout-950/[0.04] font-semibold border border-transparent')
                            : (activeSection === '{{ $nav['id'] }}' ? 'bg-white/15 text-white font-bold border border-white/15' : 'text-white/80 hover:bg-white/[0.08] font-semibold border border-transparent')"
                        class="flex items-center justify-between min-h-[46px] px-4 rounded-xl text-sm transition-all active:scale-[0.99] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400"
                    >
                        <span class="flex items-center gap-2.5">
                            <span
                                :class="activeSection === '{{ $nav['id'] }}'
                                    ? (navScrolled ? 'bg-amberScout-500 scale-100' : 'bg-amberScout-400 scale-100')
                                    : (navScrolled ? 'bg-scout-300 scale-75' : 'bg-white/25 scale-75')"
                                class="w-1.5 h-1.5 rounded-full transition-transform"
                                aria-hidden="true"
                            ></span>
                            <span>{{ $nav['label'] }}</span>
                        </span>
                        <svg
                            :class="activeSection === '{{ $nav['id'] }}' ? 'opacity-90 translate-x-0' : 'opacity-35 -translate-x-0.5'"
                            class="w-3.5 h-3.5 transition-all"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                @endforeach
            </div>

            <div
                :class="navScrolled ? 'border-scout-200/80 text-stone-600' : 'border-white/10 text-scout-300'"
                class="mt-2.5 pt-2.5 border-t px-2 flex flex-wrap items-center justify-between gap-2 text-[11px] font-semibold"
            >
                <span>Kwarcab Gerakan Pramuka Kabupaten Bogor</span>
                <a
                    href="{{ route('export.csv') }}"
                    @click="mobileMenuOpen = false"
                    class="inline-flex items-center gap-1 font-bold text-amberScout-200 hover:text-white underline underline-offset-4 py-1"
                >
                    <span>Unduh CSV 40 Kwarran</span>
                </a>
            </div>
        </nav>
    </header>

    <!-- ================= MAIN CONTENT SECTIONS ================= -->
    <main id="main-content" class="flex-1 w-full max-w-full">
        @include('partials.hero')
        @include('partials.pimpinan')
        @include('partials.wilayah')
        @include('partials.satudata')
        {{-- @include('partials.epusda') --}}
        @include('partials.kontak')
    </main>

    <!-- ================= DELIBERATE INSTITUTIONAL COLOPHON FOOTER ================= -->
    <footer class="bg-scout-950 text-white border-t border-white/10">
        <div class="scout-footer-safe max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 sm:pt-12 lg:pt-14">

            <!-- Tier 1: Institutional Masthead & Inline Utility Navigation -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-7 lg:gap-8 pb-8 sm:pb-10 border-b border-white/10">
                <div class="flex items-start sm:items-center gap-3.5 sm:gap-4 max-w-lg">
                    <img
                        src="{{ asset('images/logo-smart-scout.png') }}"
                        alt="Logo Smart Scout"
                        width="64"
                        height="100"
                        loading="lazy"
                        class="h-16 sm:h-20 w-auto object-contain flex-shrink-0 drop-shadow-[0_6px_16px_rgba(0,0,0,0.45)]"
                    >
                    <div class="space-y-1 min-w-0">
                        <div class="flex flex-wrap items-baseline gap-1.5 leading-none">
                            <span class="text-lg font-extrabold tracking-[-0.025em] text-white">Smart</span>
                            <span class="text-lg font-extrabold tracking-[-0.025em] text-amberScout-400">Scout</span>
                            <span class="text-xs font-semibold text-scout-400 sm:ml-1">Kabupaten Bogor</span>
                        </div>
                        <p class="text-xs text-scout-300 leading-relaxed">
                            Portal Satu Data Kwartir Cabang Gerakan Pramuka Kabupaten Bogor bersama Diskominfo Kabupaten Bogor.
                        </p>
                    </div>
                </div>

                <!-- KOMTI Credit -->
                <div class="flex flex-col sm:flex-row sm:items-center gap-3.5 sm:gap-4 text-xs">
                    <img
                        src="{{ asset('images/logo-komti.png') }}"
                        alt="Logo KOMTI Kwarcab Kabupaten Bogor"
                        width="160"
                        height="72"
                        loading="lazy"
                        class="h-11 sm:h-12 w-auto object-contain flex-shrink-0 self-start sm:self-center"
                    >
                    <div class="space-y-0.5 leading-snug">
                        <div class="text-scout-200 font-semibold">Bidang Komunikasi dan Teknologi Informasi</div>
                        <div class="text-scout-300">Kwarcab Kabupaten Bogor</div>
                        <div class="text-scout-400">Copyright &copy; 2025 - {{ date('Y') }}</div>
                    </div>
                </div>
            </div>

            <!-- Tier 2: Centered Institutional Colophon -->
            <div class="pt-6 sm:pt-7 flex items-center justify-center text-center text-xs text-scout-400">
                <div class="flex flex-col sm:flex-row sm:items-center justify-center gap-y-1.5 sm:gap-x-5">
                    <span>Gedung Graha Pandu, Komplek Pemkab Bogor, Cibinong</span>
                    <span class="hidden sm:inline text-white/20" aria-hidden="true">|</span>
                    <a href="mailto:sekretariat@pramukakabbogor.or.id" class="text-scout-200 hover:text-white transition-colors break-all sm:break-normal">
                        kwarcabkabupatenbogor@gmail.com
                    </a>
                </div>
            </div>

        </div>
    </footer>

    <!-- ================= MODAL: HARMONIZED EDITORIAL LEADER PROFILE SHEET (BOTTOM SHEET ON PHONE + SWIPE) ================= -->
    <div
        x-show="leaderModalOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        role="dialog"
        aria-modal="true"
        aria-labelledby="leader-modal-title"
        class="fixed inset-0 z-50 overflow-y-auto overscroll-contain flex items-end sm:items-center justify-center p-0 sm:p-6 bg-scout-950/65 backdrop-blur-sm"
    >
        <div
            @click.outside="closeLeaderModal()"
            @touchstart.passive="onLeaderTouchStart($event)"
            @touchend.passive="onLeaderTouchEnd($event)"
            x-show="leaderModalOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-6 sm:translate-y-3 sm:scale-[0.96]"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-6 sm:translate-y-2 sm:scale-[0.97]"
            :class="leaderShowcasePulse ? 'is-pulsing' : ''"
            class="leader-showcase-card relative max-w-3xl w-full max-h-[92dvh] overflow-y-auto overscroll-contain rounded-t-2xl sm:rounded-2xl bg-white text-scout-950 border-t sm:border border-scout-200/90 shadow-[0_32px_72px_-20px_rgba(23,17,12,0.36)] sm:my-auto"
        >
            <!-- Subtle Editorial Top Gold Beam -->
            <div class="showcase-gold-beam absolute top-0 inset-x-0 h-[2.5px] bg-gradient-to-r from-scout-800 via-amberScout-500 to-amberScout-400 z-20" aria-hidden="true"></div>

            <div class="grid grid-cols-1 md:grid-cols-12 items-stretch">
                <!-- Left 5 Columns: Seamless Archival Studio Portrait Wing (Direct Child Img -> Zero White Box) -->
                <div class="leader-modal-stage md:col-span-5 relative h-52 sm:h-64 md:h-auto md:min-h-[400px] pt-5 sm:pt-7 md:pt-8 overflow-hidden flex items-end justify-center border-b md:border-b-0 md:border-r border-scout-200/80 select-none">
                    <template x-if="selectedLeader.portraitUrl">
                        <img
                            :src="selectedLeader.portraitUrl"
                            :alt="selectedLeader.nama ? ('Potret Resmi ' + selectedLeader.nama) : 'Potret Pimpinan'"
                            class="leader-modal-photo showcase-portrait-reveal w-full h-full max-h-[210px] sm:max-h-[260px] md:max-h-[370px] object-contain object-bottom"
                        >
                    </template>
                    <template x-if="!selectedLeader.portraitUrl">
                        <div class="my-auto w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-scout-950 text-amberScout-200 flex items-center justify-center text-xl sm:text-2xl font-extrabold" x-text="selectedLeader.initials || 'KB'"></div>
                    </template>
                </div>

                <!-- Right 7 Columns: Clean Architectural Dossier Content -->
                <div class="scout-sheet-safe md:col-span-7 p-5 sm:p-7 md:p-8 flex flex-col justify-between gap-5 sm:gap-6 bg-white">
                    <div class="space-y-4 sm:space-y-5">
                        <!-- Quiet Orientation Bar + Single Close Control -->
                        <div class="showcase-stagger showcase-stagger-1 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2 text-xs min-w-0">
                                <span
                                    class="font-mono font-bold text-scout-900 tabular-nums flex-shrink-0"
                                    x-text="String((activeLeaderIndex >= 0 ? activeLeaderIndex : 0) + 1).padStart(2, '0') + ' / ' + String(allLeaders.length || 6).padStart(2, '0')"
                                ></span>
                                <span class="text-scout-300" aria-hidden="true">&middot;</span>
                                <span
                                    class="font-semibold text-scout-600 truncate"
                                    x-text="selectedLeader.unitLabel || 'Kwarcab Kab. Bogor'"
                                ></span>
                            </div>

                            <button
                                x-ref="leaderModalCloseBtn"
                                type="button"
                                @click="closeLeaderModal()"
                                aria-label="Tutup profil pimpinan"
                                class="w-11 h-11 sm:w-9 sm:h-9 rounded-full bg-canvas hover:bg-scout-950 border border-scout-200 hover:border-scout-950 text-scout-700 hover:text-white flex items-center justify-center flex-shrink-0 transition-all active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-scout-800"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <!-- Authoritative Name & Official Role (Shown Once) -->
                        <div class="showcase-stagger showcase-stagger-2 space-y-1">
                            <h3
                                id="leader-modal-title"
                                class="text-xl sm:text-2xl md:text-[1.7rem] font-extrabold text-scout-950 tracking-[-0.025em] leading-[1.18]"
                                x-text="selectedLeader.nama"
                            ></h3>
                            <p
                                class="text-sm sm:text-base font-bold text-scout-700 leading-snug"
                                x-text="selectedLeader.jabatan"
                            ></p>
                        </div>

                        <!-- Hairline Institutional Ledger (Zero Nested Boxes) -->
                        <dl class="showcase-stagger showcase-stagger-3 grid grid-cols-2 gap-4 py-3.5 sm:py-4 border-y border-scout-200/80">
                            <div class="min-w-0">
                                <dt class="text-[11px] font-semibold text-stone-500">Unsur Pimpinan</dt>
                                <dd class="mt-1 text-xs sm:text-sm font-bold text-scout-950 leading-snug" x-text="selectedLeader.unitFullName || selectedLeader.unitLabel || '-'"></dd>
                            </div>
                            <div class="min-w-0">
                                <dt class="text-[11px] font-semibold text-stone-500">Masa Bakti</dt>
                                <dd class="mt-1 text-xs sm:text-sm font-bold text-scout-950 tabular-nums" x-text="selectedLeader.periode || '-'"></dd>
                            </div>
                        </dl>

                        <!-- Honest Profile Summary -->
                        <div class="showcase-stagger showcase-stagger-4 space-y-1.5">
                            <p class="text-xs font-bold text-scout-900">Profil Singkat</p>
                            <p
                                :class="selectedLeader.bio ? 'text-stone-700' : 'text-stone-500'"
                                class="text-[13px] sm:text-sm leading-relaxed"
                                x-text="selectedLeader.bio || 'Catatan biografi resmi pimpinan sedang dalam penyelarasan arsip Kwartir Cabang Gerakan Pramuka Kabupaten Bogor.'"
                            ></p>
                        </div>
                    </div>

                    <!-- Contextual Previous / Next Leader Navigation (Names Visible, Touch-Sized) -->
                    <div class="showcase-stagger showcase-stagger-5 pt-3.5 sm:pt-4 border-t border-scout-100 grid grid-cols-2 gap-2.5 sm:gap-3">
                        <button
                            type="button"
                            @click="stepLeader(-1)"
                            class="group/nav text-left min-h-[48px] px-2.5 sm:px-3 py-2 rounded-xl bg-canvas/70 sm:bg-transparent hover:bg-canvas border border-scout-200/60 sm:border-transparent hover:border-scout-200/80 transition-all active:scale-[0.98] min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-scout-800"
                        >
                            <span class="flex items-center gap-1 text-[11px] font-semibold text-stone-500 group-hover/nav:text-scout-700">
                                <svg class="w-3.5 h-3.5 flex-shrink-0 transition-transform duration-200 group-hover/nav:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M15 19l-7-7 7-7"></path>
                                </svg>
                                <span>Sebelumnya</span>
                            </span>
                            <span
                                class="mt-0.5 block text-xs font-extrabold text-scout-950 truncate"
                                x-text="adjacentLeader(-1)?.tag || '-'"
                            ></span>
                        </button>

                        <button
                            type="button"
                            @click="stepLeader(1)"
                            class="group/nav text-right min-h-[48px] px-2.5 sm:px-3 py-2 rounded-xl bg-canvas/70 sm:bg-transparent hover:bg-canvas border border-scout-200/60 sm:border-transparent hover:border-scout-200/80 transition-all active:scale-[0.98] min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-scout-800"
                        >
                            <span class="flex items-center justify-end gap-1 text-[11px] font-semibold text-stone-500 group-hover/nav:text-scout-700">
                                <span>Berikutnya</span>
                                <svg class="w-3.5 h-3.5 flex-shrink-0 transition-transform duration-200 group-hover/nav:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </span>
                            <span
                                class="mt-0.5 block text-xs font-extrabold text-scout-950 truncate"
                                x-text="adjacentLeader(1)?.tag || '-'"
                            ></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MODAL: KWARRAN DETAIL (BOTTOM SHEET ON PHONE, CENTERED DIALOG ON TABLET/DESKTOP) ================= -->
    <div
        x-show="kwarranModalOpen"
        x-cloak
        x-transition.opacity.duration.200ms
        role="dialog"
        aria-modal="true"
        aria-labelledby="kwarran-modal-title"
        class="fixed inset-0 z-50 overflow-y-auto overscroll-contain flex items-end sm:items-center justify-center p-0 sm:p-4 bg-scout-950/75 backdrop-blur-sm"
    >
        <div
            @click.outside="kwarranModalOpen = false"
            x-transition:enter="transition ease-out duration-250"
            x-transition:enter-start="opacity-0 translate-y-6 sm:translate-y-2 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            class="bg-white rounded-t-2xl sm:rounded-2xl max-w-lg w-full max-h-[90dvh] overflow-y-auto overscroll-contain shadow-2xl border-t sm:border border-scout-200 sm:my-auto"
        >
            <div class="p-5 sm:p-6 bg-scout-950 text-white flex items-start justify-between gap-4 border-b border-amberScout-400/25 sticky top-0 z-10">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-md text-[11px] font-mono font-bold bg-amberScout-400/15 text-amberScout-200 border border-amberScout-400/30 tabular-nums" x-text="selectedKwarran.kode_kwarran"></span>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-emerald-500/20 text-emerald-200 border border-emerald-400/30" x-text="selectedKwarran.status || 'Aktif'"></span>
                    </div>
                    <h3 id="kwarran-modal-title" class="text-lg sm:text-xl font-extrabold tracking-tight mt-2 uppercase text-white break-words" x-text="'KWARRAN ' + (selectedKwarran.nama || '')"></h3>
                    <p class="text-xs text-scout-300 mt-0.5" x-text="selectedKwarran.wilayah"></p>
                </div>
                <button
                    type="button"
                    @click="kwarranModalOpen = false"
                    aria-label="Tutup rincian Kwarran"
                    class="w-11 h-11 sm:w-9 sm:h-9 flex items-center justify-center rounded-xl text-scout-300 hover:bg-white/10 hover:text-white text-xl font-bold flex-shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400"
                >&times;</button>
            </div>
            <div class="scout-sheet-safe p-5 sm:p-6 space-y-4 text-xs">
                <!-- Ketua Mabiran (Kiri) & Ketua Kwarran (Kanan) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <!-- Kiri: Ketua Mabiran -->
                    <div class="p-3.5 bg-canvas rounded-xl border border-scout-200 flex items-center gap-3">
                        <div class="w-14 h-16 rounded-xl bg-scout-950/10 border border-scout-200 flex items-center justify-center flex-shrink-0 overflow-hidden">
                            <template x-if="selectedKwarran.ketua_mabiran_foto">
                                <img
                                    :src="'{{ rtrim(asset(''), '/') }}/' + String(selectedKwarran.ketua_mabiran_foto).replace(/^\/+/, '')"
                                    :alt="selectedKwarran.ketua_mabiran || 'Ketua Mabiran'"
                                    class="w-full h-full object-cover object-top"
                                    x-on:error="selectedKwarran.ketua_mabiran_foto = null"
                                >
                            </template>
                            <template x-if="!selectedKwarran.ketua_mabiran_foto">
                                <svg class="w-9 h-9 text-scout-700" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                                </svg>
                            </template>
                        </div>
                        <div class="min-w-0">
                            <span class="text-scout-600 font-bold text-[10px] uppercase tracking-wider block">Ketua Mabiran</span>
                            <div class="font-extrabold text-scout-950 text-xs sm:text-sm mt-0.5 leading-snug break-words" x-text="selectedKwarran.ketua_mabiran || '-'"></div>
                        </div>
                    </div>

                    <!-- Kanan: Ketua Kwarran -->
                    <div class="p-3.5 bg-canvas rounded-xl border border-scout-200 flex items-center gap-3">
                        <div class="w-14 h-16 rounded-xl bg-scout-950/10 border border-scout-200 flex items-center justify-center flex-shrink-0 overflow-hidden">
                            <template x-if="selectedKwarran.ketua_kwarran_foto">
                                <img
                                    :src="'{{ rtrim(asset(''), '/') }}/' + String(selectedKwarran.ketua_kwarran_foto).replace(/^\/+/, '')"
                                    :alt="selectedKwarran.ketua_kwarran || selectedKwarran.ketua || 'Ketua Kwarran'"
                                    class="w-full h-full object-cover object-top"
                                    x-on:error="selectedKwarran.ketua_kwarran_foto = null"
                                >
                            </template>
                            <template x-if="!selectedKwarran.ketua_kwarran_foto">
                                <svg class="w-9 h-9 text-scout-700" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                                </svg>
                            </template>
                        </div>
                        <div class="min-w-0">
                            <span class="text-scout-600 font-bold text-[10px] uppercase tracking-wider block">Ketua Kwarran</span>
                            <div class="font-extrabold text-scout-950 text-xs sm:text-sm mt-0.5 leading-snug break-words" x-text="selectedKwarran.ketua_kwarran || selectedKwarran.ketua || '-'"></div>
                        </div>
                    </div>
                </div>

                <!-- Keterangan Gugus Depan & Status Aktif / Tidak Aktif (Di Bawah Card Foto) -->
                <div class="p-4 bg-canvas rounded-xl border border-scout-200 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-scout-600 font-bold text-[11px] uppercase tracking-wider">Gugus Depan Tercatat</span>
                        <span class="font-extrabold text-scout-950 text-base tabular-nums" x-text="(selectedKwarran.jumlah_gudep ?? 0).toLocaleString() + ' Pangkalan'"></span>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <div class="p-2.5 rounded-xl bg-emerald-50 border border-emerald-200">
                            <div class="text-[10px] font-bold text-emerald-700 uppercase">Gudep Aktif</div>
                            <div class="font-extrabold text-emerald-900 text-sm mt-0.5 tabular-nums" x-text="(selectedKwarran.gudep_aktif ?? 0).toLocaleString() + ' Pangkalan'"></div>
                        </div>
                        <div class="p-2.5 rounded-xl bg-stone-100 border border-stone-200">
                            <div class="text-[10px] font-bold text-stone-600 uppercase">Gudep Tidak Aktif</div>
                            <div class="font-extrabold text-stone-800 text-sm mt-0.5 tabular-nums" x-text="(selectedKwarran.gudep_tidak_aktif ?? 0).toLocaleString() + ' Pangkalan'"></div>
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-canvas rounded-xl border border-scout-200 space-y-2.5">
                    <div class="flex items-center justify-between gap-2 text-xs">
                        <span class="font-medium text-stone-600">Telepon Sekretariat</span>
                        <span class="font-bold text-scout-950 tabular-nums text-right" x-text="selectedKwarran.telepon || '-'"></span>
                    </div>
                    <div class="pt-2 border-t border-scout-200 text-xs text-stone-700 leading-relaxed">
                        <span class="font-medium text-stone-600">Alamat: </span>
                        <span x-text="selectedKwarran.alamat_kantor || '-'"></span>
                    </div>
                </div>

                <div class="pt-1 flex justify-end">
                    <button
                        type="button"
                        @click="kwarranModalOpen = false"
                        class="w-full sm:w-auto min-h-[44px] px-5 py-2.5 rounded-xl bg-scout-950 hover:bg-scout-800 text-white font-bold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-scout-700"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    const RAW_KWARRANS = @json($kwarrans);
    const GEOJSON_SCRIPT_URL = "{{ asset('js/bogor-kecamatan.js') }}";
    const MAX_GUDEP_COUNT = {{ (int) ($stats['max_gudep'] ?? 1) }};

    // Keep all Leaflet instances strictly OUTSIDE Alpine.js reactive Proxy state.
    // Proxying L.Map / L.Marker breaks Leaflet zoom/pan re-projection and layer identity checks.
    const scoutMapRuntime = {
        map: null,
        markerGroup: null,
        markerByCode: {},
        kecamatanLayer: null,
        kabupatenLayer: null,
        polygonMap: {},
    };

    function isPointInRing(lng, lat, ring) {
        let inside = false;
        for (let i = 0, j = ring.length - 1; i < ring.length; j = i++) {
            const xi = ring[i][0];
            const yi = ring[i][1];
            const xj = ring[j][0];
            const yj = ring[j][1];
            const intersects = ((yi > lat) !== (yj > lat))
                && (lng < ((xj - xi) * (lat - yi)) / (yj - yi) + xi);
            if (intersects) {
                inside = !inside;
            }
        }
        return inside;
    }

    function isPointInGeometry(lat, lng, geometry) {
        if (!geometry || !geometry.coordinates) return false;
        const polygons = geometry.type === 'Polygon'
            ? [geometry.coordinates]
            : (geometry.type === 'MultiPolygon' ? geometry.coordinates : []);

        for (let p = 0; p < polygons.length; p++) {
            const rings = polygons[p];
            if (!rings.length) continue;
            if (isPointInRing(lng, lat, rings[0])) {
                let inHole = false;
                for (let h = 1; h < rings.length; h++) {
                    if (isPointInRing(lng, lat, rings[h])) {
                        inHole = true;
                        break;
                    }
                }
                if (!inHole) return true;
            }
        }
        return false;
    }

    function getGuaranteedInteriorPoint(layer) {
        const bounds = layer.getBounds();
        const center = bounds.getCenter();
        const geom = layer.feature?.geometry;

        if (!geom || isPointInGeometry(center.lat, center.lng, geom)) {
            return { lat: center.lat, lng: center.lng };
        }

        // For crescent/concave districts (e.g. Sukaraja around Kota Bogor),
        // scan horizontal slices across the polygon bounds to pick the widest interior midpoint.
        const south = bounds.getSouth();
        const north = bounds.getNorth();
        const west = bounds.getWest();
        const east = bounds.getEast();
        let best = { lat: center.lat, lng: center.lng, span: -1 };

        const rows = 16;
        const cols = 28;
        for (let r = 1; r < rows; r++) {
            const lat = south + ((north - south) * r) / rows;
            let runStart = -1;
            for (let c = 0; c <= cols; c++) {
                const lng = west + ((east - west) * c) / cols;
                const inside = c < cols && isPointInGeometry(lat, lng, geom);
                if (inside && runStart === -1) {
                    runStart = c;
                } else if (!inside && runStart !== -1) {
                    const span = c - runStart;
                    if (span > best.span) {
                        const midCol = (runStart + c - 1) / 2;
                        best = {
                            lat,
                            lng: west + ((east - west) * midCol) / cols,
                            span,
                        };
                    }
                    runStart = -1;
                }
            }
        }

        return { lat: best.lat, lng: best.lng };
    }

    function scoutApp() {
        return {
            navScrolled: false,
            navHidden: false,
            mobileMenuOpen: false,
            layerMenuOpen: false,
            leaderModalOpen: false,
            leaderShowcasePulse: false,
            activeLeaderIndex: -1,
            leaderTriggerEl: null,
            leaderTouchStartX: null,
            leaderTouchStartY: null,
            kwarranModalOpen: false,
            isCoarsePointer: Boolean(window.matchMedia && window.matchMedia('(pointer: coarse)').matches),
            mapScrollActive: false,
            mapLoading: true,
            mapReady: false,
            mapError: false,
            isMapFullView: false,
            activeSection: 'hero',
            activeWilayah: 'all',
            searchQuery: '',
            sortBy: 'nama',
            allLeaders: Array.isArray(window.__SCOUT_LEADERS__) ? window.__SCOUT_LEADERS__ : [],
            allKwarrans: RAW_KWARRANS,
            filteredKwarrans: RAW_KWARRANS,
            selectedLeader: {},
            selectedKwarran: {},
            activeMapKwarran: null,
            copiedField: '',

            layers: {
                batasKabupaten: true,
                batasKecamatan: true,
                titikKwarran: true,
            },

            activeLayerCount() {
                return [
                    this.layers.batasKabupaten,
                    this.layers.batasKecamatan,
                    this.layers.titikKwarran,
                ].filter(Boolean).length;
            },

            // High-contrast palette for clearly distinct Wilayah boundaries on the map
            wilayahColors: {
                'Wilayah I':   { border: '#1E3A8A', fill: '#1D4ED8' },
                'Wilayah II':  { border: '#7C2D12', fill: '#C2410C' },
                'Wilayah III': { border: '#14532D', fill: '#15803D' },
                'Wilayah IV':  { border: '#4C1D95', fill: '#6D28D9' },
            },

            hasValidCoordinates(item) {
                if (!item || item.latitude === null || item.latitude === undefined || item.longitude === null || item.longitude === undefined) {
                    return false;
                }
                const lat = Number(item.latitude);
                const lng = Number(item.longitude);
                if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
                    return false;
                }
                if (lat < -90 || lat > 90 || lng < -180 || lng > 180) {
                    return false;
                }
                return !(lat === 0 && lng === 0);
            },

            getWilayahInfo(wilayahName) {
                return this.wilayahColors[wilayahName] || { border: '#593A1D', fill: '#936B42' };
            },

            getGudepBarWidth(jumlah) {
                const value = Number(jumlah) || 0;
                return Math.max(6, Math.min(100, Math.round((value / Math.max(1, MAX_GUDEP_COUNT)) * 100)));
            },

            getCleanName(name) {
                return (name || '').toUpperCase().replace(/[^A-Z]/g, '');
            },

            getKwarranByName(name) {
                if (!name) return null;
                const clean = this.getCleanName(name);
                return this.allKwarrans.find((k) => this.getCleanName(k.nama) === clean);
            },

            resolveMarkerPosition(item) {
                if (!item) return null;
                const polygon = scoutMapRuntime.polygonMap[this.getCleanName(item.nama)];

                if (this.hasValidCoordinates(item)) {
                    const lat = Number(item.latitude);
                    const lng = Number(item.longitude);
                    if (!polygon || isPointInGeometry(lat, lng, polygon.feature?.geometry)) {
                        return { lat, lng, isPolygonCentroid: false };
                    }
                }

                // Fallback to guaranteed interior point inside official Kecamatan GeoJSON polygon
                // when legacy GPS is NULL or lands outside its own district (e.g. Ciseeng, Cijeruk, Sukaraja, Tenjolaya)
                if (polygon) {
                    const pt = getGuaranteedInteriorPoint(polygon);
                    return { lat: pt.lat, lng: pt.lng, isPolygonCentroid: true };
                }

                return null;
            },

            initApp() {
                if (window.location.hash || window.location.search) {
                    window.history.replaceState(null, '', window.location.pathname);
                }
                this.initNavObserver();
                this.initSectionObserver();
                this.initSmartNavbar();
                this.initLazyMapObserver();
            },

            selectNavSection(sectionId) {
                this.activeSection = sectionId;
                this.$nextTick(() => this.syncNavIndicator());
                const targetEl = document.getElementById(sectionId);
                if (targetEl) {
                    targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
                if (window.location.hash || window.location.search) {
                    window.history.replaceState(null, '', window.location.pathname);
                }
            },

            syncNavIndicator() {
                const nav = this.$refs.desktopNav;
                const indicator = this.$refs.navIndicator;
                if (!nav || !indicator) return;

                const activeLink = nav.querySelector(`[data-nav-id="${this.activeSection}"]`);
                if (!activeLink || !activeLink.offsetWidth) {
                    indicator.classList.remove('is-ready');
                    return;
                }

                indicator.style.width = `${activeLink.offsetWidth}px`;
                indicator.style.transform = `translate3d(${activeLink.offsetLeft}px, 0, 0)`;
                indicator.classList.add('is-ready');
            },

            initSmartNavbar() {
                let lastScrollY = Math.max(0, window.scrollY || window.pageYOffset || 0);
                let scrollAccum = 0;
                let lastDir = 0;
                let scrollRaf = null;
                let resizeRaf = null;

                const updateOnScroll = () => {
                    scrollRaf = null;
                    const currentY = Math.max(0, window.scrollY || window.pageYOffset || 0);
                    const maxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);

                    // Update integrated reading progress hairline directly (zero Alpine re-render churn)
                    const progressFill = this.$refs.navProgressFill;
                    if (progressFill) {
                        const progress = Math.max(0, Math.min(1, currentY / maxScroll));
                        progressFill.style.transform = `scaleX(${progress.toFixed(4)})`;
                    }

                    // Keep visible near top, when mobile drawer is open, or during keyboard focus navigation
                    const activeEl = document.activeElement;
                    const keyboardFocusedInHeader = Boolean(
                        this.$refs.siteHeader
                        && activeEl
                        && this.$refs.siteHeader.contains(activeEl)
                        && typeof activeEl.matches === 'function'
                        && activeEl.matches(':focus-visible')
                    );

                    if (currentY <= 88 || this.mobileMenuOpen || keyboardFocusedInHeader) {
                        this.navHidden = false;
                        lastScrollY = currentY;
                        scrollAccum = 0;
                        lastDir = 0;
                        return;
                    }

                    const delta = currentY - lastScrollY;
                    lastScrollY = currentY;

                    if (Math.abs(delta) < 2) return;

                    // Ignore bottom overscroll bounce
                    if (currentY >= maxScroll - 2 && delta > 0) return;

                    const dir = delta > 0 ? 1 : -1;
                    if (dir !== lastDir) {
                        scrollAccum = 0;
                        lastDir = dir;
                    }
                    scrollAccum += Math.abs(delta);

                    if (dir === 1 && scrollAccum >= 14) {
                        this.navHidden = true;
                        scrollAccum = 0;
                    } else if (dir === -1 && scrollAccum >= 8) {
                        this.navHidden = false;
                        scrollAccum = 0;
                    }
                };

                window.addEventListener('scroll', () => {
                    if (!scrollRaf) {
                        scrollRaf = window.requestAnimationFrame(updateOnScroll);
                    }
                }, { passive: true });

                window.addEventListener('resize', () => {
                    if (!resizeRaf) {
                        resizeRaf = window.requestAnimationFrame(() => {
                            resizeRaf = null;
                            if (window.innerWidth >= 1024 && this.mobileMenuOpen) {
                                this.mobileMenuOpen = false;
                            }
                            this.syncNavIndicator();
                            if (scoutMapRuntime.map) {
                                scoutMapRuntime.map.invalidateSize();
                            }
                        });
                    }
                }, { passive: true });

                window.addEventListener('orientationchange', () => {
                    setTimeout(() => {
                        this.syncNavIndicator();
                        if (scoutMapRuntime.map) {
                            scoutMapRuntime.map.invalidateSize();
                        }
                    }, 220);
                });

                this.$watch('activeSection', () => {
                    this.$nextTick(() => this.syncNavIndicator());
                });

                this.$nextTick(() => this.syncNavIndicator());
                if (document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(() => this.syncNavIndicator());
                }
                updateOnScroll();
            },

            closeAllModals() {
                this.closeLeaderModal();
                this.kwarranModalOpen = false;
                this.layerMenuOpen = false;
                this.mobileMenuOpen = false;
            },

            initNavObserver() {
                const sentinel = document.getElementById('hero-nav-sentinel');
                if (!sentinel || !('IntersectionObserver' in window)) {
                    this.navScrolled = true;
                    return;
                }

                const navObserver = new IntersectionObserver(
                    (entries) => {
                        entries.forEach((entry) => {
                            this.navScrolled = !entry.isIntersecting;
                        });
                    },
                    { threshold: 0.02 }
                );
                navObserver.observe(sentinel);
            },

            initSectionObserver() {
                const sectionIds = ['hero', 'pimpinan', 'wilayah', 'satudata', 'epusda', 'kontak'];
                if (!('IntersectionObserver' in window)) return;

                const observer = new IntersectionObserver(
                    (entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                this.activeSection = entry.target.id;
                            }
                        });
                    },
                    { rootMargin: '-28% 0px -56% 0px', threshold: 0.05 }
                );

                sectionIds.forEach((id) => {
                    const el = document.getElementById(id);
                    if (el) observer.observe(el);
                });
            },

            /* Creative True Lazy Load: defer 2.92MB GeoJSON until #wilayah approaches viewport */
            initLazyMapObserver() {
                const wilayahEl = document.getElementById('wilayah');
                if (!wilayahEl || !('IntersectionObserver' in window)) {
                    this.loadMapAssetsAndInit();
                    return;
                }

                const mapObserver = new IntersectionObserver(
                    (entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                mapObserver.disconnect();
                                this.loadMapAssetsAndInit();
                            }
                        });
                    },
                    { rootMargin: '360px 0px' }
                );

                mapObserver.observe(wilayahEl);
            },

            loadMapAssetsAndInit() {
                if (this.mapReady || scoutMapRuntime.map) return;
                this.mapLoading = true;
                this.mapError = false;

                const loadGeoJson = typeof window.loadScoutScriptOnce === 'function'
                    ? window.loadScoutScriptOnce(GEOJSON_SCRIPT_URL)
                    : Promise.resolve();

                loadGeoJson
                    .then(() => this.waitForLeafletAndMount(0))
                    .catch(() => {
                        this.mapError = true;
                        this.waitForLeafletAndMount(0);
                    });
            },

            waitForLeafletAndMount(attempts) {
                if (typeof window.L !== 'undefined') {
                    this.initMap();
                    return;
                }
                if (attempts < 45) {
                    setTimeout(() => this.waitForLeafletAndMount(attempts + 1), 100);
                } else {
                    this.mapLoading = false;
                    this.mapError = true;
                }
            },

            initMap() {
                if (scoutMapRuntime.map) return;
                const mapCenter = [-6.55, 106.80];
                const initialZoom = window.innerWidth < 640 ? 9 : 10;

                const map = L.map('scoutMap', {
                    zoomControl: false,
                    scrollWheelZoom: false,
                }).setView(mapCenter, initialZoom);

                scoutMapRuntime.map = map;
                scoutMapRuntime.markerGroup = L.layerGroup().addTo(map);

                map.on('click', () => {
                    map.scrollWheelZoom.enable();
                    this.mapScrollActive = true;
                });

                L.control.zoom({ position: 'topleft' }).addTo(map);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 18,
                    attribution: '&copy; OpenStreetMap contributors | Smart Scout Bogor',
                }).addTo(map);

                this.renderKabupatenBoundary();
                this.renderKecamatanBoundaries();
                this.renderMapMarkers(this.filteredKwarrans);

                this.mapReady = true;
                this.mapLoading = false;

                if (this.activeWilayah !== 'all') {
                    this.updateGeoJsonStyles();
                    this.fitActiveWilayahBounds();
                }
            },

            fitActiveWilayahBounds() {
                const map = scoutMapRuntime.map;
                const kecLayer = scoutMapRuntime.kecamatanLayer;
                if (!map || !kecLayer) return;

                if (this.activeWilayah === 'all') {
                    this.resetMapView();
                    return;
                }

                const bounds = L.latLngBounds();
                let found = false;
                kecLayer.eachLayer((layer) => {
                    const kw = this.getKwarranByName(layer.feature?.properties?.name);
                    if (kw && kw.wilayah === this.activeWilayah) {
                        bounds.extend(layer.getBounds());
                        found = true;
                    }
                });

                if (found) {
                    map.fitBounds(bounds, { padding: [36, 36] });
                }
            },

            disableMapScrollZoom() {
                if (scoutMapRuntime.map && this.mapScrollActive) {
                    scoutMapRuntime.map.scrollWheelZoom.disable();
                    this.mapScrollActive = false;
                }
            },

            renderKabupatenBoundary() {
                const map = scoutMapRuntime.map;
                if (!map || !window.BOGOR_KECAMATAN_GEOJSON) return;

                const edgeMap = new Map();
                const ptKey = (pt) => `${Number(pt[0]).toFixed(5)},${Number(pt[1]).toFixed(5)}`;
                const addRing = (ring) => {
                    for (let i = 0; i < ring.length - 1; i++) {
                        const a = ring[i];
                        const b = ring[i + 1];
                        const ka = ptKey(a);
                        const kb = ptKey(b);
                        if (ka === kb) continue;
                        const edgeKey = ka < kb ? `${ka}|${kb}` : `${kb}|${ka}`;
                        const existing = edgeMap.get(edgeKey);
                        if (existing) {
                            existing.count += 1;
                        } else {
                            edgeMap.set(edgeKey, {
                                count: 1,
                                ka,
                                kb,
                                latlngA: [Number(a[1]), Number(a[0])],
                                latlngB: [Number(b[1]), Number(b[0])],
                            });
                        }
                    }
                };

                (window.BOGOR_KECAMATAN_GEOJSON.features || []).forEach((feature) => {
                    const geom = feature?.geometry;
                    if (!geom) return;
                    const polys = geom.type === 'Polygon' ? [geom.coordinates] : (geom.type === 'MultiPolygon' ? geom.coordinates : []);
                    polys.forEach((poly) => (poly || []).forEach((ring) => addRing(ring)));
                });

                // Ambil hanya segmen terluar (count === 1), lalu rangkai menjadi polyline kontinu
                const adj = new Map();
                const outerEdges = [];
                edgeMap.forEach((e) => {
                    if (e.count === 1) {
                        const idx = outerEdges.length;
                        outerEdges.push(e);
                        if (!adj.has(e.ka)) adj.set(e.ka, []);
                        if (!adj.has(e.kb)) adj.set(e.kb, []);
                        adj.get(e.ka).push(idx);
                        adj.get(e.kb).push(idx);
                    }
                });

                const used = new Uint8Array(outerEdges.length);
                const chains = [];
                for (let i = 0; i < outerEdges.length; i++) {
                    if (used[i]) continue;
                    used[i] = 1;
                    const first = outerEdges[i];
                    const chain = [first.latlngA, first.latlngB];
                    let currKey = first.kb;

                    while (true) {
                        const neighbors = adj.get(currKey) || [];
                        let nextIdx = -1;
                        for (let j = 0; j < neighbors.length; j++) {
                            if (!used[neighbors[j]]) {
                                nextIdx = neighbors[j];
                                break;
                            }
                        }
                        if (nextIdx === -1) break;
                        used[nextIdx] = 1;
                        const edge = outerEdges[nextIdx];
                        if (edge.ka === currKey) {
                            chain.push(edge.latlngB);
                            currKey = edge.kb;
                        } else {
                            chain.push(edge.latlngA);
                            currKey = edge.ka;
                        }
                    }
                    chains.push(chain);
                }

                if (scoutMapRuntime.kabupatenLayer) {
                    map.removeLayer(scoutMapRuntime.kabupatenLayer);
                }
                scoutMapRuntime.kabupatenLayer = L.polyline(chains, {
                    color: '#17110C',
                    weight: 2.8,
                    opacity: 0.78,
                    dashArray: '5, 5',
                    interactive: false,
                }).addTo(map);
            },

            renderKecamatanBoundaries() {
                const map = scoutMapRuntime.map;
                if (!map || !window.BOGOR_KECAMATAN_GEOJSON) return;
                if (scoutMapRuntime.kecamatanLayer) {
                    map.removeLayer(scoutMapRuntime.kecamatanLayer);
                }
                scoutMapRuntime.polygonMap = {};

                scoutMapRuntime.kecamatanLayer = L.geoJSON(window.BOGOR_KECAMATAN_GEOJSON, {
                    style: (feature) => {
                        const name = feature?.properties?.name || '';
                        const kwarran = this.getKwarranByName(name);
                        const wilayah = kwarran ? kwarran.wilayah : 'Wilayah I';
                        const color = this.getWilayahInfo(wilayah);
                        const isActive = this.activeWilayah === 'all' || this.activeWilayah === wilayah;

                        return {
                            weight: isActive ? 2 : 1.15,
                            color: color.border,
                            opacity: isActive ? 0.92 : 0.24,
                            fillColor: color.fill,
                            fillOpacity: isActive ? 0.34 : 0.06,
                        };
                    },
                    onEachFeature: (feature, layer) => {
                        const name = feature?.properties?.name || '';
                        const kwarran = this.getKwarranByName(name);
                        const wilayah = kwarran ? kwarran.wilayah : '-';
                        const color = this.getWilayahInfo(wilayah);
                        const clean = this.getCleanName(name);

                        scoutMapRuntime.polygonMap[clean] = layer;

                        const tooltipContent = `
                            <div style="font-family: 'Plus Jakarta Sans', sans-serif; min-width: 170px; padding: 4px;">
                                <div style="font-weight: 800; font-size: 13px; color: ${color.border}; text-transform: uppercase;">
                                    KEC. ${name}
                                </div>
                                <div style="font-size: 11px; font-weight: 700; color: #17110C; margin-bottom: 4px;">
                                    ${wilayah}
                                </div>
                                ${kwarran ? `
                                <div style="font-size: 11px; color: #57534E; border-top: 1px solid #E5DCCD; padding-top: 4px; line-height: 1.5;">
                                    <div><strong>Gugus Depan:</strong> ${kwarran.jumlah_gudep} Pangkalan</div>
                                    <div><strong>Ketua:</strong> ${kwarran.ketua || '-'}</div>
                                </div>` : ''}
                            </div>
                        `;

                        layer.bindTooltip(tooltipContent, {
                            sticky: true,
                            direction: 'top',
                            className: 'shadow-lg rounded-xl border border-scout-200 bg-white',
                        });

                        layer.on({
                            mouseover: (e) => {
                                const l = e.target;
                                const isActiveRegion = this.activeWilayah === 'all' || this.activeWilayah === wilayah;
                                l.setStyle(
                                    isActiveRegion
                                        ? { weight: 3, color: '#17110C', fillOpacity: 0.54, opacity: 1 }
                                        : { weight: 1.5, color: color.border, fillOpacity: 0.14, opacity: 0.45 }
                                );
                                if (isActiveRegion && !L.Browser.ie && !L.Browser.opera && !L.Browser.edge) {
                                    l.bringToFront();
                                }
                            },
                            mouseout: (e) => {
                                if (scoutMapRuntime.kecamatanLayer) {
                                    scoutMapRuntime.kecamatanLayer.resetStyle(e.target);
                                }
                            },
                            click: (e) => {
                                if (kwarran) {
                                    this.activeMapKwarran = kwarran;
                                    this.selectedKwarran = kwarran;
                                    map.fitBounds(e.target.getBounds(), { padding: [42, 42], maxZoom: 13 });
                                    const marker = scoutMapRuntime.markerByCode[kwarran.kode_kwarran];
                                    if (marker && window.innerWidth >= 768) {
                                        marker.openPopup();
                                    }
                                }
                            },
                        });
                    },
                }).addTo(map);
            },

            updateGeoJsonStyles() {
                if (!scoutMapRuntime.kecamatanLayer) return;
                scoutMapRuntime.kecamatanLayer.eachLayer((layer) => {
                    const name = layer.feature?.properties?.name || '';
                    const kwarran = this.getKwarranByName(name);
                    const wilayah = kwarran ? kwarran.wilayah : 'Wilayah I';
                    const color = this.getWilayahInfo(wilayah);
                    const isActive = this.activeWilayah === 'all' || this.activeWilayah === wilayah;

                    layer.setStyle({
                        weight: isActive ? 2.2 : 1.15,
                        color: color.border,
                        opacity: isActive ? 0.92 : 0.24,
                        fillColor: color.fill,
                        fillOpacity: isActive ? 0.36 : 0.06,
                    });
                });
            },

            renderMapMarkers(data) {
                const map = scoutMapRuntime.map;
                const group = scoutMapRuntime.markerGroup;
                if (!map || !group) return;

                group.clearLayers();
                scoutMapRuntime.markerByCode = {};

                data.forEach((item) => {
                    const pos = this.resolveMarkerPosition(item);
                    if (!pos) return;
                    const wil = this.getWilayahInfo(item.wilayah);
                    const customIcon = L.divIcon({
                        className: 'custom-scout-pin',
                        html: `
                            <div style="background-color: ${wil.border}; color: #ffffff; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 11px; border: 2px solid #FEF3C7; box-shadow: 0 4px 10px rgba(23,17,12,0.36); cursor: pointer;" title="Kwarran ${item.nama} (${item.wilayah})">
                                ${item.jumlah_gudep}
                            </div>
                        `,
                        iconSize: [32, 32],
                        iconAnchor: [16, 16],
                        popupAnchor: [0, -18],
                    });

                    const marker = L.marker([pos.lat, pos.lng], { icon: customIcon });

                    const popupContent = `
                        <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12px; min-width: 190px;">
                            <div style="font-weight: 800; font-size: 13px; color: ${wil.border}; text-transform: uppercase;">
                                Kwarran ${item.nama}
                            </div>
                            <div style="color: #593A1D; font-size: 11px; margin-bottom: 6px; font-weight: 700;">
                                ${item.wilayah}
                            </div>
                            <div style="border-top: 1px solid #E5DCCD; padding-top: 6px; line-height: 1.6; color: #44403C;">
                                <div><strong>Gugus Depan:</strong> ${item.jumlah_gudep} Pangkalan</div>
                                <div><strong>Ketua:</strong> ${item.ketua || '-'}</div>
                                ${item.alamat_kantor ? `<div style="font-size: 11px; color: #57534E; margin-top: 4px;"><strong>Alamat:</strong> ${item.alamat_kantor}</div>` : ''}
                                ${pos.isPolygonCentroid ? `<div style="font-size: 10px; color: #78716C; margin-top: 4px;">Titik mengikuti pusat batas kecamatan</div>` : ''}
                            </div>
                        </div>
                    `;

                    if (window.innerWidth >= 768) {
                        marker.bindPopup(popupContent, {
                            maxWidth: 280,
                            autoPanPaddingTopLeft: [16, 58],
                            autoPanPaddingBottomRight: [16, 24],
                        });
                    }
                    marker.on('click', () => {
                        this.activeMapKwarran = item;
                        this.selectedKwarran = item;
                        if (window.innerWidth < 768) {
                            marker.closePopup();
                        }
                    });

                    marker.addTo(group);
                    scoutMapRuntime.markerByCode[item.kode_kwarran] = marker;
                });

                if (this.layers.titikKwarran && !map.hasLayer(group)) {
                    group.addTo(map);
                } else if (!this.layers.titikKwarran && map.hasLayer(group)) {
                    map.removeLayer(group);
                }
            },

            toggleLayer(type) {
                const map = scoutMapRuntime.map;
                if (!map) return;
                if (type === 'kecamatan' && scoutMapRuntime.kecamatanLayer) {
                    this.layers.batasKecamatan ? map.addLayer(scoutMapRuntime.kecamatanLayer) : map.removeLayer(scoutMapRuntime.kecamatanLayer);
                } else if (type === 'kabupaten' && scoutMapRuntime.kabupatenLayer) {
                    this.layers.batasKabupaten ? map.addLayer(scoutMapRuntime.kabupatenLayer) : map.removeLayer(scoutMapRuntime.kabupatenLayer);
                } else if (type === 'markers' && scoutMapRuntime.markerGroup) {
                    this.layers.titikKwarran ? map.addLayer(scoutMapRuntime.markerGroup) : map.removeLayer(scoutMapRuntime.markerGroup);
                }
            },

            resetMapView() {
                this.activeMapKwarran = null;
                if (scoutMapRuntime.map) {
                    scoutMapRuntime.map.setView([-6.55, 106.80], 10);
                }
            },

            toggleFullView() {
                this.isMapFullView = !this.isMapFullView;
                this.$nextTick(() => {
                    if (scoutMapRuntime.map) {
                        scoutMapRuntime.map.invalidateSize();
                    }
                    setTimeout(() => {
                        if (scoutMapRuntime.map) {
                            scoutMapRuntime.map.invalidateSize();
                        }
                    }, 320);
                });
            },

            setSort(mode) {
                this.sortBy = mode;
                this.filterTable();
            },

            filterWilayah(wilayah) {
                this.activeWilayah = wilayah;
                if (this.activeMapKwarran && wilayah !== 'all' && this.activeMapKwarran.wilayah !== wilayah) {
                    this.activeMapKwarran = null;
                }
                if (scoutMapRuntime.map) {
                    scoutMapRuntime.map.closePopup();
                }

                this.filterTable();
                this.updateGeoJsonStyles();

                if (!this.mapReady) {
                    this.loadMapAssetsAndInit();
                    return;
                }

                this.fitActiveWilayahBounds();
            },

            filterTable() {
                let filtered = [...this.allKwarrans];
                if (this.activeWilayah !== 'all') {
                    filtered = filtered.filter((item) => item.wilayah === this.activeWilayah);
                }
                if (this.searchQuery.trim() !== '') {
                    const q = this.searchQuery.toLowerCase();
                    filtered = filtered.filter((item) =>
                        item.nama.toLowerCase().includes(q)
                        || item.wilayah.toLowerCase().includes(q)
                        || (item.kode_kwarran && item.kode_kwarran.toLowerCase().includes(q))
                        || (item.ketua && item.ketua.toLowerCase().includes(q))
                    );
                }

                if (this.sortBy === 'gudep') {
                    filtered.sort((a, b) => (Number(b.jumlah_gudep) || 0) - (Number(a.jumlah_gudep) || 0));
                } else {
                    filtered.sort((a, b) => a.nama.localeCompare(b.nama));
                }

                this.filteredKwarrans = filtered;
                this.renderMapMarkers(filtered);
            },

            focusKwarranOnMap(item) {
                this.activeMapKwarran = item;
                this.selectedKwarran = item;
                const map = scoutMapRuntime.map;
                if (!map) {
                    this.loadMapAssetsAndInit();
                    return;
                }

                const clean = this.getCleanName(item.nama);
                const polygon = scoutMapRuntime.polygonMap[clean];

                if (polygon) {
                    map.fitBounds(polygon.getBounds(), { padding: [45, 45], maxZoom: 13 });
                    polygon.setStyle({ weight: 3.5, color: '#17110C', fillOpacity: 0.58 });
                    setTimeout(() => {
                        if (scoutMapRuntime.kecamatanLayer) scoutMapRuntime.kecamatanLayer.resetStyle(polygon);
                    }, 2400);
                } else {
                    const pos = this.resolveMarkerPosition(item);
                    if (pos) {
                        map.setView([pos.lat, pos.lng], 13);
                    }
                }

                const targetMarker = scoutMapRuntime.markerByCode[item.kode_kwarran];
                if (targetMarker && window.innerWidth >= 768) {
                    targetMarker.openPopup();
                }

                const mapEl = document.getElementById('scoutMap');
                if (mapEl && window.innerWidth < 1024) {
                    mapEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            },

            adjacentLeader(delta) {
                if (!this.allLeaders.length) return null;
                const base = this.activeLeaderIndex >= 0 ? this.activeLeaderIndex : 0;
                const idx = ((base + delta) % this.allLeaders.length + this.allLeaders.length) % this.allLeaders.length;
                return this.allLeaders[idx] || null;
            },

            onLeaderTouchStart(event) {
                if (!event.touches || event.touches.length !== 1) return;
                this.leaderTouchStartX = event.touches[0].clientX;
                this.leaderTouchStartY = event.touches[0].clientY;
            },

            onLeaderTouchEnd(event) {
                if (this.leaderTouchStartX === null || !event.changedTouches || !event.changedTouches.length) {
                    return;
                }
                const dx = event.changedTouches[0].clientX - this.leaderTouchStartX;
                const dy = event.changedTouches[0].clientY - this.leaderTouchStartY;
                this.leaderTouchStartX = null;
                this.leaderTouchStartY = null;

                if (Math.abs(dx) >= 52 && Math.abs(dx) > Math.abs(dy) * 1.35) {
                    this.stepLeader(dx < 0 ? 1 : -1);
                }
            },

            openLeaderModalByIndex(index, triggerEl = null) {
                if (!this.allLeaders.length) return;
                const safeIndex = ((index % this.allLeaders.length) + this.allLeaders.length) % this.allLeaders.length;
                const leader = this.allLeaders[safeIndex];
                if (!leader) return;

                if (triggerEl instanceof HTMLElement) {
                    this.leaderTriggerEl = triggerEl;
                }

                const wasClosed = !this.leaderModalOpen;
                this.selectedLeader = { ...leader };
                this.activeLeaderIndex = safeIndex;
                this.leaderModalOpen = true;
                document.body.style.overflow = 'hidden';

                // Retrigger choreographed portrait & stagger entrance animation cleanly
                this.leaderShowcasePulse = false;
                window.requestAnimationFrame(() => {
                    window.requestAnimationFrame(() => {
                        this.leaderShowcasePulse = true;
                        if (wasClosed && this.$refs.leaderModalCloseBtn) {
                            this.$refs.leaderModalCloseBtn.focus({ preventScroll: true });
                        }
                    });
                });
            },

            stepLeader(delta) {
                if (!this.allLeaders.length) return;
                const base = this.activeLeaderIndex >= 0 ? this.activeLeaderIndex : 0;
                this.openLeaderModalByIndex(base + delta);
            },

            closeLeaderModal() {
                this.leaderModalOpen = false;
                this.leaderShowcasePulse = false;
                this.activeLeaderIndex = -1;
                document.body.style.overflow = '';

                if (this.leaderTriggerEl && typeof this.leaderTriggerEl.focus === 'function') {
                    const target = this.leaderTriggerEl;
                    this.leaderTriggerEl = null;
                    window.requestAnimationFrame(() => target.focus({ preventScroll: true }));
                }
            },

            openKwarranModal(kwarran) {
                this.selectedKwarran = kwarran;
                this.kwarranModalOpen = true;
            },

            async copyContact(fieldKey, value) {
                if (typeof window.copyScoutText !== 'function') return;
                const ok = await window.copyScoutText(value);
                if (ok) {
                    this.copiedField = fieldKey;
                    setTimeout(() => {
                        if (this.copiedField === fieldKey) {
                            this.copiedField = '';
                        }
                    }, 2000);
                }
            },
        };
    }
</script>
@endsection
