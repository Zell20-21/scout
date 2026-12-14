@php
    $golonganRows = [
        [
            'nama' => 'Siaga',
            'usia' => '7-10 Tahun',
            'total' => $stats['total_siaga'],
            'percent' => $stats['persen_siaga'],
            'keterangan' => 'Peserta didik tingkat dasar',
        ],
        [
            'nama' => 'Penggalang',
            'usia' => '11-15 Tahun',
            'total' => $stats['total_penggalang'],
            'percent' => $stats['persen_penggalang'],
            'keterangan' => 'Peserta didik tingkat menengah pertama',
        ],
        [
            'nama' => 'Penegak',
            'usia' => '16-20 Tahun',
            'total' => $stats['total_penegak'],
            'percent' => $stats['persen_penegak'],
            'keterangan' => 'Peserta didik tingkat menengah atas',
        ],
        [
            'nama' => 'Pandega',
            'usia' => '21-25 Tahun',
            'total' => $stats['total_pandega'],
            'percent' => $stats['persen_pandega'],
            'keterangan' => 'Peserta didik tingkat perguruan tinggi',
        ],
    ];
    $dewasaRows = [
        [
            'nama' => 'Andalan',
            'total' => $stats['total_andalan'] ?? 0,
            'percent' => $stats['persen_andalan'] ?? 0,
            'keterangan' => 'Anggota dewasa untuk Andalan',
        ],
        [
            'nama' => 'Pembina',
            'total' => $stats['total_pembina'] ?? 0,
            'percent' => $stats['persen_pembina'] ?? 0,
            'keterangan' => 'Anggota dewasa untuk Pembina',
        ],
        [
            'nama' => 'Pelatih',
            'total' => $stats['total_pelatih'] ?? 0,
            'percent' => $stats['persen_pelatih'] ?? 0,
            'keterangan' => 'Anggota dewasa untuk Pelatih',
        ],
        [
            'nama' => 'Mabi',
            'total' => $stats['total_mabi'] ?? 0,
            'percent' => $stats['persen_mabi'] ?? 0,
            'keterangan' => 'Anggota dewasa untuk Mabi',
        ],
    ];
    $hasMemberTotals = (int) $stats['grand_total'] > 0;
    $hasDewasaTotals = (int) ($stats['dewasa_total'] ?? 0) > 0;
@endphp

<!-- ================= 4. SATU DATA PRAMUKA (ASYMMETRIC VERIFIED-DATA EDITORIAL) ================= -->
<section id="satudata" class="py-14 sm:py-16 lg:py-24 bg-scout-950 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div data-lazy-reveal class="max-w-2xl space-y-2 sm:space-y-2.5 pb-9 sm:pb-12">
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white heading-tight leading-[1.14] text-balance">
                Satu Data Pramuka Kabupaten Bogor
            </h2>
            <p class="text-sm sm:text-base text-scout-300 leading-relaxed max-w-[60ch]">
                Agregasi pangkalan Gugus Depan dan status sinkronisasi keanggotaan dari {{ $stats['total_kwarran'] }} Kwartir Ranting di Kabupaten Bogor.
            </p>
        </div>

        <!-- Asymmetric Two-Pane Data Architecture (Zero Identical 0% Card Soup) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 sm:gap-10 lg:gap-12 items-stretch">

            <!-- Left Pane (5 cols): Verified Gugus Depan Distribution across 4 Wilayah -->
            <div data-lazy-reveal class="lg:col-span-5 h-full bg-[#241A12] rounded-2xl border border-white/10 p-5 sm:p-6 shadow-lg flex flex-col justify-between gap-6">
                <div class="pb-6 sm:pb-7 border-b border-white/10">
                    <p class="text-xs font-bold text-amberScout-400">Satuan Gugus Depan Terverifikasi</p>
                    <div class="mt-2 flex flex-wrap items-baseline gap-x-3 gap-y-1">
                        <span class="text-4xl sm:text-6xl font-extrabold text-white display-tight tabular-nums leading-none">
                            {{ number_format($stats['total_gudep']) }}
                        </span>
                        <span class="text-sm font-semibold text-scout-300">
                            Pangkalan di {{ $stats['total_kwarran'] }} Kwartir Ranting
                        </span>
                    </div>
                    <p class="mt-3 text-sm text-scout-300 leading-relaxed max-w-[52ch]">
                        Terdistribusi merata pada empat wilayah kerja koordinasi Kwarcab Kabupaten Bogor.
                    </p>
                </div>

                <!-- Live 4-Wilayah Proportional Hairline Breakdown (Data Parity on Phones & Desktop) -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between text-xs font-bold text-scout-400">
                        <span>Sebaran Pangkalan per Wilayah Kerja</span>
                        <span>Proporsi</span>
                    </div>

                    <div class="divide-y divide-white/10 border-t border-b border-white/10">
                        @foreach($wilayahSummary as $region)
                            <div class="py-3.5 space-y-2">
                                <div class="flex items-start sm:items-baseline justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-baseline gap-x-2.5 gap-y-0.5">
                                            <span class="text-sm font-extrabold text-white">{{ $region['key'] }}</span>
                                            <span class="text-[11px] sm:text-xs text-scout-400">
                                                Teraktif: {{ $region['top_kwarran'] }} ( {{ number_format($region['top_gudep']) }} Gudep Aktif )
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex items-baseline gap-2.5 sm:gap-3 flex-shrink-0 tabular-nums">
                                        <span class="text-sm font-extrabold text-white">{{ number_format($region['gudep_total']) }}</span>
                                        <span class="text-xs font-mono font-semibold text-amberScout-400 w-11 sm:w-12 text-right">{{ $region['gudep_share'] }}%</span>
                                    </div>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-white/10 overflow-hidden" aria-hidden="true">
                                    <div class="h-full rounded-full" style="width: {{ min(100, max(4, (float) $region['gudep_share'])) }}%; background-color: {{ $region['swatch'] }};"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Pane (7 cols): Golongan Muda & Anggota Dewasa Ledger -->
            <div data-lazy-reveal data-reveal-delay="80ms" class="lg:col-span-7 h-full bg-[#241A12] rounded-2xl border border-white/10 overflow-hidden shadow-lg flex flex-col">
                <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-white/10">
                    <div class="min-w-0">
                        <h3 class="text-base font-extrabold text-white tracking-tight">Rekap Anggota per Golongan</h3>
                        <p class="text-xs text-scout-300 mt-0.5">Klasifikasi peserta didik &amp; anggota dewasa Gerakan Pramuka</p>
                    </div>
                </div>

                <!-- Two-Column Split with Center Divider (Left: Muda, Right: Dewasa) -->
                <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-white/10">
                    <!-- Left Column: Siaga hingga Pandega -->
                    <div class="flex flex-col divide-y divide-white/10">
                        <div class="flex-1 grid grid-rows-4 divide-y divide-white/10">
                            @foreach($golonganRows as $row)
                                <div class="px-4 sm:px-5 py-4 flex items-center justify-between gap-3 hover:bg-white/[0.04] transition-colors">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                                            <h4 class="text-sm font-extrabold text-white">{{ $row['nama'] }}</h4>
                                            <span class="text-xs font-mono font-medium text-amberScout-400">{{ $row['usia'] }}</span>
                                        </div>
                                        <p class="text-xs text-scout-300 mt-0.5">{{ $row['keterangan'] }}</p>
                                    </div>

                                    <div class="text-right flex-shrink-0">
                                        <div class="text-xl font-extrabold text-white tabular-nums leading-none">
                                            {{ number_format($row['total']) }}
                                        </div>
                                        @if($hasMemberTotals)
                                            <div class="mt-1 text-[11px] font-mono font-semibold text-amberScout-400 tabular-nums">
                                                {{ $row['percent'] }}%
                                            </div>
                                        @else
                                            <div class="mt-1 text-[11px] font-medium text-scout-400">
                                                Belum tersedia
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="px-4 sm:px-5 py-4 bg-[#1B140E]/60 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <h4 class="text-sm font-extrabold text-amberScout-400">&Sigma; Anggota Muda</h4>
                                <p class="text-xs text-scout-300 mt-0.5">Akumulasi peserta didik</p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <div class="text-xl font-extrabold text-white tabular-nums leading-none">
                                    {{ number_format($stats['grand_total']) }}
                                </div>
                                <div class="mt-1 text-[11px] font-mono font-semibold text-amberScout-400 tabular-nums">
                                    {{ $hasMemberTotals ? '100%' : '0%' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Anggota Dewasa (Andalan, Pembina, Pelatih, Mabi) -->
                    <div class="flex flex-col divide-y divide-white/10">
                        <div class="flex-1 grid grid-rows-4 divide-y divide-white/10">
                            @foreach($dewasaRows as $row)
                                <div class="px-4 sm:px-5 py-4 flex items-center justify-between gap-3 hover:bg-white/[0.04] transition-colors">
                                    <div class="min-w-0">
                                        <h4 class="text-sm font-extrabold text-white">{{ $row['nama'] }}</h4>
                                        <p class="text-xs text-scout-300 mt-0.5">{{ $row['keterangan'] }}</p>
                                    </div>

                                    <div class="text-right flex-shrink-0">
                                        <div class="text-xl font-extrabold text-white tabular-nums leading-none">
                                            {{ number_format($row['total']) }}
                                        </div>
                                        @if($hasDewasaTotals)
                                            <div class="mt-1 text-[11px] font-mono font-semibold text-amberScout-400 tabular-nums">
                                                {{ $row['percent'] }}%
                                            </div>
                                        @else
                                            <div class="mt-1 text-[11px] font-medium text-scout-400">
                                                Belum tersedia
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="px-4 sm:px-5 py-4 bg-[#1B140E]/60 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <h4 class="text-sm font-extrabold text-amberScout-400">&Sigma; Anggota Dewasa</h4>
                                <p class="text-xs text-scout-300 mt-0.5">Akumulasi anggota dewasa</p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <div class="text-xl font-extrabold text-white tabular-nums leading-none">
                                    {{ number_format($stats['dewasa_total'] ?? 0) }}
                                </div>
                                <div class="mt-1 text-[11px] font-mono font-semibold text-amberScout-400 tabular-nums">
                                    {{ $hasDewasaTotals ? '100%' : '0%' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>
