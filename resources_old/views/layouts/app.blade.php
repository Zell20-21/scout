<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Smart Scout - Kwartir Cabang Gerakan Pramuka Kabupaten Bogor')</title>
    <meta name="description" content="Portal data dan pemetaan geospasial resmi Kwartir Cabang Gerakan Pramuka Kabupaten Bogor untuk 40 Kwartir Ranting, data pangkalan Gugus Depan, dan layanan Portal e-Pusda.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-smart-scout.svg') }}">

    <!-- Synchronous Pre-Paint Incoming Page Transition Detector (Zero White Flash) -->
    <script>
        (function () {
            try {
                if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                var raw = window.sessionStorage.getItem('scout_page_transition');
                if (!raw) return;
                var data = JSON.parse(raw);
                if (!data || (Date.now() - Number(data.at || 0)) > 8000) {
                    window.sessionStorage.removeItem('scout_page_transition');
                    return;
                }
                var path = window.location.pathname || '/';
                if (data.to === 'login' && path.indexOf('/portal/login') !== -1) {
                    document.documentElement.classList.add('scout-entry-to-login');
                } else if (data.to === 'home' && (path === '/' || path === '')) {
                    document.documentElement.classList.add('scout-entry-to-home');
                } else {
                    return;
                }
                // Fail-safe so curtain can never stay stuck even if a CDN script lags
                window.setTimeout(function () {
                    document.documentElement.classList.add('scout-entry-reveal');
                    window.setTimeout(function () {
                        document.documentElement.classList.remove('scout-entry-to-login', 'scout-entry-to-home', 'scout-entry-reveal');
                    }, 760);
                }, 1800);
            } catch (e) {}
        })();
    </script>

    <!-- Critical Pre-Paint Entry Curtain Style (Zero White Flash Before External CSS/CDN Loads) -->
    <style>
        .scout-entry-curtain { position: fixed; inset: 0; z-index: 88; pointer-events: none; display: none; }
        html.scout-entry-to-login .scout-entry-curtain,
        html.scout-entry-to-home .scout-entry-curtain { display: block; }
        .scout-entry-panel { position: absolute; inset: 0; background-color: #16100B; transform: translate3d(0, 0, 0); }
    </style>

    <!-- Typography: Plus Jakarta Sans (Display & UI) + JetBrains Mono (Tabular Codes Only) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,500;1,600&display=swap" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <!-- Tailwind CSS CDN with Kwarcab Kabupaten Bogor Architectural Brand Tokens -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        canvas: '#FAFAF8',
                        surface: '#F3F0EA',
                        scout: {
                            50: '#FAF8F4',
                            100: '#F4EFE6',
                            200: '#E5DCCD',
                            300: '#D4C2AA',
                            400: '#B5936F',
                            500: '#936B42',
                            600: '#754F2B',
                            700: '#593A1D',
                            800: '#3D2714',
                            900: '#25180E',
                            950: '#17110C',
                        },
                        amberScout: {
                            50: '#FFFBEB',
                            100: '#FEF3C7',
                            200: '#FDE68A',
                            400: '#F5C451',
                            500: '#D9910F',
                            600: '#B46909',
                            700: '#8E4E07',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                        display: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
                    }
                }
            }
        }
    </script>

    <!-- Custom Design System, Glassmorphism, 3D Cards & Transition Styles -->
    <link rel="stylesheet" href="{{ asset('css/smart-scout.css') }}?v={{ filemtime(public_path('css/smart-scout.css')) }}">

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <!-- Leaflet JS -->
    <script defer src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Custom Physics, 3-Second Lazy Loader & Bidirectional Transition Runtime -->
    <script defer src="{{ asset('js/smart-scout.js') }}?v={{ filemtime(public_path('js/smart-scout.js')) }}"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="bg-canvas text-scout-950 font-sans antialiased selection:bg-scout-800 selection:text-white caret-scout-700">

    <!-- Seamless Incoming Arrival Curtain (Exact Archival Woven Mat Continuity, Pure GPU Roll-Up) -->
    <div class="scout-entry-curtain" aria-hidden="true">
        <div class="scout-entry-panel">
            <span class="scout-mat-selvedge scout-mat-selvedge-left"></span>
            <span class="scout-mat-selvedge scout-mat-selvedge-right"></span>
            <div class="scout-entry-brand">
                <div class="scout-crest-medallion">
                    <img
                        src="{{ asset('images/logo-kab-bogor.svg') }}"
                        alt=""
                        width="38"
                        height="46"
                        class="w-9 h-11 object-contain"
                    >
                </div>
            </div>
            <div class="scout-entry-roller">
                <span class="scout-entry-roller-cap scout-entry-roller-cap-left"></span>
                <span class="scout-entry-roller-cap scout-entry-roller-cap-right"></span>
                <span class="scout-mat-roller-knot"></span>
            </div>
        </div>
    </div>

    <!-- Keyboard Skip Link -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[95] focus:px-4 focus:py-2.5 focus:rounded-xl focus:bg-scout-950 focus:text-white focus:text-xs focus:font-bold focus:shadow-xl focus:outline-none focus:ring-2 focus:ring-amberScout-400">
        Langsung ke konten utama
    </a>

    <!-- Custom 3-Second Login Lazy Loader & Reverse Login -> Home Curtain Veil -->
    <div id="scout-route-veil" class="scout-route-veil" aria-hidden="true" role="status" aria-live="polite">
        <div class="flex flex-col items-center text-center px-6 w-full max-w-md">
            <p data-veil-stage class="text-[11px] font-bold uppercase tracking-[0.2em] text-amberScout-400/90 mb-7">
                Smart Scout Kwarcab Bogor
            </p>

            <!-- Choreographed Circular SVG Progress Emblem -->
            <div class="scout-veil-emblem-wrap relative w-28 h-28 flex items-center justify-center mb-7">
                <!-- Slow Rotating Outer Dashed Compass Ring -->
                <span class="scout-veil-ring absolute -inset-3 rounded-full border border-dashed border-amberScout-400/30 pointer-events-none"></span>

                <!-- Precision SVG Radial Progress Gauge -->
                <svg class="absolute inset-0 w-full h-full -rotate-90" viewBox="0 0 100 100" fill="none" aria-hidden="true">
                    <circle cx="50" cy="50" r="46" stroke="rgba(255,255,255,0.10)" stroke-width="2.2" />
                    <circle
                        data-veil-circle
                        class="scout-veil-progress-circle"
                        cx="50"
                        cy="50"
                        r="46"
                        stroke="#F5C451"
                        stroke-width="2.8"
                        stroke-linecap="round"
                    />
                </svg>

                <!-- Inner Emblem Housing -->
                <div class="relative w-[4.75rem] h-[4.75rem] rounded-full bg-scout-900/95 border border-white/15 flex items-center justify-center shadow-2xl">
                    <img
                        src="{{ asset('images/logo-smart-scout.svg') }}"
                        alt=""
                        width="44"
                        height="44"
                        class="w-11 h-11 object-contain"
                    >
                </div>

                <!-- Completion Check Badge (Reveals at 100%) -->
                <div class="scout-veil-check absolute -bottom-1 -right-1 w-8 h-8 rounded-full bg-emerald-500 text-scout-950 border-2 border-scout-950 flex items-center justify-center shadow-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>

            <!-- Dynamic Title & Stage Description -->
            <p data-veil-label class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">Portal e-Pusda</p>
            <p data-veil-sub class="mt-2 text-xs sm:text-sm font-medium text-scout-300 min-h-[1.25rem]">
                Menyiapkan gerbang autentikasi Portal e-Pusda...
            </p>

            <!-- Precision Linear Progress Rail + Tabular Percentage -->
            <div class="mt-6 w-full max-w-xs space-y-2">
                <div class="w-full h-[3px] rounded-full bg-white/10 overflow-hidden">
                    <div
                        data-veil-bar
                        class="h-full w-full bg-amberScout-400 rounded-full origin-left"
                        style="transform: scaleX(0);"
                    ></div>
                </div>
                <div class="flex items-center justify-between text-[11px] font-mono text-scout-300 tabular-nums">
                    <span>Memuat halaman</span>
                    <span data-veil-pct class="font-bold text-amberScout-200">0%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Notifications (Safe-Area Aware, Zero Edge Overflow on Phones) -->
    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-transition role="status" aria-live="polite" class="scout-toast-safe fixed inset-x-4 sm:inset-x-auto sm:right-5 z-[70] sm:max-w-md bg-emerald-900 text-white px-4 sm:px-5 py-3.5 sm:py-4 rounded-xl shadow-2xl border border-emerald-700/70 flex items-center gap-3">
        <svg class="w-5 h-5 flex-shrink-0 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <p class="text-sm font-medium leading-relaxed min-w-0 flex-1">{{ session('success') }}</p>
        <button type="button" @click="show = false" aria-label="Tutup notifikasi" class="ml-auto w-9 h-9 flex items-center justify-center text-emerald-200 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white rounded-lg flex-shrink-0">&times;</button>
    </div>
    @endif

    @if(session('info'))
    <div x-data="{ show: true }" x-show="show" x-transition role="status" aria-live="polite" class="scout-toast-safe fixed inset-x-4 sm:inset-x-auto sm:right-5 z-[70] sm:max-w-md bg-scout-950 text-white px-4 sm:px-5 py-3.5 sm:py-4 rounded-xl shadow-2xl border border-amberScout-400/35 flex items-center gap-3">
        <svg class="w-5 h-5 flex-shrink-0 text-amberScout-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <p class="text-sm font-medium leading-relaxed min-w-0 flex-1">{{ session('info') }}</p>
        <button type="button" @click="show = false" aria-label="Tutup informasi" class="ml-auto w-9 h-9 flex items-center justify-center text-scout-300 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white rounded-lg flex-shrink-0">&times;</button>
    </div>
    @endif

    @if($errors->any() && ! request()->routeIs('portal.login.form'))
    <div x-data="{ show: true }" x-show="show" x-transition role="alert" class="scout-toast-safe fixed inset-x-4 sm:inset-x-auto sm:right-5 z-[70] sm:max-w-md bg-rose-950 text-white px-4 sm:px-5 py-3.5 sm:py-4 rounded-xl shadow-2xl border border-rose-700">
        <div class="flex items-center gap-2 mb-1">
            <svg class="w-5 h-5 text-rose-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <span class="font-bold text-sm">Periksa kembali data Anda</span>
            <button type="button" @click="show = false" aria-label="Tutup pesan kesalahan" class="ml-auto w-9 h-9 flex items-center justify-center text-rose-200 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white rounded-lg flex-shrink-0">&times;</button>
        </div>
        <ul class="text-xs list-disc pl-5 space-y-1 text-rose-100">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Content Slot -->
    @yield('content')

    @stack('scripts')
</body>
</html>
