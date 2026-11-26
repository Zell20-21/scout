@php
    $heroSlides = [
        [
            'image' => asset('images/hero-pramuka-bogor.jpg'),
            'position' => 'object-[35%_55%] -scale-x-100',
        ],
        [
            'image' => asset('images/hero-pramuka-kemah.jpg'),
            'position' => 'object-center',
        ],
        [
            'image' => asset('images/hero-pramuka-bakti.jpg'),
            'position' => 'object-center',
        ],
    ];
@endphp

<!-- ================= 1. FULLSCREEN 3-BACKGROUND HERO SECTION ================= -->
<section
    id="hero"
    x-data="{
        slideCount: {{ count($heroSlides) }},
        activeSlide: 0,
        timer: null,
        startSlider() {
            if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            this.stopSlider();
            this.timer = setInterval(() => {
                this.activeSlide = (this.activeSlide + 1) % this.slideCount;
            }, 3500);
        },
        stopSlider() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
        }
    }"
    x-init="startSlider()"
    @mouseenter="stopSlider()"
    @mouseleave="startSlider()"
    class="relative min-h-[100dvh] bg-scout-950 text-white overflow-hidden flex flex-col justify-between border-b border-scout-900"
>
    <!-- 3 Cinematic Crossfade Scout Backgrounds -->
    <div class="absolute inset-0 pointer-events-none select-none overflow-hidden" aria-hidden="true">
        @foreach($heroSlides as $idx => $slide)
            <img
                src="{{ $slide['image'] }}"
                alt=""
                width="1920"
                height="1080"
                @if($idx === 0) fetchpriority="high" @else loading="eager" @endif
                decoding="async"
                :class="activeSlide === {{ $idx }} ? 'is-active' : ''"
                class="hero-bg-slide {{ $idx === 0 ? 'is-active' : '' }} absolute inset-0 w-full h-full object-cover {{ $slide['position'] }}"
            >
        @endforeach
        <div class="hero-scout-scrim absolute inset-0"></div>
    </div>

    <!-- Sentinel observed by IntersectionObserver to transition the glass navbar cleanly -->
    <div id="hero-nav-sentinel" class="absolute top-0 inset-x-0 h-[76%] pointer-events-none" aria-hidden="true"></div>

    <!-- Main Fullscreen Editorial Hero Content -->
    <div data-page-enter class="relative z-10 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-8 sm:pt-32 sm:pb-12 lg:pt-36 lg:pb-12 my-auto">
        <div class="flex flex-col-reverse lg:flex-row-reverse lg:items-center lg:justify-end gap-4 sm:gap-5 lg:gap-6">
            <div class="max-w-2xl space-y-5 sm:space-y-6">

            <!-- Institutional Masthead Line -->
            <div class="flex items-center gap-3 border-l-2 border-amberScout-400 pl-3 sm:pl-3.5">
                <p class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.14em] sm:tracking-[0.16em] text-amberScout-200 leading-snug">
                    Kwartir Cabang Kabupaten Bogor &middot; Masa Bakti {{ $leaders->first()?->periode ?? '2025 - 2030' }}
                </p>
            </div>

            <!-- Wide Authoritative Plus Jakarta Sans Lockup (Max 2 Lines) -->
            <div class="space-y-2.5 sm:space-y-3">
                <h1 class="text-[2.6rem] sm:text-6xl lg:text-[4.75rem] font-extrabold text-white display-tight leading-[1.03] text-balance">
                    Smart <span class="text-amberScout-400">Scout</span>
                </h1>
                <p class="text-base sm:text-2xl lg:text-[1.65rem] font-bold text-scout-100 heading-tight leading-snug">
                    Kwartir Cabang Gerakan Pramuka Kabupaten Bogor
                </p>
            </div>

            <!-- Concise Factual Summary -->
            <p class="text-sm sm:text-base text-scout-100/90 leading-relaxed max-w-[54ch]">
                Portal resmi pemetaan {{ $stats['total_kwarran'] }} Kwartir Ranting dan pangkalan Gugus Depan Kabupaten Bogor. Telusuri peta interaktif, unduh data CSV, atau akses Portal e-Pandu.
            </p>

            <!-- Unified High-Contrast Action Pair (Full-Width Thumb Targets on Phones, Inline on Tablet/Desktop) -->
            <div class="pt-1 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-3.5">
                <a
                    href="#wilayah"
                    @click.prevent="selectNavSection('wilayah')"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 min-h-[48px] px-5 sm:px-6 py-3 rounded-xl bg-amberScout-400 hover:bg-amberScout-200 text-scout-950 font-extrabold text-sm tracking-tight shadow-xl shadow-black/30 transition-all duration-200 hover:-translate-y-0.5 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-200 focus-visible:ring-offset-2 focus-visible:ring-offset-scout-950 whitespace-nowrap"
                >
                    <svg class="w-4 h-4 text-scout-950 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                    </svg>
                    <span>Jelajahi Peta &amp; {{ $stats['total_kwarran'] }} Kwarran</span>
                </a>

                @auth
                    <a
                        href="{{ route('dashboard') }}"
                        data-route-veil="login"
                        data-veil-title="Dashboard e-Pandu"
                        data-veil-subtitle="Membuka ruang kerja pengurus..."
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 min-h-[48px] px-5 sm:px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-md text-white font-bold text-sm tracking-tight border border-white/25 transition-all duration-200 hover:-translate-y-0.5 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-200 focus-visible:ring-offset-2 focus-visible:ring-offset-scout-950 whitespace-nowrap"
                    >
                        <span>Buka Dashboard e-Pandu</span>
                    </a>
                @else
                    <a
                        href="{{ route('portal.login.form') }}"
                        data-route-veil="login"
                        data-veil-title="Portal e-Pandu"
                        data-veil-subtitle="Menyiapkan halaman autentikasi pengurus..."
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 min-h-[48px] px-5 sm:px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-md text-white font-bold text-sm tracking-tight border border-white/25 transition-all duration-200 hover:-translate-y-0.5 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-200 focus-visible:ring-offset-2 focus-visible:ring-offset-scout-950 whitespace-nowrap"
                    >
                        <svg class="w-4 h-4 text-amberScout-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                        </svg>
                        <span>Masuk e-Pandu</span>
                    </a>
                @endauth
            </div>
        </div>

            <!-- Hero Brand Emblem (Full HD Logo without Card Box) -->
            <div class="flex justify-start flex-shrink-0">
                <img
                    src="{{ asset('images/logo-smart-scout.png') }}"
                    alt="Logo Smart Scout PH 2530"
                    width="443"
                    height="700"
                    class="w-28 sm:w-36 lg:w-44 xl:w-48 h-auto object-contain drop-shadow-[0_18px_40px_rgba(0,0,0,0.65)] select-none"
                >
            </div>
        </div>
    </div>

    <!-- Single Unified Architectural Data Ledger Anchored Flush to Bottom of Fullscreen Hero -->
    <div class="relative z-10 bg-scout-950/85 border-t border-white/15 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <dl class="grid grid-cols-2 lg:grid-cols-4 gap-x-5 sm:gap-x-8 lg:gap-x-0 lg:divide-x divide-white/10">
                <div class="py-3.5 sm:py-5 lg:pr-6">
                    <dt class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-amberScout-200/90">Wilayah Kerja</dt>
                    <dd class="mt-1 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                        <span class="text-xl sm:text-3xl font-extrabold text-white tabular-nums">4</span>
                        <span class="text-[11px] sm:text-xs font-medium text-scout-300">Wilayah I s.d. IV</span>
                    </dd>
                </div>

                <div class="py-3.5 sm:py-5 lg:px-6">
                    <dt class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-amberScout-200/90">Kwartir Ranting</dt>
                    <dd class="mt-1 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                        <span class="text-xl sm:text-3xl font-extrabold text-white tabular-nums">{{ number_format($stats['total_kwarran']) }}</span>
                        <span class="text-[11px] sm:text-xs font-medium text-scout-300">Kecamatan</span>
                    </dd>
                </div>

                <div class="py-3.5 sm:py-5 lg:px-6 border-t border-white/10 lg:border-t-0">
                    <dt class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-amberScout-200/90">Gugus Depan</dt>
                    <dd class="mt-1 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                        <span class="text-xl sm:text-3xl font-extrabold text-white tabular-nums">{{ number_format($stats['total_gudep']) }}</span>
                        <span class="text-[11px] sm:text-xs font-medium text-scout-300">Pangkalan</span>
                    </dd>
                </div>

                <div class="py-3.5 sm:py-5 lg:pl-6 border-t border-white/10 lg:border-t-0">
                    <dt class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-amberScout-200/90">Total Anggota</dt>
                    <dd class="mt-1 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                        <span class="text-xl sm:text-3xl font-extrabold text-white tabular-nums">{{ number_format($stats['total_anggota_db']) }}</span>
                        <span class="text-[11px] sm:text-xs font-medium text-scout-300">Anggota Tercatat</span>
                    </dd>
                </div>
            </dl>
        </div>
    </div>
</section>
