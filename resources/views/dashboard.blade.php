@extends('layouts.app')

@section('title', 'Dashboard Portal e-Pusda - Kwartir Cabang Gerakan Pramuka Kabupaten Bogor')

@section('content')
<div class="min-h-[100dvh] bg-[#FAF7F2] flex flex-col">

    <!-- Top Dashboard Navbar (Zero Crowding on 320px Phones, Balanced on Tablet & Desktop) -->
    <header class="bg-white border-b border-scout-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 min-h-[64px] sm:min-h-[76px] py-2.5 flex items-center justify-between gap-2 sm:gap-4">
            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0 flex-1">
                <a href="{{ route('home') }}" class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-scout-50 border border-scout-200 p-1.5 flex items-center justify-center flex-shrink-0">
                    <img src="{{ asset('images/logo-kab-bogor.svg') }}" alt="Lambang Pemerintah Kabupaten Bogor" width="32" height="40" class="w-full h-full object-contain">
                </a>
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        <span class="text-sm sm:text-base font-extrabold text-slate-900 tracking-tight truncate">Portal e-Pusda</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amberScout-100 text-scout-800 border border-scout-300 flex-shrink-0">
                            {{ $user->role }}
                        </span>
                    </div>
                    <p class="hidden sm:block text-xs text-slate-500 truncate">{{ $user->instansi ?? 'Kwartir Cabang Gerakan Pramuka Kabupaten Bogor' }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
                <a href="{{ route('home') }}" aria-label="Kembali ke Halaman Publik" class="min-w-[40px] min-h-[40px] px-2.5 sm:px-3 rounded-xl text-xs font-semibold text-scout-700 hover:bg-scout-50 hover:text-scout-900 inline-flex items-center justify-center gap-1.5 transition-colors">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span class="hidden sm:inline">Halaman Publik</span>
                </a>

                <div class="hidden sm:block h-6 w-px bg-slate-200" aria-hidden="true"></div>

                <!-- User Profile & Logout -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <div class="hidden sm:flex w-9 h-9 rounded-full bg-scout-100 text-scout-800 font-bold text-xs items-center justify-center border border-scout-300 flex-shrink-0">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div class="hidden md:block text-left">
                        <div class="text-xs font-bold text-slate-900">{{ $user->name }}</div>
                        <div class="text-[10px] text-slate-500 font-mono">{{ $user->nia ?? $user->email }}</div>
                    </div>

                    <form action="{{ route('portal.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="min-h-[40px] px-3 sm:px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-700 hover:text-rose-600 text-xs font-bold transition-colors flex items-center gap-1.5">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Dashboard Content Area -->
    <main id="main-content" class="flex-1 py-6 sm:py-8 lg:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
            
            <!-- Welcome Banner -->
            <div class="bg-gradient-to-r from-scout-900 via-scout-800 to-amberScout-700 text-white rounded-2xl p-5 sm:p-7 lg:p-8 shadow-xl relative overflow-hidden flex flex-col md:flex-row items-start md:items-center justify-between gap-5 sm:gap-6">
                <div class="space-y-2 relative z-10 min-w-0">
                    <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold bg-white/20 backdrop-blur-md text-amber-200 border border-white/20">
                        AKUN TERVERIFIKASI SISTEM
                    </span>
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-extrabold tracking-tight leading-snug">
                        Selamat Datang, Kak {{ $user->name }}!
                    </h1>
                    <p class="text-xs sm:text-sm text-scout-100 max-w-2xl leading-relaxed">
                        Anda telah berhasil login ke Dashboard Portal e-Pusda. Melalui portal ini, Anda dapat mengelola administrasi kepramukaan, mengajukan rekomendasi, serta memvalidasi data satuan.
                    </p>
                </div>

                <div class="w-full md:w-auto min-w-0 p-4 bg-white/10 backdrop-blur-md rounded-xl border border-white/20 text-xs space-y-1.5 relative z-10 md:flex-shrink-0">
                    <div class="text-amber-200 font-bold uppercase text-[10px]">Identitas Akun</div>
                    <div><strong>NIA:</strong> <span class="font-mono text-white">{{ $user->nia ?? 'Belum Diatur' }}</span></div>
                    <div class="break-all"><strong>Email:</strong> <span class="font-mono text-white">{{ $user->email }}</span></div>
                    <div><strong>Status:</strong> <span class="text-emerald-300 font-bold">Aktif &amp; Sinkron</span></div>
                </div>
            </div>

            <!-- Quick Service Cards (1-Col Phone, 2-Col Tablet, 4-Col Desktop) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 lg:gap-6">
                <div class="bg-white p-5 rounded-2xl border border-scout-200 shadow-sm space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                    </div>
                    <div>
                        <div class="text-xs text-slate-500 font-medium">Pengajuan KTA</div>
                        <div class="text-xl font-bold text-slate-900 mt-0.5">14 Berkas</div>
                        <p class="text-[11px] text-emerald-600 mt-1 font-semibold">Siap verifikasi cetak</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-scout-200 shadow-sm space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div>
                        <div class="text-xs text-slate-500 font-medium">Surat Izin Kegiatan</div>
                        <div class="text-xl font-bold text-slate-900 mt-0.5">5 Pengajuan</div>
                        <p class="text-[11px] text-blue-600 mt-1 font-semibold">2 Disetujui minggu ini</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-scout-200 shadow-sm space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <div>
                        <div class="text-xs text-slate-500 font-medium">Logistik & Atribut</div>
                        <div class="text-xl font-bold text-slate-900 mt-0.5">Tersedia</div>
                        <p class="text-[11px] text-amber-700 mt-1 font-semibold">Katalog terintegrasi</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-scout-200 shadow-sm space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <div>
                        <div class="text-xs text-slate-500 font-medium">Sinkronisasi Satu Data</div>
                        <div class="text-xl font-bold text-slate-900 mt-0.5">100% OK</div>
                        <p class="text-[11px] text-purple-700 mt-1 font-semibold">Terkoneksi Kwarcab</p>
                    </div>
                </div>
            </div>

            <!-- Management Tools Area -->
            <div class="bg-white rounded-2xl border border-scout-200 p-4 sm:p-6 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5 border-b border-slate-100 pb-4">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Modul Layanan Digital e-Pusda</h3>
                        <p class="text-xs text-slate-500">Pilih modul administrasi yang ingin Anda kelola</p>
                    </div>
                    <span class="text-xs text-slate-400">Versi Sistem 2.4.0 (Live)</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-4 pt-1">
                    <div class="p-4 rounded-xl border border-slate-200 hover:border-scout-500 hover:shadow-md transition-all cursor-pointer group">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-scout-50 text-scout-700 flex items-center justify-center font-bold flex-shrink-0">1</div>
                            <div class="min-w-0">
                                <h4 class="text-sm font-bold text-slate-900 group-hover:text-scout-700">Pendaftaran & Cetak KTA</h4>
                                <p class="text-xs text-slate-500">KTA Pramuka Nasional & Daerah</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl border border-slate-200 hover:border-scout-500 hover:shadow-md transition-all cursor-pointer group">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-scout-50 text-scout-700 flex items-center justify-center font-bold flex-shrink-0">2</div>
                            <div class="min-w-0">
                                <h4 class="text-sm font-bold text-slate-900 group-hover:text-scout-700">Data Pangkalan & Gudep</h4>
                                <p class="text-xs text-slate-500">Verifikasi akreditasi pangkalan</p>
                            </div>
                        </div>
                    </div>

                    <div class="sm:col-span-2 lg:col-span-1 p-4 rounded-xl border border-slate-200 hover:border-scout-500 hover:shadow-md transition-all cursor-pointer group">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-scout-50 text-scout-700 flex items-center justify-center font-bold flex-shrink-0">3</div>
                            <div class="min-w-0">
                                <h4 class="text-sm font-bold text-slate-900 group-hover:text-scout-700">Laporan & Rekap Wilayah</h4>
                                <p class="text-xs text-slate-500">Ekspor rekap data anggota</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Back to Home -->
            <div class="text-center pt-2 sm:pt-4">
                <a href="{{ route('home') }}" data-route-veil="home" data-veil-title="Smart Scout" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[46px] px-6 py-3 rounded-xl bg-scout-700 hover:bg-scout-800 text-white font-bold text-xs shadow-md transition-all">
                    <span>&larr; Kembali ke Landing Page Smart Scout</span>
                </a>
            </div>

        </div>
    </main>

    <!-- Simple Footer -->
    <footer class="scout-sheet-safe bg-white border-t border-slate-200 pt-6 px-4 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} Kwartir Cabang Gerakan Pramuka Kabupaten Bogor. Portal e-Pusda.
    </footer>

</div>
@endsection
