@php
    $portalTiers = [
        [
            'key' => 'kwarcab',
            'title' => 'Kwartir Cabang',
            'scope' => 'Tingkat Kabupaten Bogor',
            'summary' => 'Koordinasi dan peninjauan rekap data pangkalan tingkat Kabupaten Bogor.',
        ],
        [
            'key' => 'kwarran',
            'title' => 'Kwartir Ranting',
            'scope' => 'Tingkat 40 Kecamatan',
            'summary' => 'Pengelolaan data pangkalan dan pemutakhiran informasi di tingkat kecamatan.',
        ],
        [
            'key' => 'gudep',
            'title' => 'Gugus Depan',
            'scope' => 'Pangkalan Sekolah & Lembaga',
            'summary' => 'Akses informasi satuan pangkalan sekolah maupun lembaga pendidikan.',
        ],
        [
            'key' => 'pembina',
            'title' => 'Pembina / Pelatih',
            'scope' => 'Pengurus Terdaftar Aktif',
            'summary' => 'Akses dashboard pembina yang terdaftar aktif di lingkungan Kwarcab.',
        ],
    ];
@endphp

<!-- ================= 5. PORTAL E-PUSDA (INTERACTIVE ROLE INDEX + DEDICATED PAGE GATEWAY) ================= -->
<section
    id="epusda"
    x-data="{ activeTier: 'kwarcab' }"
    class="py-14 sm:py-16 lg:py-24 bg-[#1E1610] border-b border-white/10"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 sm:gap-10 lg:gap-12 items-start">

            <!-- Left Column (7 cols): Interactive Hairline Role Index (Zero 01/02/03/04 Boxes) -->
            <div data-lazy-reveal class="lg:col-span-7 space-y-6 sm:space-y-7">
                <div class="space-y-2 sm:space-y-2.5 max-w-2xl">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white heading-tight leading-[1.14] text-balance">
                        Portal e-Pusda Kwarcab Kabupaten Bogor
                    </h2>
                    <p class="text-sm sm:text-base text-scout-300 leading-relaxed max-w-[60ch]">
                        Sistem layanan internal bagi pengurus terdaftar menggunakan Nomor Induk Anggota (NIA) atau alamat email resmi kwartir.
                    </p>
                </div>

                <!-- Selectable Typographic Role Rows (Crisp Top-Right State on Mobile & Tablet) -->
                <div class="border-t border-white/10 divide-y divide-white/10" role="radiogroup" aria-label="Tingkatan hak akses Portal e-Pusda">
                    @foreach($portalTiers as $tier)
                        <button
                            type="button"
                            role="radio"
                            @click="activeTier = '{{ $tier['key'] }}'"
                            :aria-checked="activeTier === '{{ $tier['key'] }}'"
                            :class="activeTier === '{{ $tier['key'] }}'
                                ? 'bg-[#2A1F16] border-l-amberScout-400 pl-4 sm:pl-5'
                                : 'bg-transparent border-l-transparent hover:bg-white/[0.04] pl-3'"
                            class="w-full min-h-[60px] text-left py-4 pr-3.5 sm:pr-4 border-l-[3px] transition-all flex items-start justify-between gap-3 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-amberScout-400"
                        >
                            <div class="space-y-1 min-w-0 max-w-lg">
                                <div class="flex flex-wrap items-baseline gap-x-2.5 gap-y-0.5">
                                    <span class="text-sm font-extrabold text-white">{{ $tier['title'] }}</span>
                                    <span class="text-[11px] font-semibold text-amberScout-400">{{ $tier['scope'] }}</span>
                                </div>
                                <p class="text-xs text-scout-300 leading-relaxed">
                                    {{ $tier['summary'] }}
                                </p>
                            </div>

                            <span
                                :class="activeTier === '{{ $tier['key'] }}' ? 'text-amberScout-400 opacity-100' : 'text-scout-400 opacity-60'"
                                class="text-xs font-bold whitespace-nowrap transition-opacity flex-shrink-0 pt-0.5"
                                x-text="activeTier === '{{ $tier['key'] }}' ? 'Dipilih' : 'Pilih'"
                            ></span>
                        </button>
                    @endforeach
                </div>

                <p class="text-xs text-scout-300 leading-relaxed">
                    Pengunjung umum tetap dapat menelusuri peta {{ $stats['total_kwarran'] }} Kwartir Ranting dan mengunduh rekap CSV secara terbuka tanpa perlu masuk ke portal.
                </p>
            </div>

            <!-- Right Column (5 cols): Dedicated Login Page Doorway -->
            <div data-lazy-reveal data-reveal-delay="80ms" class="lg:col-span-5 lg:mt-2">
                <div class="rounded-2xl bg-scout-950 text-white border border-scout-800 p-5 sm:p-7 lg:p-8 shadow-xl space-y-5 sm:space-y-6">
                    <div class="flex items-center gap-3.5 pb-4 sm:pb-5 border-b border-white/10">
                        <div class="w-14 h-14 rounded-xl bg-white/[0.07] border border-white/15 p-1 flex items-center justify-center flex-shrink-0">
                            <img
                                src="{{ asset('images/logo-smart-scout.svg') }}"
                                alt=""
                                width="28"
                                height="35"
                                loading="lazy"
                                class="w-full h-full object-contain"
                            >
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-amberScout-400">
                                Akses Internal Pengurus
                            </p>
                            <h3 class="text-lg sm:text-xl font-extrabold text-white tracking-tight leading-snug">
                                Halaman Masuk e-Pusda
                            </h3>
                        </div>
                    </div>

                    <div class="space-y-3 text-sm text-scout-200 leading-relaxed">
                        <p>
                            Formulir autentikasi e-Pusda kini tersedia pada halaman khusus dengan pilihan hak akses, verifikasi kode keamanan, dan dukungan akun uji coba lokal.
                        </p>
                        <div class="flex flex-wrap items-center justify-between gap-2 py-2.5 px-3.5 rounded-xl bg-white/[0.05] border border-white/10 text-xs">
                            <span class="text-scout-300">Peran terpilih</span>
                            <span
                                class="font-bold text-amberScout-200"
                                x-text="({ kwarcab: 'Kwartir Cabang', kwarran: 'Kwartir Ranting', gudep: 'Gugus Depan', pembina: 'Pembina / Pelatih' })[activeTier]"
                            >Kwartir Cabang</span>
                        </div>
                    </div>

                    @auth
                        <a
                            href="{{ route('dashboard') }}"
                            data-route-veil="login"
                            data-veil-title="Dashboard e-Pusda"
                            data-veil-subtitle="Membuka ruang kerja pengurus..."
                            class="w-full min-h-[48px] px-5 py-3 rounded-xl bg-amberScout-400 hover:bg-amberScout-200 text-scout-950 font-extrabold text-sm tracking-tight transition-all active:scale-[0.985] flex items-center justify-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-200 focus-visible:ring-offset-2 focus-visible:ring-offset-scout-950"
                        >
                            <span>Buka Dashboard e-Pusda</span>
                        </a>
                    @else
                        <a
                            :href="'{{ route('portal.login.form') }}?role=' + activeTier"
                            href="{{ route('portal.login.form') }}"
                            data-route-veil="login"
                            data-veil-title="Portal e-Pusda"
                            data-veil-subtitle="Membuka halaman autentikasi pengurus..."
                            class="w-full min-h-[48px] px-5 py-3 rounded-xl bg-amberScout-400 hover:bg-amberScout-200 text-scout-950 font-extrabold text-sm tracking-tight shadow-lg shadow-black/25 transition-all active:scale-[0.985] flex items-center justify-center gap-2.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-200 focus-visible:ring-offset-2 focus-visible:ring-offset-scout-950"
                        >
                            <span>Masuk e-Pusda</span>
                            <svg class="w-4 h-4 text-scout-950 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </a>
                    @endauth

                    <p class="pt-4 border-t border-white/10 text-xs text-scout-300 leading-relaxed">
                        Belum memiliki akun atau perlu pemulihan kata sandi? Hubungi Sekretariat Kwarcab pada bagian
                        <a href="#kontak" class="font-bold text-amberScout-200 hover:text-white underline underline-offset-4">
                            Lokasi &amp; Kontak
                        </a>.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>
