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
    $hasMemberTotals = (int) $stats['grand_total'] > 0;
@endphp

<!-- ================= 4. SATU DATA PRAMUKA (ASYMMETRIC VERIFIED-DATA EDITORIAL) ================= -->
<section id="satudata" class="py-14 sm:py-16 lg:py-24 bg-canvas border-b border-scout-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div data-lazy-reveal class="max-w-2xl space-y-2 sm:space-y-2.5 pb-9 sm:pb-12">
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-scout-950 heading-tight leading-[1.14] text-balance">
                Satu Data Pramuka Kabupaten Bogor
            </h2>
            <p class="text-sm sm:text-base text-stone-600 leading-relaxed max-w-[60ch]">
                Agregasi pangkalan Gugus Depan dan status sinkronisasi keanggotaan dari {{ $stats['total_kwarran'] }} Kwartir Ranting di Kabupaten Bogor.
            </p>
        </div>

        <!-- Asymmetric Two-Pane Data Architecture (Zero Identical 0% Card Soup) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 sm:gap-10 lg:gap-12 items-start">

            <!-- Left Pane (6 cols): Verified Gugus Depan Distribution across 4 Wilayah -->
            <div data-lazy-reveal class="lg:col-span-6 space-y-7 sm:space-y-8">
                <div class="pb-6 sm:pb-7 border-b border-scout-200">
                    <p class="text-xs font-bold text-scout-600">Satuan Gugus Depan Terverifikasi</p>
                    <div class="mt-2 flex flex-wrap items-baseline gap-x-3 gap-y-1">
                        <span class="text-4xl sm:text-6xl font-extrabold text-scout-950 display-tight tabular-nums leading-none">
                            {{ number_format($stats['total_gudep']) }}
                        </span>
                        <span class="text-sm font-semibold text-stone-600">
                            Pangkalan di {{ $stats['total_kwarran'] }} Kwartir Ranting
                        </span>
                    </div>
                    <p class="mt-3 text-sm text-stone-600 leading-relaxed max-w-[52ch]">
                        Terdistribusi merata pada empat wilayah kerja koordinasi Kwarcab Kabupaten Bogor dan dapat diunduh sebagai berkas CSV terbuka.
                    </p>
                </div>

                <!-- Live 4-Wilayah Proportional Hairline Breakdown (Data Parity on Phones & Desktop) -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between text-xs font-bold text-stone-500">
                        <span>Sebaran Pangkalan per Wilayah Kerja</span>
                        <span>Proporsi</span>
                    </div>

                    <div class="divide-y divide-scout-200/80 border-t border-b border-scout-200/80">
                        @foreach($wilayahSummary as $region)
                            <div class="py-3.5 space-y-2">
                                <div class="flex items-start sm:items-baseline justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-baseline gap-x-2.5 gap-y-0.5">
                                            <span class="inline-flex items-center gap-2">
                                                <span class="w-2.5 h-2.5 rounded-sm flex-shrink-0" style="background-color: {{ $region['swatch'] }};" aria-hidden="true"></span>
                                                <span class="text-sm font-extrabold text-scout-950">{{ $region['key'] }}</span>
                                            </span>
                                            <span class="text-[11px] sm:text-xs text-stone-500">
                                                Terbanyak: {{ $region['top_kwarran'] }} ({{ number_format($region['top_gudep']) }})
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex items-baseline gap-2.5 sm:gap-3 flex-shrink-0 tabular-nums">
                                        <span class="text-sm font-extrabold text-scout-950">{{ number_format($region['gudep_total']) }}</span>
                                        <span class="text-xs font-mono font-semibold text-scout-600 w-11 sm:w-12 text-right">{{ $region['gudep_share'] }}%</span>
                                    </div>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-scout-100 overflow-hidden" aria-hidden="true">
                                    <div class="h-full rounded-full" style="width: {{ min(100, max(4, (float) $region['gudep_share'])) }}%; background-color: {{ $region['swatch'] }};"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Direct Open Data Action -->
                <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3 pt-1">
                    <a
                        href="{{ route('export.csv') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[46px] px-5 py-2.5 rounded-xl bg-scout-950 hover:bg-scout-800 text-white text-xs font-extrabold tracking-tight shadow-sm transition-all active:scale-[0.98] whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-scout-700 focus-visible:ring-offset-2"
                    >
                        <svg class="w-4 h-4 text-amberScout-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>Unduh Rekap Data (CSV)</span>
                    </a>
                    <a
                        href="#wilayah"
                        class="w-full sm:w-auto inline-flex items-center justify-center min-h-[46px] px-4 py-2.5 rounded-xl bg-white hover:bg-surface text-scout-950 border border-scout-200 text-xs font-bold transition-colors whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-scout-700"
                    >
                        Buka Peta Kecamatan
                    </a>
                </div>
            </div>

            <!-- Right Pane (6 cols): Compact Golongan Ledger + Honest GAP-1 Transparency -->
            <div data-lazy-reveal data-reveal-delay="80ms" class="lg:col-span-6 bg-white rounded-2xl border border-scout-200/90 overflow-hidden shadow-sm">
                <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-scout-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-4">
                    <div class="min-w-0">
                        <h3 class="text-base font-extrabold text-scout-950 tracking-tight">Rekap Anggota per Golongan</h3>
                        <p class="text-xs text-stone-500 mt-0.5">Klasifikasi peserta didik Gerakan Pramuka</p>
                    </div>
                    <span class="self-start sm:self-auto whitespace-nowrap px-2.5 py-1 rounded-lg text-[11px] font-bold {{ $hasMemberTotals ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-surface text-scout-700 border border-scout-200' }}">
                        {{ $hasMemberTotals ? 'Tersinkron' : 'Menunggu Sumber Resmi' }}
                    </span>
                </div>

                <!-- Clean Architectural 4-Row Index (No Hollow 0% Progress Tracks) -->
                <div class="divide-y divide-scout-100">
                    @foreach($golonganRows as $row)
                        <div class="px-4 sm:px-6 py-4 flex items-center justify-between gap-4 hover:bg-canvas/70 transition-colors">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                                    <h4 class="text-sm font-extrabold text-scout-950">{{ $row['nama'] }}</h4>
                                    <span class="text-xs font-mono font-medium text-scout-600">{{ $row['usia'] }}</span>
                                </div>
                                <p class="text-xs text-stone-500 mt-0.5">{{ $row['keterangan'] }}</p>
                            </div>

                            <div class="text-right flex-shrink-0">
                                <div class="text-xl font-extrabold text-scout-950 tabular-nums leading-none">
                                    {{ number_format($row['total']) }}
                                </div>
                                @if($hasMemberTotals)
                                    <div class="mt-1 text-[11px] font-mono font-semibold text-scout-600 tabular-nums">
                                        {{ $row['percent'] }}%
                                    </div>
                                @else
                                    <div class="mt-1 text-[11px] font-medium text-stone-500">
                                        Belum tersedia
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Integrated Honest GAP-1 Status Footer -->
                <div class="px-4 sm:px-6 py-4 bg-surface/85 border-t border-scout-200/80 flex items-start gap-3 text-xs text-scout-900 leading-relaxed">
                    <svg class="w-4 h-4 text-amberScout-700 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p>
                        Data anggota per golongan (Siaga/Penggalang/Penegak/Pandega) belum tersedia dari database legacy. Angka saat ini 0 sambil menunggu sumber resmi.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>
