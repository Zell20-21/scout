<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Smart Scout - Kwartir Cabang Gerakan Pramuka Kabupaten Bogor')</title>
    <meta name="description" content="Portal Resmi Satu Data dan Sistem Administrasi Terpadu Gerakan Pramuka Kwartir Cabang Kabupaten Bogor">

    <!-- Google Fonts: Plus Jakarta Sans & Playfair Display -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&display=swap" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <!-- Tailwind CSS CDN with custom config -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        scout: {
                            50: '#FDF9F3',
                            100: '#F8F1E4',
                            200: '#EEDDC4',
                            300: '#DEC29C',
                            400: '#C79E6F',
                            500: '#A97C47',
                            600: '#8A5E2E',
                            700: '#6E451F',
                            800: '#533216',
                            900: '#3D220E',
                            950: '#261408',
                        },
                        amberScout: {
                            50: '#FFFBEB',
                            100: '#FEF3C7',
                            500: '#F59E0B',
                            600: '#D97706',
                            700: '#B45309',
                        },
                        forest: {
                            50: '#F0FDF4',
                            500: '#22C55E',
                            600: '#16A34A',
                            700: '#15803D',
                            800: '#166534',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <style>
        [x-cloak] { display: none !important; }
        .hero-pattern {
            background-color: #FAF7F2;
            background-image: radial-gradient(#DEC29C 0.8px, transparent 0.8px), radial-gradient(#DEC29C 0.8px, #FAF7F2 0.8px);
            background-size: 32px 32px;
            background-position: 0 0, 16px 16px;
        }
        .scout-glow {
            box-shadow: 0 10px 30px -10px rgba(138, 94, 46, 0.3);
        }
        .map-badge {
            background: #166534;
            color: white;
            font-weight: 700;
            border: 2px solid #ffffff;
            border-radius: 9999px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#FAF7F2] text-slate-800 font-sans antialiased selection:bg-scout-600 selection:text-white">

    <!-- Alert Notifications -->
    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-transition class="fixed top-5 right-5 z-50 max-w-md bg-emerald-600 text-white px-5 py-4 rounded-xl shadow-2xl flex items-center gap-3">
        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <p class="text-sm font-medium leading-relaxed">{{ session('success') }}</p>
        <button @click="show = false" class="ml-auto text-emerald-200 hover:text-white">&times;</button>
    </div>
    @endif

    @if(session('info'))
    <div x-data="{ show: true }" x-show="show" x-transition class="fixed top-5 right-5 z-50 max-w-md bg-amber-600 text-white px-5 py-4 rounded-xl shadow-2xl flex items-center gap-3">
        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <p class="text-sm font-medium leading-relaxed">{{ session('info') }}</p>
        <button @click="show = false" class="ml-auto text-amber-200 hover:text-white">&times;</button>
    </div>
    @endif

    @if($errors->any())
    <div x-data="{ show: true }" x-show="show" x-transition class="fixed top-5 right-5 z-50 max-w-md bg-rose-600 text-white px-5 py-4 rounded-xl shadow-2xl">
        <div class="flex items-center gap-2 mb-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <span class="font-bold text-sm">Terjadi Kesalahan:</span>
            <button @click="show = false" class="ml-auto text-rose-200 hover:text-white">&times;</button>
        </div>
        <ul class="text-xs list-disc pl-5 space-y-1">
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
