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

    <!-- Unified 60/120fps Spring-Physics Scout Stickman & Woven Mat Transition (Down -> Login 5s, Up -> Home) -->
    <div id="scout-route-veil" class="scout-route-veil" aria-hidden="true">
        <div data-mat-stage class="scout-mat-stage">
            <div data-mat-backdrop class="scout-mat-backdrop"></div>

            <!-- Single Pure-GPU Archival Woven Curtain (Pulls Top->Bottom for Login, Lifts Bottom->Top for Home) -->
            <div data-mat-curtain class="scout-mat-curtain">
                <span class="scout-mat-selvedge scout-mat-selvedge-left" aria-hidden="true"></span>
                <span class="scout-mat-selvedge scout-mat-selvedge-right" aria-hidden="true"></span>

                <!-- Top Bamboo Roller (Shown when Lifting Curtain Bottom -> Top back to Landing Page) -->
                <div data-mat-roller-top class="scout-mat-roller scout-mat-roller-top" aria-hidden="true">
                    <div class="scout-mat-roller-clip">
                        <div data-mat-roller-grain-top class="scout-mat-roller-grain"></div>
                    </div>
                    <span class="scout-mat-roller-cap scout-mat-roller-cap-left"></span>
                    <span class="scout-mat-roller-cap scout-mat-roller-cap-right"></span>
                    <span class="scout-mat-roller-knot"></span>
                </div>

                <!-- Clean Institutional Crest (Zero Fake Progress Bars / Zero Spinners / Zero AI Slop) -->
                <div data-mat-content class="scout-mat-content">
                    <div class="scout-crest-medallion mb-5">
                        <img
                            src="{{ asset('images/logo-kab-bogor.svg') }}"
                            alt=""
                            width="38"
                            height="48"
                            class="w-9 h-11 object-contain"
                        >
                    </div>
                    <p data-mat-title class="text-xl sm:text-2xl font-extrabold tracking-[-0.025em] text-white">Portal e-Pusda</p>
                    <span data-mat-rule class="scout-mat-rule" aria-hidden="true"></span>
                    <p data-mat-sub class="text-xs sm:text-sm font-medium text-scout-300">
                        Kwartir Cabang Gerakan Pramuka Kabupaten Bogor
                    </p>
                </div>

                <!-- Bottom Bamboo Roller (Shown when Pulling Curtain Top -> Bottom into Login) -->
                <div data-mat-roller-bottom class="scout-mat-roller scout-mat-roller-bottom" aria-hidden="true">
                    <div class="scout-mat-roller-clip">
                        <div data-mat-roller-grain-bottom class="scout-mat-roller-grain"></div>
                    </div>
                    <span class="scout-mat-roller-cap scout-mat-roller-cap-left"></span>
                    <span class="scout-mat-roller-cap scout-mat-roller-cap-right"></span>
                    <span class="scout-mat-roller-knot"></span>
                </div>
            </div>

            <!-- Articulated 2-Bone IK Scout Stickman (Pulls Down to Login, Hoists Up to Landing Page) -->
            <div data-stickman-actor class="scout-stickman-actor" aria-hidden="true">
                <svg class="w-full h-full overflow-visible" viewBox="0 0 160 190" fill="none">
                    <!-- Soft Ground Shadow (Pure SVG, Zero Expensive CSS Drop-Shadow Filter) -->
                    <ellipse data-sm-shadow cx="58" cy="164" rx="28" ry="5.5" fill="rgba(0,0,0,0.42)" opacity="0" />

                    <!-- Braided Golden Pull Rope (Active on Pull-Down Mode) -->
                    <path data-sm-rope d="M80 20 L80 128" stroke="#F5C451" stroke-width="3" stroke-linecap="round" stroke-dasharray="6 3" />
                    <circle data-sm-ring cx="80" cy="20" r="4.8" fill="#17110C" stroke="#F5C451" stroke-width="2.2" />
                    <path data-sm-tassel d="M80 128 L76 137 M80 128 L80 139 M80 128 L84 137" stroke="#D9910F" stroke-width="2" stroke-linecap="round" />

                    <!-- Back Arm & Back Leg (Warm Sand Depth Plane) -->
                    <path data-sm-arm-back d="M56 76 L72 68 L80 54" stroke="#B9A389" stroke-width="4.4" stroke-linecap="round" stroke-linejoin="round" />
                    <path data-sm-leg-back d="M52 112 L62 135 L68 158" stroke="#B9A389" stroke-width="4.8" stroke-linecap="round" stroke-linejoin="round" />
                    <path data-sm-boot-back d="M66 158 L75 158" stroke="#D9910F" stroke-width="4.6" stroke-linecap="round" />

                    <!-- Flowing Golden Scout Neckerchief (Setangan Leher) -->
                    <path data-sm-scarf d="M56 73 Q36 68 20 77 Q36 81 55 78 Z" fill="#F5C451" />
                    <circle data-sm-scarf-knot cx="57" cy="75" r="3.2" fill="#D9910F" />

                    <!-- Torso Spine & Front Leg (Crisp Ivory Foreground Plane) -->
                    <path data-sm-torso d="M52 112 Q54 94 56 74" stroke="#FAF6EE" stroke-width="5.2" stroke-linecap="round" />
                    <path data-sm-leg-front d="M52 112 L40 135 L43 158" stroke="#FAF6EE" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" />
                    <path data-sm-boot-front d="M41 158 L50 158" stroke="#F5C451" stroke-width="4.8" stroke-linecap="round" />

                    <!-- Head & Campaign Scout Hat -->
                    <g data-sm-head-group transform="translate(58, 56)">
                        <circle cx="0" cy="0" r="11" fill="#17110C" stroke="#FAF6EE" stroke-width="3.4" />
                        <circle cx="4" cy="-1.2" r="1.4" fill="#F5C451" />
                        <path d="M-15.5 -6.5 L15.5 -6.5" stroke="#F5C451" stroke-width="3" stroke-linecap="round" />
                        <path d="M-8.5 -6.5 L-4.5 -16 L0 -12.5 L4.5 -16 L8.5 -6.5 Z" fill="#B46909" stroke="#F5C451" stroke-width="1.5" stroke-linejoin="round" />
                        <path d="M-7.5 -8.2 L7.5 -8.2" stroke="#FDE68A" stroke-width="1.4" stroke-linecap="round" />
                    </g>

                    <!-- Front Arm & Subtle Hand Accents -->
                    <path data-sm-arm-front d="M56 76 L68 88 L80 74" stroke="#FAF6EE" stroke-width="4.8" stroke-linecap="round" stroke-linejoin="round" />
                    <circle data-sm-hand-back cx="80" cy="54" r="2.7" fill="#D4C2AA" />
                    <circle data-sm-hand-front cx="80" cy="74" r="2.9" fill="#FAF6EE" />

                    <!-- Subtle Effort Lines on Peak Tug / Hoist -->
                    <g data-sm-sparks opacity="0" stroke="#F5C451" stroke-width="2" stroke-linecap="round">
                        <path d="M95 58 L104 54" />
                        <path d="M97 68 L108 68" />
                        <path d="M95 78 L104 82" />
                    </g>

                    <!-- Dignified Golden Scout Salute Accent -->
                    <g data-sm-salute-spark opacity="0" stroke="#FDE68A" stroke-width="2" stroke-linecap="round">
                        <path d="M76 34 L82 26" />
                        <path d="M84 42 L93 38" />
                        <path d="M66 30 L68 21" />
                    </g>
                </svg>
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
