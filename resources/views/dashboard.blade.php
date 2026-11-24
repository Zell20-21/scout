@extends('layouts.app')

@section('title', 'Dashboard Portal e-Pusda - Kwartir Cabang Gerakan Pramuka Kabupaten Bogor')

@section('content')
<div class="min-h-screen bg-[#FAF7F2] flex flex-col">

    <!-- Top Dashboard Navbar -->
    <header class="bg-white border-b border-scout-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="w-10 h-10 rounded-xl bg-scout-700 text-amber-400 flex items-center justify-center font-bold">
                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M12 2C11.5 2 11 2.5 11 3.5C11 5 10 7 8 8C6 9 4 11 4 13.5C4 16 6 18 8.5 18C10.5 18 11.5 16.5 12 15C12.5 16.5 13.5 18 15.5 18C18 18 20 16 20 13.5C20 11 18 9 16 8C14 7 13 5 13 3.5C13 2.5 12.5 2 12 2Z"/></svg>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-base font-extrabold text-slate-900 tracking-tight">Portal e-Pusda</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amberScout-100 text-scout-800 border border-scout-300">
                            {{ $user->role }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500">{{ $user->instansi ?? 'Kwartir Cabang Gerakan Pramuka Kabupaten Bogor' }}</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-xs font-semibold text-scout-700 hover:text-scout-900 flex items-center gap-1.5 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span class="hidden sm:inline">Halaman Publik</span>
                </a>

                <div class="h-6 w-px bg-slate-200"></div>

                <!-- User Profile & Logout -->
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-scout-100 text-scout-800 font-bold text-xs flex items-center justify-center border border-scout-300">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div class="hidden md:block text-left">
                        <div class="text-xs font-bold text-slate-900">{{ $user->name }}</div>
                        <div class="text-[10px] text-slate-500 font-mono">{{ $user->nia ?? $user->email }}</div>
                    </div>

                    <form action="{{ route('portal.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 text-xs font-bold transition-colors flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Dashboard Content Area -->
    <main class="flex-1 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Welcome Banner -->
            <div class="bg-gradient-to-r from-scout-900 via-scout-800 to-amberScout-700 text-white rounded-2xl p-6 sm:p-8 shadow-xl relative overflow-hidden flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="space-y-2 relative z-10">
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-white/20 backdrop-blur-md text-amber-200 border border-white/20">
                        AKUN TERVERIFIKASI SISTEM
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Selamat Datang, Kak {{ $user->name }}!
                    </h1>
                    <p class="text-xs sm:text-sm text-scout-100 max-w-2xl leading-relaxed">
                        Anda telah berhasil login ke Dashboard Portal e-Pusda. Melalui portal ini, Anda dapat mengelola administrasi kepramukaan, mengajukan rekomendasi, serta memvalidasi data satuan.
                    </p>
                </div>

                <div class="p-4 bg-white/10 backdrop-blur-md rounded-xl border border-white/20 text-xs space-y-1 relative z-10 flex-shrink-0">
                    <div class="text-amber-200 font-bold uppercase text-[10px]">Identitas Akun</div>
                    <div><strong>NIA:</strong> <span class="font-mono text-white">{{ $user->nia ?? 'Belum Diatur' }}</span></div>
                    <div><strong>Email:</strong> <span class="font-mono text-white">{{ $user->email }}</span></div>
                    <div><strong>Status:</strong> <span class="text-emerald-300 font-bold">Aktif & Sinkron</span></div>
                </div>
            </div>

            <!-- Quick Service Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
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
            <div class="bg-white rounded-2xl border border-scout-200 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Modul Layanan Digital e-Pusda</h3>
                        <p class="text-xs text-slate-500">Pilih modul administrasi yang ingin Anda kelola</p>
                    </div>
                    <span class="text-xs text-slate-400">Versi Sistem 2.4.0 (Live)</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                    <div class="p-4 rounded-xl border border-slate-200 hover:border-scout-500 hover:shadow-md transition-all cursor-pointer group">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-scout-50 text-scout-700 flex items-center justify-center font-bold">1</div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900 group-hover:text-scout-700">Pendaftaran & Cetak KTA</h4>
                                <p class="text-xs text-slate-500">KTA Pramuka Nasional & Daerah</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl border border-slate-200 hover:border-scout-500 hover:shadow-md transition-all cursor-pointer group">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-scout-50 text-scout-700 flex items-center justify-center font-bold">2</div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900 group-hover:text-scout-700">Data Pangkalan & Gudep</h4>
                                <p class="text-xs text-slate-500">Verifikasi akreditasi pangkalan</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl border border-slate-200 hover:border-scout-500 hover:shadow-md transition-all cursor-pointer group">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-scout-50 text-scout-700 flex items-center justify-center font-bold">3</div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900 group-hover:text-scout-700">Laporan & Rekap Wilayah</h4>
                                <p class="text-xs text-slate-500">Ekspor rekap data anggota</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Back to Home -->
            <div class="text-center pt-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-scout-700 hover:bg-scout-800 text-white font-bold text-xs shadow-md transition-all">
                    <span>&larr; Kembali ke Landing Page Smart Scout</span>
                </a>
            </div>

        </div>
    </main>

    <!-- Simple Footer -->
    <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-500">
        &copy; 2026 Kwartir Cabang Gerakan Pramuka Kabupaten Bogor. Portal e-Pusda.
    </footer>

</div>
@endsection
