@extends('layouts.app')

@section('title', 'Smart Scout - Kwartir Cabang Gerakan Pramuka Kabupaten Bogor')

@section('content')
<div x-data="scoutApp()" x-init="initApp()" class="min-h-screen flex flex-col">

    <!-- ================= NAVBAR ================= -->
    <header class="sticky top-0 z-40 bg-[#FAF7F2]/95 backdrop-blur-md border-b border-scout-200 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="#hero" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-scout-700 to-scout-900 text-amberScout-100 flex items-center justify-center shadow-md shadow-scout-900/10 group-hover:scale-105 transition-transform">
                    <!-- Tunas Kelapa / Scout Emblem SVG -->
                    <svg class="w-7 h-7 fill-current text-amber-400" viewBox="0 0 24 24">
                        <path d="M12 2C11.5 2 11 2.5 11 3.5C11 5 10 7 8 8C6 9 4 11 4 13.5C4 16 6 18 8.5 18C10.5 18 11.5 16.5 12 15C12.5 16.5 13.5 18 15.5 18C18 18 20 16 20 13.5C20 11 18 9 16 8C14 7 13 5 13 3.5C13 2.5 12.5 2 12 2ZM12 17C11.4 17 11 17.4 11 18V21C11 21.6 11.4 22 12 22C12.6 22 13 21.6 13 21V18C13 17.4 12.6 17 12 17Z"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="text-xl font-bold tracking-tight text-scout-950">Smart</span>
                        <span class="text-xl font-serif font-extrabold text-scout-600 italic">Scout</span>
                    </div>
                    <p class="text-[11px] font-medium text-scout-700 leading-tight">Kwarcab Gerakan Pramuka Kab. Bogor</p>
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <nav class="hidden lg:flex items-center gap-7 text-[13px] font-semibold text-scout-800">
                <a href="#hero" class="hover:text-scout-600 transition-colors">Beranda</a>
                <a href="#pimpinan" class="hover:text-scout-600 transition-colors">Profil Pimpinan</a>
                <a href="#wilayah" class="hover:text-scout-600 transition-colors">Wilayah & Kwarran</a>
                <a href="#satudata" class="hover:text-scout-600 transition-colors">Satu Data Pramuka</a>
                <a href="#epusda" class="hover:text-scout-600 transition-colors">e-Pusda Portal</a>
                <a href="#kontak" class="hover:text-scout-600 transition-colors">Kontak</a>
            </nav>

            <!-- Right Actions -->
            <div class="flex items-center gap-3">
                <!-- Language Selector -->
                <div class="hidden sm:flex items-center bg-scout-100 p-1 rounded-full text-xs font-semibold text-scout-700 border border-scout-200">
                    <span class="px-3 py-1 rounded-full bg-white text-scout-900 shadow-sm">ID</span>
                    <span class="px-2.5 py-1 text-scout-500 hover:text-scout-800 cursor-pointer">EN</span>
                </div>

                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2.5 rounded-full bg-scout-700 hover:bg-scout-800 text-white text-xs font-bold tracking-wide flex items-center gap-2 shadow-sm transition-all hover:shadow-md">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span>Dashboard</span>
                    </a>
                @else
                    <a href="#epusda" class="px-5 py-2.5 rounded-full bg-scout-600 hover:bg-scout-700 text-white text-xs font-bold tracking-wide shadow-sm hover:shadow-md transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                        <span>Masuk e-Pusda</span>
                    </a>
                @endauth

                <!-- Mobile Menu Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden p-2 rounded-lg text-scout-800 hover:bg-scout-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Nav Menu -->
        <div x-show="mobileMenuOpen" x-cloak class="lg:hidden border-t border-scout-200 bg-[#FAF7F2] px-6 py-5 space-y-3">
            <a href="#hero" @click="mobileMenuOpen = false" class="block text-sm font-semibold text-scout-800 hover:text-scout-600">Beranda</a>
            <a href="#pimpinan" @click="mobileMenuOpen = false" class="block text-sm font-semibold text-scout-800 hover:text-scout-600">Profil Pimpinan</a>
            <a href="#wilayah" @click="mobileMenuOpen = false" class="block text-sm font-semibold text-scout-800 hover:text-scout-600">Wilayah & Kwarran</a>
            <a href="#satudata" @click="mobileMenuOpen = false" class="block text-sm font-semibold text-scout-800 hover:text-scout-600">Satu Data Pramuka</a>
            <a href="#epusda" @click="mobileMenuOpen = false" class="block text-sm font-semibold text-scout-800 hover:text-scout-600">e-Pusda Portal</a>
            <a href="#kontak" @click="mobileMenuOpen = false" class="block text-sm font-semibold text-scout-800 hover:text-scout-600">Kontak</a>
        </div>
    </header>

    <!-- ================= 1. HERO SECTION ================= -->
    <section id="hero" class="relative pt-12 pb-16 lg:pt-16 lg:pb-24 overflow-hidden hero-pattern">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left Column: Copywriting -->
                <div class="lg:col-span-7 space-y-6">
                    <!-- Pill Tag -->
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-scout-100 border border-scout-300 text-scout-800 text-xs font-semibold tracking-wide">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>PORTAL INFORMASI RESMI PRAMUKA KABUPATEN BOGOR</span>
                    </div>

                    <!-- Main Headline -->
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-[1.15]">
                        Smart <span class="font-serif italic font-bold text-scout-600">Scout</span>
                        <span class="block text-2xl sm:text-3xl lg:text-3xl font-semibold text-scout-800 mt-2 font-sans">
                            Kwartir Cabang Gerakan Pramuka Kabupaten Bogor
                        </span>
                    </h1>

                    <!-- Paragraph -->
                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                        Inovasi manajemen organisasi terpadu pramuka Kwartir Cabang Gerakan Pramuka Kabupaten Bogor. Mempermudah tata kelola Kwaran & Gugus Depan, satu data kepramukaan terintegrasi, dan distribusi administrasi & logistik modern di era Digital.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="pt-2 flex flex-wrap items-center gap-4">
                        <a href="#wilayah" class="px-6 py-3.5 rounded-xl bg-scout-600 hover:bg-scout-700 text-white font-bold text-sm tracking-wide shadow-lg shadow-scout-700/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                            <span>Jelajahi Potensi Scout</span>
                        </a>

                        <a href="#epusda" class="px-6 py-3.5 rounded-xl bg-white hover:bg-scout-50 text-scout-800 font-bold text-sm tracking-wide border border-scout-300 shadow-sm transition-all flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-scout-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                            <span>Masuk ke Portal Pusda</span>
                        </a>
                    </div>

                    <!-- Subtle Link -->
                    <div class="pt-1">
                        <a href="#wilayah" class="inline-flex items-center gap-1.5 text-xs font-bold text-scout-700 hover:text-scout-900 group">
                            <span>Lihat Sebaran 40 Kwarran</span>
                            <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Interactive Video / Graphic Box -->
                <div class="lg:col-span-5 relative">
                    <!-- Main Showcase Box -->
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl bg-gradient-to-br from-scout-900 via-scout-800 to-amberScout-700 text-white aspect-[4/3] flex flex-col justify-end p-6 border-4 border-white/80">
                        <!-- Background Pattern / Glow -->
                        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(#DEC29C_1px,transparent_1px)] [background-size:16px_16px]"></div>
                        
                        <!-- Top Floating Badge -->
                        <div class="absolute top-4 right-4 bg-black/40 backdrop-blur-md px-3 py-1 rounded-full text-[11px] font-semibold text-amber-200 border border-white/10 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            <span>E-Sertifikasi & KTA Online</span>
                        </div>

                        <!-- Central Play Button (Triggers Video Modal) -->
                        <div class="absolute inset-0 flex items-center justify-center">
                            <button @click="videoModalOpen = true" class="w-16 h-16 rounded-full bg-white/20 backdrop-blur-md text-white hover:bg-white hover:text-scout-800 flex items-center justify-center transition-all hover:scale-110 shadow-xl group border border-white/40">
                                <svg class="w-7 h-7 fill-current translate-x-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </button>
                        </div>

                        <!-- Card Caption -->
                        <div class="relative z-10 space-y-1">
                            <p class="text-xs uppercase tracking-wider font-semibold text-amber-200">Video Profil Resmi</p>
                            <h3 class="text-lg font-bold leading-snug">SMART SCOUT KABUPATEN BOGOR</h3>
                            <p class="text-xs text-scout-100/90">Menggerakkan Potensi Pramuka Bogor Menuju Era Digital</p>
                        </div>
                    </div>

                    <!-- Floating Badge Below Box -->
                    <div class="mt-4 bg-white/95 backdrop-blur-md p-4 rounded-xl border border-scout-200 shadow-md flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-800">Total 40 Kwarran Terhubung</div>
                            <div class="text-[11px] text-slate-500">Pembaruan data otomatis & sinkronisasi pusat</div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Stats Bar (4 Counter Cards) -->
            <div class="mt-14 pt-8 border-t border-scout-200/80 grid grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Stat 1 -->
                <div class="bg-white/80 backdrop-blur-sm p-5 rounded-2xl border border-scout-200 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-scout-100 text-scout-700 flex items-center justify-center font-bold text-xl">
                        40
                    </div>
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Kecamatan / Kwarran</div>
                        <div class="text-sm font-extrabold text-scout-900">Se-Kabupaten Bogor</div>
                    </div>
                </div>

                <!-- Stat 2 -->
                <div class="bg-white/80 backdrop-blur-sm p-5 rounded-2xl border border-scout-200 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xl">
                        4
                    </div>
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Tingkat Golongan</div>
                        <div class="text-sm font-extrabold text-scout-900">Siaga, Penggalang, Penegak, Pandega</div>
                    </div>
                </div>

                <!-- Stat 3 -->
                <div class="bg-white/80 backdrop-blur-sm p-5 rounded-2xl border border-scout-200 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center font-bold text-xl">
                        {{ number_format($stats['total_gudep']) }}+
                    </div>
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Gugus Depan</div>
                        <div class="text-sm font-extrabold text-scout-900">Basis Pangkalan Aktif</div>
                    </div>
                </div>

                <!-- Stat 4 -->
                <div class="bg-white/80 backdrop-blur-sm p-5 rounded-2xl border border-scout-200 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-xl">
                        100%
                    </div>
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Terintegrasi Digital</div>
                        <div class="text-sm font-extrabold text-scout-900">Satu Data Pramuka</div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- ================= 2. PIMPINAN GERAKAN PRAMUKA SECTION ================= -->
    <section id="pimpinan" class="py-16 lg:py-24 bg-white border-b border-scout-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-10">
                <div class="space-y-2 max-w-3xl">
                    <div class="text-xs font-bold tracking-widest text-scout-600 uppercase">KEPEMIMPINAN</div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight font-serif">
                        Pimpinan Gerakan Pramuka Kabupaten Bogor
                    </h2>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        Masa Bakti 2020 - 2025 Kwartir Cabang Gerakan Pramuka Kabupaten Bogor, Memimpin Transformasi Digital Organisasi dan Tata Kelola Kepramukaan.
                    </p>
                </div>

                <!-- Dropdown Period Filter -->
                <div class="flex-shrink-0">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-scout-50 border border-scout-300 rounded-xl text-xs font-bold text-scout-800">
                        <span>Periode:</span>
                        <span class="text-scout-600">2020 - 2025</span>
                        <svg class="w-4 h-4 text-scout-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Grid 6 Leaders (Matching the 6 cards in screenshot) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($leaders as $leader)
                <div class="bg-[#FAF7F2] rounded-2xl border border-scout-200 overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col group">
                    
                    <!-- Top Pill Tag & Bookmark Icon -->
                    <div class="px-5 pt-4 pb-2 flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-amberScout-100 text-scout-800 border border-scout-300/60">
                            {{ $leader->tag }}
                        </span>
                        <span class="text-scout-400 group-hover:text-scout-600 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                        </span>
                    </div>

                    <!-- Photo Placeholder Area (Grey box in design) -->
                    <div class="px-5 py-3">
                        <div class="w-full aspect-[4/3] rounded-xl bg-slate-200/90 border border-slate-300 flex items-center justify-center relative overflow-hidden group-hover:border-scout-400 transition-colors">
                            <!-- Scout Silhouette / Avatar -->
                            <div class="text-slate-400 flex flex-col items-center gap-1.5">
                                <div class="w-16 h-16 rounded-full bg-slate-300 flex items-center justify-center text-slate-500">
                                    <svg class="w-10 h-10 fill-current" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                </div>
                                <span class="text-[11px] font-semibold text-slate-500">Pimpinan Kwarcab</span>
                            </div>

                            <!-- Subtle Emblem watermark -->
                            <div class="absolute bottom-2 right-2 opacity-15">
                                <svg class="w-12 h-12 fill-slate-700" viewBox="0 0 24 24"><path d="M12 2C11.5 2 11 2.5 11 3.5C11 5 10 7 8 8C6 9 4 11 4 13.5C4 16 6 18 8.5 18C10.5 18 11.5 16.5 12 15C12.5 16.5 13.5 18 15.5 18C18 18 20 16 20 13.5C20 11 18 9 16 8C14 7 13 5 13 3.5C13 2.5 12.5 2 12 2Z"/></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Leader Info -->
                    <div class="px-5 pb-5 pt-2 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider text-scout-600 mb-1">KWARTIR CABANG BOGOR</div>
                            <h3 class="text-base font-extrabold text-slate-900 group-hover:text-scout-700 transition-colors line-clamp-1">
                                {{ $leader->nama }}
                            </h3>
                            <p class="text-xs text-slate-600 mt-1 line-clamp-2 leading-relaxed">
                                {{ $leader->jabatan }}
                            </p>
                        </div>

                        <!-- Card Footer -->
                        <div class="pt-3 border-t border-scout-200/70 flex items-center justify-between text-xs">
                            <span class="text-slate-500 font-medium">Masa Bakti: {{ $leader->periode }}</span>
                            <button @click="openLeaderModal({{ json_encode($leader) }})" class="font-bold text-scout-700 hover:text-scout-900 flex items-center gap-1 group-hover:translate-x-0.5 transition-transform">
                                <span>Profil</span>
                                <span>&rarr;</span>
                            </button>
                        </div>
                    </div>

                </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- ================= 3. WILAYAH & 40 KWARTIR RANTING SECTION (MATCHING SCREENSHOT 1 & 2) ================= -->
    <section id="wilayah" class="py-16 lg:py-24 bg-[#FAF7F2] border-b border-scout-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="space-y-2 pb-6">
                <div class="text-xs font-bold tracking-widest text-scout-600 uppercase">DISTRIBUSI WILAYAH DAN PEMETAAN DATA</div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight font-serif">
                    Wilayah & 40 Kwartir Ranting
                </h2>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed max-w-4xl">
                    Distribusi spasial dan administrasi 40 Kwartir Ranting di Kabupaten Bogor, mempermudah koordinasi, pembinaan, dan monitoring.
                </p>
            </div>

            <!-- Region Filter Tabs -->
            <div class="flex items-center gap-2 overflow-x-auto pb-4 pt-2 no-scrollbar">
                <button @click="filterWilayah('all')" :class="activeWilayah === 'all' ? 'bg-scout-700 text-white shadow-md' : 'bg-white text-scout-800 hover:bg-scout-50 border border-scout-200'" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all">
                    SEMUA WILAYAH
                </button>
                <button @click="filterWilayah('Wilayah 1')" :class="activeWilayah === 'Wilayah 1' ? 'bg-scout-700 text-white shadow-md' : 'bg-white text-scout-800 hover:bg-scout-50 border border-scout-200'" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all">
                    WILAYAH 1 (Cibinong Raya)
                </button>
                <button @click="filterWilayah('Wilayah 2')" :class="activeWilayah === 'Wilayah 2' ? 'bg-scout-700 text-white shadow-md' : 'bg-white text-scout-800 hover:bg-scout-50 border border-scout-200'" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all">
                    WILAYAH 2 (Bogor Timur)
                </button>
                <button @click="filterWilayah('Wilayah 3')" :class="activeWilayah === 'Wilayah 3' ? 'bg-scout-700 text-white shadow-md' : 'bg-white text-scout-800 hover:bg-scout-50 border border-scout-200'" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all">
                    WILAYAH 3 (Bogor Selatan)
                </button>
                <button @click="filterWilayah('Wilayah 4')" :class="activeWilayah === 'Wilayah 4' ? 'bg-scout-700 text-white shadow-md' : 'bg-white text-scout-800 hover:bg-scout-50 border border-scout-200'" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all">
                    WILAYAH 4 (Bogor Barat)
                </button>
                <button @click="filterWilayah('Wilayah 5')" :class="activeWilayah === 'Wilayah 5' ? 'bg-scout-700 text-white shadow-md' : 'bg-white text-scout-800 hover:bg-scout-50 border border-scout-200'" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all">
                    WILAYAH 5 (Bogor Utara)
                </button>
            </div>

            <!-- Main Interactive Map + Table (Look at Screenshot 2) -->
            <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left: Interactive Leaflet Map -->
                <div class="lg:col-span-7 bg-white rounded-2xl border border-scout-200 p-4 shadow-sm flex flex-col space-y-4">
                    
                    <!-- Map Container with Overlay Controls -->
                    <div class="relative w-full h-[550px] rounded-xl overflow-hidden border border-slate-200">
                        <div id="scoutMap" class="w-full h-full z-10"></div>

                        <!-- Top-Right Legend Box: "BATAS WILAYAH & TITIK" (Matches Screenshot 2) -->
                        <div class="absolute top-4 right-4 z-20 bg-white/95 backdrop-blur-md p-3.5 rounded-xl border border-slate-200 shadow-lg text-xs space-y-2.5 max-w-[230px] max-h-[90%] overflow-y-auto">
                            <div class="font-bold text-slate-800 uppercase tracking-wide flex items-center justify-between border-b border-slate-100 pb-1.5">
                                <div class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                                    <span class="text-[11px]">BATAS & LAYER</span>
                                </div>
                            </div>

                            <!-- Layer Checkboxes -->
                            <div class="space-y-1.5">
                                <label class="flex items-center gap-2 text-slate-700 cursor-pointer text-[11px] font-medium hover:text-slate-900">
                                    <input type="checkbox" x-model="layers.batasKabupaten" @change="toggleLayer('kabupaten')" class="rounded text-emerald-600 focus:ring-emerald-500 w-3.5 h-3.5">
                                    <span>Batas Kabupaten</span>
                                </label>
                                <label class="flex items-center gap-2 text-slate-700 cursor-pointer text-[11px] font-medium hover:text-slate-900">
                                    <input type="checkbox" x-model="layers.batasKecamatan" @change="toggleLayer('kecamatan')" class="rounded text-emerald-600 focus:ring-emerald-500 w-3.5 h-3.5">
                                    <span>Batas Kecamatan (40)</span>
                                </label>
                                <label class="flex items-center gap-2 text-slate-700 cursor-pointer text-[11px] font-medium hover:text-slate-900">
                                    <input type="checkbox" x-model="layers.titikKwarran" @change="toggleLayer('markers')" class="rounded text-emerald-600 focus:ring-emerald-500 w-3.5 h-3.5">
                                    <span>Titik Kwarran (Pin)</span>
                                </label>
                            </div>

                            <!-- Color Legend per Wilayah -->
                            <div class="pt-2 border-t border-slate-100 space-y-1">
                                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">WARNA WILAYAH</div>
                                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-700 cursor-pointer hover:bg-blue-50 p-1 rounded transition-colors" @click="filterWilayah('Wilayah 1')">
                                    <span class="w-3.5 h-3 rounded border border-blue-700 bg-blue-500 flex-shrink-0"></span>
                                    <span>Wilayah 1 (Cibinong)</span>
                                </div>
                                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-700 cursor-pointer hover:bg-orange-50 p-1 rounded transition-colors" @click="filterWilayah('Wilayah 2')">
                                    <span class="w-3.5 h-3 rounded border border-orange-700 bg-orange-500 flex-shrink-0"></span>
                                    <span>Wilayah 2 (Bogor Timur)</span>
                                </div>
                                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-700 cursor-pointer hover:bg-emerald-50 p-1 rounded transition-colors" @click="filterWilayah('Wilayah 3')">
                                    <span class="w-3.5 h-3 rounded border border-emerald-700 bg-emerald-500 flex-shrink-0"></span>
                                    <span>Wilayah 3 (Bogor Selatan)</span>
                                </div>
                                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-700 cursor-pointer hover:bg-purple-50 p-1 rounded transition-colors" @click="filterWilayah('Wilayah 4')">
                                    <span class="w-3.5 h-3 rounded border border-purple-700 bg-purple-500 flex-shrink-0"></span>
                                    <span>Wilayah 4 (Bogor Barat)</span>
                                </div>
                                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-slate-700 cursor-pointer hover:bg-rose-50 p-1 rounded transition-colors" @click="filterWilayah('Wilayah 5')">
                                    <span class="w-3.5 h-3 rounded border border-rose-700 bg-rose-500 flex-shrink-0"></span>
                                    <span>Wilayah 5 (Bogor Utara)</span>
                                </div>
                            </div>
                        </div>

                        <!-- Full View Button -->
                        <div class="absolute top-4 left-14 z-20">
                            <button @click="resetMapView()" class="bg-white/95 backdrop-blur-md px-3 py-1.5 rounded-lg border border-slate-200 shadow-md text-xs font-bold text-slate-700 hover:bg-slate-50 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path></svg>
                                <span>Full View</span>
                            </button>
                        </div>
                    </div>

                    <!-- Map Caption Footer -->
                    <div class="flex items-center justify-between text-xs text-slate-500 px-1 pt-1">
                        <span class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                            <span>Titik Pin: Lokasi Sekretariat Kwartir Ranting se-Kabupaten Bogor</span>
                        </span>
                        <span>Klik pin untuk detail statistik</span>
                    </div>

                </div>

                <!-- Right: Data 40 Kecamatan / Kwarran Table -->
                <div class="lg:col-span-5 bg-white rounded-2xl border border-scout-200 p-5 shadow-sm space-y-4">
                    
                    <!-- Table Card Header -->
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900 tracking-tight">DATA 40 KECAMATAN</h3>
                            <p class="text-xs text-slate-500">Kwartir Ranting Gerakan Pramuka</p>
                        </div>
                        <span class="px-3 py-1 bg-emerald-50 text-emerald-700 rounded-full text-xs font-bold border border-emerald-200">
                            40 Kecamatan
                        </span>
                    </div>

                    <!-- Filter Sub-Tabs (Matches Screenshot 2) -->
                    <div class="grid grid-cols-2 gap-2 p-1 bg-slate-100 rounded-xl text-xs font-semibold">
                        <button class="py-2 rounded-lg bg-white text-scout-900 shadow-sm text-center">Rekap 40 Kecamatan</button>
                        <button class="py-2 rounded-lg text-slate-500 hover:text-slate-800 text-center">Sebaran Gugus Depan</button>
                    </div>

                    <!-- Live Search Input -->
                    <div class="relative">
                        <input type="text" x-model="searchQuery" @input="filterTable()" placeholder="Cari nama kecamatan / kwarran..." class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-scout-500 focus:outline-none focus:bg-white transition-all">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <button x-show="searchQuery" @click="searchQuery = ''; filterTable()" class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600 text-xs">&times;</button>
                    </div>

                    <!-- Table Container (Scrollable) -->
                    <div class="overflow-y-auto max-h-[380px] border border-slate-100 rounded-xl">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 sticky top-0 border-b border-slate-200 text-slate-600 font-bold uppercase text-[10px] tracking-wider">
                                <tr>
                                    <th class="py-2.5 px-3">#</th>
                                    <th class="py-2.5 px-3">Kecamatan</th>
                                    <th class="py-2.5 px-2 text-right">Siaga</th>
                                    <th class="py-2.5 px-2 text-right">Penggalang</th>
                                    <th class="py-2.5 px-2 text-right">Jumlah</th>
                                    <th class="py-2.5 px-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                <template x-for="(item, index) in filteredKwarrans" :key="item.id">
                                    <tr class="hover:bg-scout-50/70 transition-colors cursor-pointer group" @click="focusKwarranOnMap(item)">
                                        <td class="py-2.5 px-3 font-semibold text-slate-400" x-text="index + 1"></td>
                                        <td class="py-2.5 px-3">
                                            <div class="flex items-center gap-2">
                                                <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" :style="'background-color: ' + getWilayahInfo(item.wilayah).border"></span>
                                                <span class="font-bold text-slate-900 uppercase group-hover:text-scout-700 transition-colors" x-text="item.nama"></span>
                                            </div>
                                            <div class="flex items-center gap-1.5 mt-0.5 pl-4.5">
                                                <span class="text-[9px] font-bold px-1.5 py-0.5 rounded" :style="'background-color: ' + getWilayahInfo(item.wilayah).bgBadge + '; color: ' + getWilayahInfo(item.wilayah).textBadge" x-text="item.wilayah"></span>
                                            </div>
                                        </td>
                                        <td class="py-2.5 px-2 text-right font-medium text-slate-600" x-text="item.siaga.toLocaleString()"></td>
                                        <td class="py-2.5 px-2 text-right font-medium text-slate-600" x-text="item.penggalang.toLocaleString()"></td>
                                        <td class="py-2.5 px-2 text-right font-bold text-scout-800" x-text="item.total_anggota.toLocaleString()"></td>
                                        <td class="py-2.5 px-3 text-center">
                                            <button @click.stop="openKwarranModal(item)" class="px-2.5 py-1 rounded bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200 text-[11px] font-bold transition-all shadow-xs">
                                                Lihat
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="filteredKwarrans.length === 0">
                                    <td colspan="6" class="text-center py-8 text-slate-400">
                                        Tidak ditemukan kwarran yang cocok dengan pencarian Anda.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Table Footer Summary -->
                    <div class="pt-2 flex items-center justify-between text-xs text-slate-500 border-t border-slate-100">
                        <span x-text="'Menampilkan ' + filteredKwarrans.length + ' dari 40 Kwarran'"></span>
                        <a href="{{ route('export.csv') }}" class="font-bold text-scout-600 hover:text-scout-800 flex items-center gap-1">
                            <span>Unduh Excel / CSV</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        </a>
                    </div>

                </div>

            </div>

        </div>
    </section>

    <!-- ================= 4. SATU DATA PRAMUKA KABUPATEN BOGOR SECTION ================= -->
    <section id="satudata" class="py-16 lg:py-24 bg-white border-b border-scout-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-10">
                <div class="space-y-2 max-w-3xl">
                    <div class="text-xs font-bold tracking-widest text-scout-600 uppercase">STATISTIK DATA TERPADU</div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight font-serif">
                        Satu Data Pramuka Kabupaten Bogor
                    </h2>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        Mengintegrasikan agregasi data keanggotaan kepramukaan, keberadaan Gugus Depan, pembina bersertifikat, dan potensi sarana prasarana dalam satu basis data terpadu se-Kabupaten Bogor.
                    </p>
                </div>

                <!-- Action Buttons: Unduh & Filter -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('export.csv') }}" class="px-5 py-2.5 rounded-xl bg-scout-600 hover:bg-scout-700 text-white text-xs font-bold tracking-wide shadow-sm hover:shadow-md transition-all flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span>Unduh Rekap Data</span>
                    </a>
                    <button @click="showFilterToast = true; setTimeout(() => showFilterToast = false, 3000)" class="px-4 py-2.5 rounded-xl bg-scout-50 hover:bg-scout-100 text-scout-800 text-xs font-bold border border-scout-200 transition-colors flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-scout-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        <span>Filter Laporan</span>
                    </button>
                </div>
            </div>

            <!-- Toast Notification for Filter -->
            <div x-show="showFilterToast" x-cloak class="mb-6 p-4 rounded-xl bg-scout-100 border border-scout-300 text-scout-900 text-xs font-medium flex items-center justify-between">
                <span>Data statistik ditampilkan berdasarkan pembaruan real-time seluruh 40 Kwartir Ranting per semester aktif.</span>
                <button @click="showFilterToast = false" class="text-scout-600">&times;</button>
            </div>

            <!-- 4 Statistic Cards (Matches Screenshot 1) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- 1. Pramuka Siaga -->
                <div class="bg-[#FAF7F2] rounded-2xl border border-scout-200 p-6 flex flex-col justify-between space-y-4 hover:shadow-md transition-shadow relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                            SIAGA (7 - 10 THN)
                        </span>
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <p class="text-xs text-slate-500 font-medium">Total Anggota Terdaftar</p>
                        <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                            {{ number_format($stats['total_siaga']) }}
                        </h3>
                        <p class="text-[11px] text-slate-500">Anggota Pramuka Siaga</p>
                    </div>

                    <div class="space-y-1.5 pt-2">
                        <div class="flex items-center justify-between text-[11px] font-bold text-slate-600">
                            <span>Porsi Keanggotaan</span>
                            <span class="text-emerald-700">{{ $stats['persen_siaga'] }}%</span>
                        </div>
                        <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $stats['persen_siaga'] }}%"></div>
                        </div>
                    </div>
                </div>

                <!-- 2. Pramuka Penggalang -->
                <div class="bg-[#FAF7F2] rounded-2xl border border-scout-200 p-6 flex flex-col justify-between space-y-4 hover:shadow-md transition-shadow relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                            PENGGALANG (11 - 15 THN)
                        </span>
                        <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <p class="text-xs text-slate-500 font-medium">Total Anggota Terdaftar</p>
                        <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                            {{ number_format($stats['total_penggalang']) }}
                        </h3>
                        <p class="text-[11px] text-slate-500">Anggota Pramuka Penggalang</p>
                    </div>

                    <div class="space-y-1.5 pt-2">
                        <div class="flex items-center justify-between text-[11px] font-bold text-slate-600">
                            <span>Porsi Terbesar</span>
                            <span class="text-rose-700">{{ $stats['persen_penggalang'] }}%</span>
                        </div>
                        <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full bg-rose-500 rounded-full" style="width: {{ $stats['persen_penggalang'] }}%"></div>
                        </div>
                    </div>
                </div>

                <!-- 3. Pramuka Penegak -->
                <div class="bg-[#FAF7F2] rounded-2xl border border-scout-200 p-6 flex flex-col justify-between space-y-4 hover:shadow-md transition-shadow relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-900 border border-amber-200">
                            PENEGAK (16 - 20 THN)
                        </span>
                        <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"></path></svg>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <p class="text-xs text-slate-500 font-medium">Total Anggota Terdaftar</p>
                        <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                            {{ number_format($stats['total_penegak']) }}
                        </h3>
                        <p class="text-[11px] text-slate-500">Anggota Pramuka Penegak</p>
                    </div>

                    <div class="space-y-1.5 pt-2">
                        <div class="flex items-center justify-between text-[11px] font-bold text-slate-600">
                            <span>Porsi Keanggotaan</span>
                            <span class="text-amber-800">{{ $stats['persen_penegak'] }}%</span>
                        </div>
                        <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full bg-amber-500 rounded-full" style="width: {{ $stats['persen_penegak'] }}%"></div>
                        </div>
                    </div>
                </div>

                <!-- 4. Pramuka Pandega & Pembina -->
                <div class="bg-[#FAF7F2] rounded-2xl border border-scout-200 p-6 flex flex-col justify-between space-y-4 hover:shadow-md transition-shadow relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-indigo-100 text-indigo-900 border border-indigo-200">
                            PANDEGA & DEWASA
                        </span>
                        <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <p class="text-xs text-slate-500 font-medium">Total Anggota & Pembina</p>
                        <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight">
                            {{ number_format($stats['total_pandega']) }}
                        </h3>
                        <p class="text-[11px] text-slate-500">Pandega & Pembina Bersertifikat</p>
                    </div>

                    <div class="space-y-1.5 pt-2">
                        <div class="flex items-center justify-between text-[11px] font-bold text-slate-600">
                            <span>Porsi Kepemimpinan</span>
                            <span class="text-indigo-800">{{ $stats['persen_pandega'] }}%</span>
                        </div>
                        <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full bg-indigo-600 rounded-full" style="width: {{ $stats['persen_pandega'] }}%"></div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Dark Highlight Callout Banner (Matches Screenshot 1) -->
            <div class="mt-8 bg-gradient-to-r from-scout-950 via-scout-900 to-amber-950 rounded-2xl p-6 md:p-8 text-white shadow-xl flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-md flex items-center justify-center flex-shrink-0 text-amber-400 border border-white/10">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-lg md:text-xl font-bold tracking-tight text-amber-200">Total 800+ Satuan Gugus Depan Terintegrasi</h4>
                        <p class="text-xs md:text-sm text-slate-300 mt-0.5">Pembaruan data akurat dan realtime dari 40 Kwartir Ranting se-Kabupaten Bogor.</p>
                    </div>
                </div>

                <a href="#epusda" class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-scout-950 font-bold text-xs tracking-wider uppercase transition-all shadow-md flex-shrink-0">
                    Klaim Akun Gudep
                </a>
            </div>

        </div>
    </section>

    <!-- ================= 5. PORTAL E-PUSDA KWARCAB SECTION (MATCHING SCREENSHOT 1) ================= -->
    <section id="epusda" class="py-16 lg:py-24 bg-[#FAF7F2] border-b border-scout-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left Column: e-Pusda Information -->
                <div class="lg:col-span-6 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-scout-100 border border-scout-300 text-scout-800 text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-scout-600"></span>
                        <span>PORTAL ELEKTRONIK TERPADU</span>
                    </div>

                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight font-serif">
                        Portal e-Pusda Kwarcab Kabupaten Bogor
                    </h2>

                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        Pusat administrasi tunggal kepramukaan digital Kabupaten Bogor yang menghubungkan pangkalan Gugus Depan, Kwartir Ranting, hingga Kwartir Cabang secara aman, cepat, dan transparan.
                    </p>

                    <!-- 4 Key Points -->
                    <div class="space-y-4 pt-2">
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-scout-100 text-scout-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-800">Pendaftaran KTA Terintegrasi Nasional & Kwarcab</h4>
                                <p class="text-xs text-slate-500">Pencetakan Kartu Tanda Anggota dengan barcode validasi resmi.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-scout-100 text-scout-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-800">Verifikasi Akreditasi Gudep dan Sertifikasi Pembina</h4>
                                <p class="text-xs text-slate-500">Pendataan kualifikasi pembina KMD, KML, KPD, dan KPL tingkat daerah.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-scout-100 text-scout-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-800">Distribusi Logistik dan Pengajuan Surat/Rekomendasi</h4>
                                <p class="text-xs text-slate-500">Permohonan izin kegiatan dan disposisi berkas digital tanpa perlu tatap muka.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-scout-100 text-scout-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-800">Akses Dashboard Mandiri untuk Kwarran & Gugus Depan</h4>
                                <p class="text-xs text-slate-500">Pengelolaan anggota regu, ambalan, dan pasukan secara real-time.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Login Card (Matches Screenshot 1 Right Side) -->
                <div class="lg:col-span-6">
                    <div class="bg-white rounded-2xl border border-scout-200 p-8 shadow-xl relative overflow-hidden">
                        
                        <!-- Top Accent Bar -->
                        <div class="absolute top-0 inset-x-0 h-2 bg-gradient-to-r from-scout-600 via-amberScout-500 to-scout-800"></div>

                        <!-- Card Header -->
                        <div class="mb-6 flex items-start justify-between">
                            <div>
                                <h3 class="text-xl font-extrabold text-slate-900 tracking-tight">Masuk ke e-Pusda</h3>
                                <p class="text-xs text-slate-500 mt-1">Silakan masuk untuk mengakses fitur portal kepramukaan</p>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-scout-50 text-scout-700 border border-scout-200 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </div>
                        </div>

                        <!-- Fast Demo Credentials Helper (User Convenience) -->
                        <div class="mb-6 p-3 bg-amberScout-50 border border-amberScout-500/30 rounded-xl text-xs space-y-2">
                            <div class="flex items-center justify-between text-amber-900 font-bold">
                                <span>⚡ Akun Uji Coba (Klik untuk Isi Otomatis):</span>
                            </div>
                            <div class="flex flex-wrap gap-1.5">
                                <button type="button" @click="quickLogin('kwarcab', 'admin@pramukakabbogor.or.id', 'password')" class="px-2.5 py-1 rounded bg-white hover:bg-amber-100 text-scout-800 border border-scout-200 font-semibold text-[11px] transition-colors">
                                    Kwarcab Admin
                                </button>
                                <button type="button" @click="quickLogin('kwarran', 'cibinong@pramukakabbogor.or.id', 'password')" class="px-2.5 py-1 rounded bg-white hover:bg-amber-100 text-scout-800 border border-scout-200 font-semibold text-[11px] transition-colors">
                                    Kwarran Cibinong
                                </button>
                                <button type="button" @click="quickLogin('gudep', 'pembina@pramukakabbogor.or.id', 'password')" class="px-2.5 py-1 rounded bg-white hover:bg-amber-100 text-scout-800 border border-scout-200 font-semibold text-[11px] transition-colors">
                                    Pembina Gudep
                                </button>
                            </div>
                        </div>

                        <!-- Login Form with SQL Injection & Brute Force Protection -->
                        <form action="{{ route('portal.login') }}" method="POST" class="space-y-4">
                            @csrf

                            <!-- Tingkatan / Hak Akses -->
                            <div>
                                <label for="role" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Tingkatan / Hak Akses
                                </label>
                                <select id="role" name="role" x-model="loginForm.role" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:ring-2 focus:ring-scout-500 focus:outline-none transition-all">
                                    <option value="kwarcab">Kwartir Cabang (Tingkat Kabupaten)</option>
                                    <option value="kwarran">Kwartir Ranting (Tingkat Kecamatan)</option>
                                    <option value="gudep">Gugus Depan / Pangkalan Sekolah</option>
                                    <option value="pembina">Pembina / Pelatih Mandiri</option>
                                </select>
                            </div>

                            <!-- NIA / Email Input -->
                            <div>
                                <label for="identifier" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Nomor Induk Anggota (NIA) / Email
                                </label>
                                <input type="text" id="identifier" name="identifier" x-model="loginForm.identifier" required placeholder="Contoh: admin@pramukakabbogor.or.id atau 09.01.0001" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-scout-500 focus:outline-none transition-all">
                            </div>

                            <!-- Password Input with Show/Hide Toggle -->
                            <div>
                                <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Kata Sandi
                                </label>
                                <div class="relative">
                                    <input :type="showPassword ? 'text' : 'password'" id="password" name="password" x-model="loginForm.password" required placeholder="••••••••" class="w-full pl-3.5 pr-10 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-scout-500 focus:outline-none transition-all">
                                    <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600">
                                        <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"></path></svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Security Captcha Verification (Matches Screenshot 1) -->
                            <div>
                                <label for="captcha" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Kode Keamanan
                                </label>
                                <div class="flex items-center gap-3">
                                    <!-- Captcha Box with stylized numbers -->
                                    <div class="px-4 py-2 bg-gradient-to-r from-scout-900 to-amberScout-700 rounded-xl text-amber-200 font-mono text-lg font-black tracking-widest select-none flex items-center gap-2 border border-scout-700 shadow-inner">
                                        <span x-text="captchaCode"></span>
                                        <button type="button" @click="refreshCaptcha()" title="Ganti Kode" class="text-amber-300 hover:text-white ml-2 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                        </button>
                                    </div>

                                    <input type="text" id="captcha" name="captcha" x-model="loginForm.captcha" required placeholder="Ketik kode di samping" class="flex-1 px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-scout-500 focus:outline-none transition-all">
                                </div>
                            </div>

                            <!-- Remember me & Forgot Password -->
                            <div class="flex items-center justify-between text-xs pt-1">
                                <label class="flex items-center gap-2 text-slate-600 cursor-pointer">
                                    <input type="checkbox" name="remember" class="rounded text-scout-600 focus:ring-scout-500">
                                    <span>Ingat saya</span>
                                </label>
                                <a href="javascript:void(0)" @click="alert('Silakan hubungi admin Kwarcab Kabupaten Bogor untuk verifikasi reset kata sandi.')" class="font-bold text-scout-700 hover:text-scout-900">
                                    Lupa Kata Sandi?
                                </a>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="w-full py-3.5 rounded-xl bg-scout-700 hover:bg-scout-800 text-white font-bold text-sm tracking-wide shadow-lg shadow-scout-800/30 transition-all flex items-center justify-center gap-2 mt-4">
                                <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                                <span>Masuk e-Pusda</span>
                            </button>

                            <!-- Security Footnote -->
                            <div class="pt-3 flex items-center justify-center gap-1.5 text-[11px] text-slate-400">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                <span>Enkripsi TLS 256-bit & Proteksi SQL Injection Aktif</span>
                            </div>

                        </form>

                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- ================= 6. LOKASI & KONTAK KWARCAB SECTION (MATCHING SCREENSHOT 1) ================= -->
    <section id="kontak" class="py-16 lg:py-24 bg-white border-b border-scout-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="space-y-2 pb-10">
                <div class="text-xs font-bold tracking-widest text-scout-600 uppercase">INFORMASI KONTAK</div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight font-serif">
                    Lokasi & Kontak Kwarcab
                </h2>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed max-w-3xl">
                    Pusat koordinasi, pelayanan, dan kesekretariatan Kwartir Cabang Gerakan Pramuka Kabupaten Bogor.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left Card: Sekretariat Box -->
                <div class="lg:col-span-7 bg-[#FAF7F2] rounded-2xl border border-scout-200 p-6 md:p-8 shadow-sm space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-scout-100 text-scout-700 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <div class="space-y-1">
                            <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-amberScout-100 text-scout-800">KANTOR RESMI</span>
                            <h3 class="text-lg font-bold text-slate-900">Sekretariat Kwarcab Kab. Bogor</h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Gedung Graha Pandu, Jl. Bersih No. 1, Komplek Perkantoran Pemkab Bogor, Kel. Tengah, Kec. Cibinong, Kabupaten Bogor, Jawa Barat 16914
                            </p>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl bg-white border border-scout-200 text-xs space-y-2">
                        <div class="flex items-center justify-between text-slate-600">
                            <span class="font-medium">Telepon / Fax Kesekretariatan:</span>
                            <span class="font-bold text-slate-900">(021) 8790-2211</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span class="font-medium">Call Center / WhatsApp Layanan:</span>
                            <span class="font-bold text-emerald-700">+62 812-9876-5432</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <span class="text-xs text-slate-500">Koordinat GPS: -6.4842, 106.8524</span>
                        <a href="https://maps.google.com" target="_blank" rel="noopener noreferrer" class="px-4 py-2 rounded-xl bg-scout-600 hover:bg-scout-700 text-white font-bold text-xs flex items-center gap-1.5 transition-colors">
                            <span>Buka di Google Maps</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        </a>
                    </div>
                </div>

                <!-- Right Cards: Contact Channels -->
                <div class="lg:col-span-5 space-y-4">
                    
                    <!-- Email Channel -->
                    <div class="bg-[#FAF7F2] rounded-2xl border border-scout-200 p-5 shadow-sm flex items-center gap-4">
                        <div class="w-11 h-11 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div class="space-y-0.5">
                            <p class="text-[11px] font-bold text-slate-400 uppercase">Email Resmi</p>
                            <h4 class="text-sm font-bold text-slate-900">sekretariat@pramukakabbogor.or.id</h4>
                            <p class="text-[11px] text-slate-500">Respon maksimal 1 x 24 jam kerja</p>
                        </div>
                    </div>

                    <!-- Social Media Channels -->
                    <div class="bg-[#FAF7F2] rounded-2xl border border-scout-200 p-5 shadow-sm space-y-3">
                        <p class="text-[11px] font-bold text-slate-400 uppercase">Media Sosial Resmi</p>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <a href="#" class="p-2.5 rounded-xl bg-white border border-scout-200 hover:border-scout-400 font-bold text-scout-900 flex items-center gap-2 transition-colors">
                                <span class="w-2 h-2 rounded-full bg-pink-500"></span>
                                <span>Instagram</span>
                            </a>
                            <a href="#" class="p-2.5 rounded-xl bg-white border border-scout-200 hover:border-scout-400 font-bold text-scout-900 flex items-center gap-2 transition-colors">
                                <span class="w-2 h-2 rounded-full bg-red-600"></span>
                                <span>YouTube</span>
                            </a>
                            <a href="#" class="p-2.5 rounded-xl bg-white border border-scout-200 hover:border-scout-400 font-bold text-scout-900 flex items-center gap-2 transition-colors">
                                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                <span>Facebook</span>
                            </a>
                            <a href="#" class="p-2.5 rounded-xl bg-white border border-scout-200 hover:border-scout-400 font-bold text-scout-900 flex items-center gap-2 transition-colors">
                                <span class="w-2 h-2 rounded-full bg-black"></span>
                                <span>TikTok</span>
                            </a>
                        </div>
                    </div>

                    <!-- Operating Hours -->
                    <div class="bg-gradient-to-br from-scout-900 to-scout-950 text-white rounded-2xl p-5 shadow-sm space-y-1">
                        <div class="flex items-center gap-2 text-amber-300 text-xs font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Jam Operasional Pelayanan</span>
                        </div>
                        <p class="text-xs text-scout-100 font-medium">Senin – Jumat : 08.00 – 16.00 WIB</p>
                        <p class="text-[11px] text-scout-400">Sabtu, Minggu & Hari Libur Nasional : Libur</p>
                    </div>

                </div>

            </div>

        </div>
    </section>

    <!-- ================= FOOTER ================= -->
    <footer class="bg-scout-950 text-white pt-14 pb-8 border-t border-scout-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8">
                <!-- Col 1: Brand Info -->
                <div class="lg:col-span-5 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-scout-700 text-amber-400 flex items-center justify-center font-bold">
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M12 2C11.5 2 11 2.5 11 3.5C11 5 10 7 8 8C6 9 4 11 4 13.5C4 16 6 18 8.5 18C10.5 18 11.5 16.5 12 15C12.5 16.5 13.5 18 15.5 18C18 18 20 16 20 13.5C20 11 18 9 16 8C14 7 13 5 13 3.5C13 2.5 12.5 2 12 2Z"/></svg>
                        </div>
                        <div>
                            <span class="text-xl font-bold tracking-tight">Smart</span>
                            <span class="text-xl font-serif font-extrabold text-amber-400 italic">Scout</span>
                        </div>
                    </div>
                    <p class="text-xs text-scout-300 leading-relaxed max-w-sm">
                        Inovasi tata kelola kepramukaan terpadu Kwartir Cabang Gerakan Pramuka Kabupaten Bogor menuju ekosistem digital mandiri, modern, dan berkarakter.
                    </p>
                    <p class="text-[11px] text-scout-400 flex items-center gap-2">
                        <span>Graha Pandu, Komplek Pemda Cibinong, Bogor</span>
                    </p>
                </div>

                <!-- Col 2: Quick Links -->
                <div class="lg:col-span-3 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-amber-300">Navigasi Cepat</h4>
                    <ul class="text-xs space-y-2 text-scout-200">
                        <li><a href="#hero" class="hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="#pimpinan" class="hover:text-white transition-colors">Profil Pimpinan</a></li>
                        <li><a href="#wilayah" class="hover:text-white transition-colors">Wilayah & 40 Kwarran</a></li>
                        <li><a href="#satudata" class="hover:text-white transition-colors">Satu Data Pramuka</a></li>
                        <li><a href="#epusda" class="hover:text-white transition-colors">Portal Layanan e-Pusda</a></li>
                    </ul>
                </div>

                <!-- Col 3: Legal & Help -->
                <div class="lg:col-span-4 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-amber-300">Informasi & Bantuan</h4>
                    <p class="text-xs text-scout-300 leading-relaxed">
                        Layanan teknis portal Satu Data dan verifikasi akun pangkalan Gugus Depan dapat melalui Helpdesk Kwarcab Bogor.
                    </p>
                    <div class="pt-2 text-xs text-scout-200 space-y-1">
                        <div>Email: <span class="text-amber-200 font-mono">support@pramukakabbogor.or.id</span></div>
                        <div>Helpdesk WA: <span class="text-amber-200 font-mono">0812-9876-5432</span></div>
                    </div>
                </div>
            </div>

            <!-- Copyright Line -->
            <div class="pt-8 border-t border-scout-900 text-xs text-scout-400 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p>&copy; 2026 Kwartir Cabang Gerakan Pramuka Kabupaten Bogor. Hak Cipta Dilindungi.</p>
                <div class="flex items-center gap-6 text-[11px]">
                    <a href="#" class="hover:text-white">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-white">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-white">Pusat Bantuan</a>
                </div>
            </div>

        </div>
    </footer>

    <!-- ================= MODAL: LEADER DETAIL ================= -->
    <div x-show="leaderModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        <div @click.away="leaderModalOpen = false" class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-scout-200 transform transition-all">
            <div class="p-6 bg-gradient-to-r from-scout-800 to-scout-950 text-white flex items-center justify-between">
                <div>
                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold bg-amber-400 text-scout-950 uppercase" x-text="selectedLeader.tag"></span>
                    <h3 class="text-lg font-bold mt-1" x-text="selectedLeader.nama"></h3>
                </div>
                <button @click="leaderModalOpen = false" class="text-white/80 hover:text-white text-2xl font-bold">&times;</button>
            </div>
            <div class="p-6 space-y-4 text-xs text-slate-600">
                <div>
                    <div class="font-bold text-slate-800 text-sm mb-1" x-text="selectedLeader.jabatan"></div>
                    <div class="text-slate-500 font-semibold" x-text="'Masa Bakti: ' + selectedLeader.periode"></div>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 leading-relaxed" x-text="selectedLeader.bio"></div>
                <div class="pt-3 border-t border-slate-100 flex justify-end">
                    <button @click="leaderModalOpen = false" class="px-4 py-2 rounded-xl bg-scout-700 text-white font-bold hover:bg-scout-800 transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MODAL: KWARRAN DETAIL ================= -->
    <div x-show="kwarranModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        <div @click.away="kwarranModalOpen = false" class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-scout-200 transform transition-all">
            <div class="p-6 bg-gradient-to-r from-emerald-800 to-emerald-950 text-white flex items-center justify-between">
                <div>
                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold bg-emerald-400 text-emerald-950 uppercase" x-text="selectedKwarran.kode_kwarran"></span>
                    <h3 class="text-xl font-bold mt-1 uppercase" x-text="'KWARRAN ' + selectedKwarran.nama"></h3>
                    <p class="text-xs text-emerald-200" x-text="selectedKwarran.wilayah"></p>
                </div>
                <button @click="kwarranModalOpen = false" class="text-white/80 hover:text-white text-2xl font-bold">&times;</button>
            </div>
            <div class="p-6 space-y-4 text-xs">
                <!-- Ketua & Gudep -->
                <div class="grid grid-cols-2 gap-3">
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="text-slate-400 font-semibold uppercase text-[10px]">Ketua Kwarran:</span>
                        <div class="font-bold text-slate-800 text-xs mt-0.5" x-text="selectedKwarran.ketua"></div>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="text-slate-400 font-semibold uppercase text-[10px]">Gugus Depan Aktif:</span>
                        <div class="font-bold text-emerald-700 text-sm mt-0.5" x-text="selectedKwarran.jumlah_gudep + ' Pangkalan'"></div>
                    </div>
                </div>

                <!-- Stats Breakdown -->
                <div>
                    <h4 class="font-bold text-slate-800 mb-2 uppercase text-[11px] tracking-wide">Distribusi Anggota:</h4>
                    <div class="grid grid-cols-4 gap-2 text-center">
                        <div class="p-2.5 bg-emerald-50 rounded-lg border border-emerald-100">
                            <div class="text-[10px] font-bold text-emerald-700">SIAGA</div>
                            <div class="font-extrabold text-slate-900 mt-1" x-text="selectedKwarran.siaga?.toLocaleString()"></div>
                        </div>
                        <div class="p-2.5 bg-rose-50 rounded-lg border border-rose-100">
                            <div class="text-[10px] font-bold text-rose-700">PENGGALANG</div>
                            <div class="font-extrabold text-slate-900 mt-1" x-text="selectedKwarran.penggalang?.toLocaleString()"></div>
                        </div>
                        <div class="p-2.5 bg-amber-50 rounded-lg border border-amber-100">
                            <div class="text-[10px] font-bold text-amber-700">PENEGAK</div>
                            <div class="font-extrabold text-slate-900 mt-1" x-text="selectedKwarran.penegak?.toLocaleString()"></div>
                        </div>
                        <div class="p-2.5 bg-indigo-50 rounded-lg border border-indigo-100">
                            <div class="text-[10px] font-bold text-indigo-700">PANDEGA</div>
                            <div class="font-extrabold text-slate-900 mt-1" x-text="selectedKwarran.pandega?.toLocaleString()"></div>
                        </div>
                    </div>
                </div>

                <!-- Total & Contact -->
                <div class="p-3 bg-scout-50 rounded-xl border border-scout-200 space-y-1.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-semibold text-slate-600">Total Seluruh Anggota:</span>
                        <span class="font-extrabold text-scout-900 text-sm" x-text="selectedKwarran.total_anggota?.toLocaleString() + ' Orang'"></span>
                    </div>
                    <div class="flex items-center justify-between text-xs pt-1 border-t border-scout-200">
                        <span class="font-semibold text-slate-600">No. Telepon / Hotline:</span>
                        <span class="font-bold text-slate-800" x-text="selectedKwarran.telepon"></span>
                    </div>
                    <div class="pt-1 text-[11px] text-slate-500">
                        <span>Alamat: </span>
                        <span x-text="selectedKwarran.alamat_kantor"></span>
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button @click="kwarranModalOpen = false" class="px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MODAL: VIDEO PROFILE ================= -->
    <div x-show="videoModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
        <div @click.away="videoModalOpen = false" class="bg-slate-900 rounded-2xl max-w-2xl w-full overflow-hidden shadow-2xl border border-slate-700">
            <div class="p-4 bg-slate-800 text-white flex items-center justify-between">
                <span class="font-bold text-sm">Profil Digital Smart Scout Kab. Bogor</span>
                <button @click="videoModalOpen = false" class="text-white hover:text-amber-400 text-xl font-bold">&times;</button>
            </div>
            <div class="aspect-video bg-black flex items-center justify-center p-6 text-center">
                <div class="space-y-4">
                    <div class="w-16 h-16 rounded-full bg-emerald-500/20 text-emerald-400 mx-auto flex items-center justify-center">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-white">Video Profil Transformasi Digital</h4>
                        <p class="text-xs text-slate-400 max-w-md mx-auto mt-1">
                            Dokumentasi resmi inisiatif Smart Scout dalam memajukan kepramukaan di 40 Kwartir Ranting Kabupaten Bogor.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Load Bogor Regency Subdistricts GeoJSON -->
<script src="{{ asset('js/bogor-kecamatan.js') }}"></script>

<!-- Pass Database Data to Frontend Javascript safely -->
<script>
    const RAW_KWARRANS = @json($kwarrans);
    const INITIAL_CAPTCHA = "{{ $captchaCode }}";

    function scoutApp() {
        return {
            mobileMenuOpen: false,
            videoModalOpen: false,
            leaderModalOpen: false,
            kwarranModalOpen: false,
            showFilterToast: false,
            showPassword: false,
            activeWilayah: 'all',
            searchQuery: '',
            captchaCode: INITIAL_CAPTCHA,
            allKwarrans: RAW_KWARRANS,
            filteredKwarrans: RAW_KWARRANS,
            selectedLeader: {},
            selectedKwarran: {},
            map: null,
            mapMarkers: [],
            kecamatanLayer: null,
            kabupatenLayer: null,
            polygonMap: {},

            layers: {
                batasKabupaten: true,
                batasKecamatan: true,
                titikKwarran: true,
            },

            wilayahColors: {
                'Wilayah 1': { border: '#1d4ed8', fill: '#3b82f6', bgBadge: '#dbeafe', textBadge: '#1e40af', label: 'Cibinong Raya' },
                'Wilayah 2': { border: '#c2410c', fill: '#f97316', bgBadge: '#ffedd5', textBadge: '#9a3412', label: 'Bogor Timur' },
                'Wilayah 3': { border: '#047857', fill: '#10b981', bgBadge: '#d1fae5', textBadge: '#065f46', label: 'Bogor Selatan' },
                'Wilayah 4': { border: '#6d28d9', fill: '#8b5cf6', bgBadge: '#ede9fe', textBadge: '#5b21b6', label: 'Bogor Barat' },
                'Wilayah 5': { border: '#be123c', fill: '#f43f5e', bgBadge: '#ffe4e6', textBadge: '#9f1239', label: 'Bogor Utara' },
            },

            getWilayahInfo(wilayahName) {
                return this.wilayahColors[wilayahName] || { border: '#475569', fill: '#94a3b8', bgBadge: '#f1f5f9', textBadge: '#334155', label: '-' };
            },

            getKwarranByName(name) {
                if (!name) return null;
                const clean = name.toUpperCase().replace(/[^A-Z]/g, '');
                return this.allKwarrans.find(k => k.nama.toUpperCase().replace(/[^A-Z]/g, '') === clean);
            },

            loginForm: {
                role: 'kwarcab',
                identifier: '',
                password: '',
                captcha: ''
            },

            initApp() {
                this.$nextTick(() => {
                    this.initMap();
                });
            },

            initMap() {
                // Inisialisasi Map Leaflet di Kabupaten Bogor (-6.55, 106.80)
                const mapCenter = [-6.55, 106.80];
                this.map = L.map('scoutMap', {
                    zoomControl: false,
                }).setView(mapCenter, 10);

                // Leaflet Zoom Control di kiri atas
                L.control.zoom({ position: 'topleft' }).addTo(this.map);

                // Tile Layer OpenStreetMap clean
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 18,
                    attribution: '&copy; OpenStreetMap contributors | Smart Scout Bogor'
                }).addTo(this.map);

                // 1. Render Batas Kabupaten (Garis Luar)
                this.renderKabupatenBoundary();

                // 2. Render Batas Kecamatan (GeoJSON 40 Polygon dengan Warna per Wilayah)
                this.renderKecamatanBoundaries();

                // 3. Render 40 Marker Kwarran
                this.renderMapMarkers(this.allKwarrans);
            },

            renderKabupatenBoundary() {
                if (!window.BOGOR_KECAMATAN_GEOJSON) return;
                // Layer outline Kabupaten yang tegas
                this.kabupatenLayer = L.geoJSON(window.BOGOR_KECAMATAN_GEOJSON, {
                    style: {
                        color: '#0f172a',
                        weight: 3.5,
                        opacity: 0.85,
                        fill: false,
                        dashArray: '5, 5'
                    },
                    interactive: false
                }).addTo(this.map);
            },

            renderKecamatanBoundaries() {
                if (!window.BOGOR_KECAMATAN_GEOJSON) return;

                if (this.kecamatanLayer) {
                    this.map.removeLayer(this.kecamatanLayer);
                }

                this.polygonMap = {};

                this.kecamatanLayer = L.geoJSON(window.BOGOR_KECAMATAN_GEOJSON, {
                    style: (feature) => {
                        const name = feature?.properties?.name || '';
                        const kwarran = this.getKwarranByName(name);
                        const wilayah = kwarran ? kwarran.wilayah : 'Wilayah 1';
                        const color = this.getWilayahInfo(wilayah);
                        const isActive = this.activeWilayah === 'all' || this.activeWilayah === wilayah;

                        return {
                            weight: 2,
                            color: color.border,
                            opacity: isActive ? 0.95 : 0.25,
                            fillColor: color.fill,
                            fillOpacity: isActive ? 0.35 : 0.08,
                            dashArray: ''
                        };
                    },
                    onEachFeature: (feature, layer) => {
                        const name = feature?.properties?.name || '';
                        const kwarran = this.getKwarranByName(name);
                        const wilayah = kwarran ? kwarran.wilayah : '-';
                        const color = this.getWilayahInfo(wilayah);
                        const clean = name.toUpperCase().replace(/[^A-Z]/g, '');

                        this.polygonMap[clean] = layer;

                        // Tooltip saat kursor diarahkan ke kecamatan
                        const tooltipContent = `
                            <div style="font-family: 'Plus Jakarta Sans', sans-serif; min-width: 160px; padding: 4px;">
                                <div style="font-weight: 800; font-size: 13px; color: ${color.border}; text-transform: uppercase;">
                                    KEC. ${name}
                                </div>
                                <div style="font-size: 11px; font-weight: 700; color: #1e293b; margin-bottom: 4px;">
                                    ${wilayah} <span style="font-weight: 500; color: #64748b;">(${color.label})</span>
                                </div>
                                ${kwarran ? `
                                <div style="font-size: 10px; color: #475569; border-top: 1px solid #e2e8f0; padding-top: 4px; line-height: 1.5;">
                                    <div><strong>Gugus Depan:</strong> ${kwarran.jumlah_gudep} Pangkalan</div>
                                    <div><strong>Total Anggota:</strong> ${kwarran.total_anggota.toLocaleString()} Jiwa</div>
                                    <div><strong>Ketua:</strong> ${kwarran.ketua || '-'}</div>
                                </div>` : ''}
                            </div>
                        `;

                        layer.bindTooltip(tooltipContent, {
                            sticky: true,
                            direction: 'top',
                            className: 'shadow-xl rounded-xl border border-slate-200 bg-white/95 backdrop-blur-xs'
                        });

                        // Event Mouse
                        layer.on({
                            mouseover: (e) => {
                                const l = e.target;
                                l.setStyle({
                                    weight: 3.5,
                                    color: '#0f172a',
                                    fillOpacity: 0.65,
                                    opacity: 1
                                });
                                if (!L.Browser.ie && !L.Browser.opera && !L.Browser.edge) {
                                    l.bringToFront();
                                }
                            },
                            mouseout: (e) => {
                                this.kecamatanLayer.resetStyle(e.target);
                            },
                            click: (e) => {
                                if (kwarran) {
                                    this.selectedKwarran = kwarran;
                                    this.map.fitBounds(e.target.getBounds(), { padding: [40, 40], maxZoom: 13 });
                                    // Buka popup pada marker
                                    const marker = this.mapMarkers.find(m => {
                                        const ll = m.getLatLng();
                                        return Math.abs(ll.lat - kwarran.latitude) < 0.0001 && Math.abs(ll.lng - kwarran.longitude) < 0.0001;
                                    });
                                    if (marker) marker.openPopup();
                                }
                            }
                        });
                    }
                }).addTo(this.map);
            },

            updateGeoJsonStyles() {
                if (!this.kecamatanLayer) return;
                this.kecamatanLayer.eachLayer(layer => {
                    const name = layer.feature?.properties?.name || '';
                    const kwarran = this.getKwarranByName(name);
                    const wilayah = kwarran ? kwarran.wilayah : 'Wilayah 1';
                    const color = this.getWilayahInfo(wilayah);
                    const isActive = this.activeWilayah === 'all' || this.activeWilayah === wilayah;

                    layer.setStyle({
                        weight: isActive ? 2.5 : 1.5,
                        color: color.border,
                        opacity: isActive ? 0.95 : 0.25,
                        fillColor: color.fill,
                        fillOpacity: isActive ? 0.38 : 0.06
                    });
                });
            },

            renderMapMarkers(data) {
                // Bersihkan marker lama
                this.mapMarkers.forEach(m => this.map.removeLayer(m));
                this.mapMarkers = [];

                data.forEach((item) => {
                    if (item.latitude && item.longitude) {
                        const wil = this.getWilayahInfo(item.wilayah);
                        // Custom HTML DivIcon Badge dengan Warna per Wilayah
                        const customIcon = L.divIcon({
                            className: 'custom-scout-pin',
                            html: `
                                <div style="background-color: ${wil.border}; color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 11px; border: 2.5px solid #ffffff; box-shadow: 0 4px 12px rgba(0,0,0,0.35); cursor: pointer; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.2)'" onmouseout="this.style.transform='scale(1)'" title="Kwarran ${item.nama} (${item.wilayah})">
                                    ${item.jumlah_gudep}
                                </div>
                            `,
                            iconSize: [32, 32],
                            iconAnchor: [16, 16],
                            popupAnchor: [0, -18]
                        });

                        const marker = L.marker([item.latitude, item.longitude], { icon: customIcon });
                        
                        if (this.layers.titikKwarran) {
                            marker.addTo(this.map);
                        }

                        // Popup Informasi Kwarran
                        const popupContent = `
                            <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12px; min-width: 180px;">
                                <div style="font-weight: 800; font-size: 13px; color: ${wil.border}; text-transform: uppercase;">
                                    Kwarran ${item.nama}
                                </div>
                                <div style="color: #64748b; font-size: 10px; margin-bottom: 6px; font-weight: 700;">
                                    ${item.wilayah} • <span style="color: #0f172a;">${wil.label}</span>
                                </div>
                                <div style="border-top: 1px solid #e2e8f0; padding-top: 6px; margin-top: 4px; line-height: 1.6;">
                                    <div><strong>Gugus Depan:</strong> ${item.jumlah_gudep} Pangkalan</div>
                                    <div><strong>Total Anggota:</strong> ${item.total_anggota.toLocaleString()} Jiwa</div>
                                    <div><strong>Siaga:</strong> ${item.siaga.toLocaleString()} | <strong>Penggalang:</strong> ${item.penggalang.toLocaleString()}</div>
                                    <div><strong>Ketua:</strong> ${item.ketua || '-'}</div>
                                    ${item.alamat_kantor ? `<div style="font-size: 10px; color: #64748b; margin-top: 4px;"><strong>Alamat:</strong> ${item.alamat_kantor}</div>` : ''}
                                </div>
                            </div>
                        `;

                        marker.bindPopup(popupContent);
                        marker.on('click', () => {
                            this.selectedKwarran = item;
                        });

                        this.mapMarkers.push(marker);
                    }
                });
            },

            toggleLayer(type) {
                if (type === 'kecamatan') {
                    if (this.layers.batasKecamatan) {
                        if (this.kecamatanLayer) this.map.addLayer(this.kecamatanLayer);
                    } else {
                        if (this.kecamatanLayer) this.map.removeLayer(this.kecamatanLayer);
                    }
                } else if (type === 'kabupaten') {
                    if (this.layers.batasKabupaten) {
                        if (this.kabupatenLayer) this.map.addLayer(this.kabupatenLayer);
                    } else {
                        if (this.kabupatenLayer) this.map.removeLayer(this.kabupatenLayer);
                    }
                } else if (type === 'markers') {
                    this.mapMarkers.forEach(m => {
                        if (this.layers.titikKwarran) {
                            this.map.addLayer(m);
                        } else {
                            this.map.removeLayer(m);
                        }
                    });
                }
            },

            resetMapView() {
                if (this.map) {
                    this.map.setView([-6.55, 106.80], 10);
                }
            },

            filterWilayah(wilayah) {
                this.activeWilayah = wilayah;
                this.filterTable();
                this.updateGeoJsonStyles();

                if (wilayah !== 'all' && this.kecamatanLayer) {
                    const bounds = L.latLngBounds();
                    let found = false;
                    this.kecamatanLayer.eachLayer(layer => {
                        const kw = this.getKwarranByName(layer.feature?.properties?.name);
                        if (kw && kw.wilayah === wilayah) {
                            bounds.extend(layer.getBounds());
                            found = true;
                        }
                    });
                    if (found) {
                        this.map.fitBounds(bounds, { padding: [35, 35] });
                    }
                } else if (wilayah === 'all') {
                    this.resetMapView();
                }
            },

            filterTable() {
                let filtered = this.allKwarrans;

                // Filter berdasarkan Wilayah
                if (this.activeWilayah !== 'all') {
                    filtered = filtered.filter(item => item.wilayah === this.activeWilayah);
                }

                // Filter berdasarkan Pencarian
                if (this.searchQuery.trim() !== '') {
                    const q = this.searchQuery.toLowerCase();
                    filtered = filtered.filter(item => 
                        item.nama.toLowerCase().includes(q) || 
                        item.wilayah.toLowerCase().includes(q) ||
                        (item.ketua && item.ketua.toLowerCase().includes(q))
                    );
                }

                this.filteredKwarrans = filtered;
                this.renderMapMarkers(filtered);
            },

            focusKwarranOnMap(item) {
                this.selectedKwarran = item;
                const clean = item.nama.toUpperCase().replace(/[^A-Z]/g, '');
                const polygon = this.polygonMap[clean];

                if (polygon) {
                    this.map.fitBounds(polygon.getBounds(), { padding: [50, 50], maxZoom: 13 });
                    polygon.setStyle({
                        weight: 4,
                        color: '#0f172a',
                        fillOpacity: 0.65
                    });
                    setTimeout(() => {
                        if (this.kecamatanLayer) this.kecamatanLayer.resetStyle(polygon);
                    }, 3000);
                } else if (this.map && item.latitude && item.longitude) {
                    this.map.setView([item.latitude, item.longitude], 13);
                }

                const targetMarker = this.mapMarkers.find(m => {
                    const latLng = m.getLatLng();
                    return Math.abs(latLng.lat - item.latitude) < 0.0001 && Math.abs(latLng.lng - item.longitude) < 0.0001;
                });
                if (targetMarker) {
                    targetMarker.openPopup();
                }
            },

            openLeaderModal(leader) {
                this.selectedLeader = leader;
                this.leaderModalOpen = true;
            },

            openKwarranModal(kwarran) {
                this.selectedKwarran = kwarran;
                this.kwarranModalOpen = true;
            },

            quickLogin(role, identifier, password) {
                this.loginForm.role = role;
                this.loginForm.identifier = identifier;
                this.loginForm.password = password;
                this.loginForm.captcha = this.captchaCode;
            },

            refreshCaptcha() {
                fetch("{{ route('api.refresh-captcha') }}")
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            this.captchaCode = data.code;
                        }
                    })
                    .catch(() => {
                        // Fallback client-side random
                        this.captchaCode = Math.floor(1000 + Math.random() * 9000).toString();
                    });
            }
        }
    }
</script>
@endsection
