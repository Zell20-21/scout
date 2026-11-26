<!-- ================= 3. WILAYAH & 40 KWARTIR RANTING GEOSPATIAL WORKBENCH ================= -->
<section id="wilayah" class="py-14 sm:py-16 lg:py-24 bg-[#1E1610] border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div data-lazy-reveal class="flex flex-col md:flex-row md:items-end justify-between gap-4 sm:gap-5 pb-7 sm:pb-8">
            <div class="space-y-2 sm:space-y-2.5 max-w-3xl">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white heading-tight leading-[1.14] text-balance">
                    Wilayah &amp; {{ $stats['total_kwarran'] }} Kwartir Ranting
                </h2>
                <p class="text-sm sm:text-base text-scout-300 leading-relaxed max-w-[62ch]">
                    Pilih wilayah kerja, ketuk batas kecamatan pada peta interaktif, atau telusuri daftar Kwartir Ranting untuk melihat rincian pangkalan Gugus Depan.
                </p>
            </div>

            <a
                href="{{ route('export.csv') }}"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 rounded-xl bg-[#241A12] hover:bg-amberScout-400 text-scout-100 hover:text-scout-950 border border-white/15 text-xs font-bold shadow-sm transition-colors whitespace-nowrap self-start md:self-auto focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400"
            >
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                <span>Unduh Rekap CSV</span>
            </a>
        </div>

        <!-- Interactive 5-Tile Regional Intelligence Strip (Zero Tablet Orphans: 2-Col Phone, 4-Col Tablet, 5-Col Desktop) -->
        <div
            data-lazy-reveal
            class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-5 gap-2.5 sm:gap-3"
            role="group"
            aria-label="Filter Wilayah Kerja Kabupaten Bogor"
        >
            <!-- All Regions Tile -->
            <button
                type="button"
                @click="filterWilayah('all')"
                :aria-pressed="activeWilayah === 'all'"
                :class="activeWilayah === 'all'
                    ? 'bg-[#2E2218] text-white border-amberScout-400 ring-1 ring-amberScout-400/40 shadow-md'
                    : 'bg-[#241A12] text-scout-100 border-white/10 hover:border-amberScout-400/40 hover:bg-[#2B1F16]'"
                class="col-span-2 sm:col-span-4 lg:col-span-1 text-left p-3.5 sm:p-4 rounded-2xl border transition-all active:scale-[0.985] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400"
            >
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider">SEMUA WILAYAH</span>
                </div>
                <div class="mt-2.5 space-y-1 text-[11px]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-extrabold text-white tabular-nums">{{ number_format($stats['total_gudep']) }} <span class="font-medium text-scout-300">Total Gudep</span></span>
                        <span class="font-mono font-bold text-amberScout-300 tabular-nums">100%</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold text-emerald-300 tabular-nums">{{ number_format($stats['gudep_aktif']) }} <span class="font-medium text-scout-300">Gudep Aktif</span></span>
                        <span class="font-mono font-bold text-emerald-400 tabular-nums">{{ $stats['persen_gudep_aktif'] }}%</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold text-scout-300 tabular-nums">{{ number_format($stats['gudep_tidak_aktif']) }} <span class="font-medium text-scout-400">Gudep Tidak Aktif</span></span>
                        <span class="font-mono font-bold text-scout-400 tabular-nums">{{ $stats['persen_gudep_tidak_aktif'] }}%</span>
                    </div>
                </div>
            </button>

            @foreach($wilayahSummary as $region)
                <button
                    type="button"
                    @click="filterWilayah('{{ $region['key'] }}')"
                    :aria-pressed="activeWilayah === '{{ $region['key'] }}'"
                    :class="activeWilayah === '{{ $region['key'] }}'
                        ? 'bg-[#2E2218] text-white border-amberScout-400 ring-1 ring-amberScout-400/40 shadow-md'
                        : 'bg-[#241A12] text-scout-100 border-white/10 hover:border-amberScout-400/40 hover:bg-[#2B1F16]'"
                    class="text-left p-3 sm:p-3.5 lg:p-4 rounded-2xl border transition-all active:scale-[0.985] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400"
                >
                    <div class="flex items-center justify-between gap-1.5">
                        <span class="inline-flex items-center gap-1.5 sm:gap-2 min-w-0">
                            <span
                                class="w-2.5 h-2.5 rounded-sm flex-shrink-0 ring-1 ring-white/40"
                                style="background-color: {{ $region['swatch'] }};"
                                aria-hidden="true"
                            ></span>
                            <span class="text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider truncate">{{ $region['code'] }}</span>
                        </span>
                    </div>
                    <div class="mt-2.5 space-y-1 text-[11px]">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-extrabold text-white tabular-nums">{{ number_format($region['gudep_total']) }} <span class="font-medium text-scout-300">Total Gudep</span></span>
                            <span
                                class="font-mono font-bold tabular-nums"
                                :class="activeWilayah === '{{ $region['key'] }}' ? 'text-amberScout-400' : 'text-amberScout-200'"
                            >{{ $region['gudep_share'] }}%</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-emerald-300 tabular-nums">{{ number_format($region['gudep_aktif']) }} <span class="font-medium text-scout-300">Aktif</span></span>
                            <span class="font-mono font-bold text-emerald-400 tabular-nums">{{ $region['gudep_aktif_pct'] }}%</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-scout-300 tabular-nums">{{ number_format($region['gudep_tidak_aktif']) }} <span class="font-medium text-scout-400">Tidak Aktif</span></span>
                            <span class="font-mono font-bold text-scout-400 tabular-nums">{{ $region['gudep_tidak_aktif_pct'] }}%</span>
                        </div>
                    </div>
                </button>
            @endforeach
        </div>

        <!-- Unified Geospatial Atlas + 40 Kecamatan Workbench -->
        <div
            class="mt-4 sm:mt-5 grid grid-cols-1 gap-4 sm:gap-5 lg:gap-6 items-stretch"
            :class="isMapFullView ? 'lg:grid-cols-1' : 'lg:grid-cols-12'"
        >

            <!-- Left (7 cols): Lazy-Loaded Interactive Leaflet Map Canvas -->
            <div
                :class="isMapFullView ? 'lg:col-span-12' : 'lg:col-span-7'"
                class="bg-[#241A12] rounded-2xl border border-white/10 p-2 sm:p-3 shadow-lg flex flex-col justify-between space-y-2.5 min-w-0"
            >

                <div
                    :class="isMapFullView ? 'h-[68dvh] min-h-[420px] sm:h-[600px] lg:h-[700px]' : 'h-[340px] sm:h-[440px] md:h-[480px] lg:h-[570px]'"
                    class="relative w-full rounded-xl overflow-hidden border border-white/10 bg-scout-950 transition-[height] duration-300"
                    @mouseleave="disableMapScrollZoom()"
                >
                    <!-- Custom Creative Topographic Lazy-Load Skeleton (Shown while GeoJSON 2.9MB loads lazily) -->
                    <div
                        x-show="mapLoading"
                        x-transition:leave="transition ease-out duration-300"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        class="scout-map-skeleton absolute inset-0 z-30 flex flex-col items-center justify-center p-6 text-center overflow-hidden"
                    >
                        <div class="scout-map-scanline absolute inset-y-0 left-0 w-1/2 pointer-events-none" aria-hidden="true"></div>

                        <div class="relative z-10 flex flex-col items-center max-w-xs">
                            <div class="relative w-16 h-16 flex items-center justify-center mb-4">
                                <span class="scout-veil-ring absolute inset-0 rounded-full border border-dashed border-amberScout-400/55"></span>
                                <span class="w-10 h-10 rounded-xl bg-scout-900 border border-amberScout-400/35 flex items-center justify-center text-amberScout-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                                    </svg>
                                </span>
                            </div>
                            <p class="text-sm font-extrabold text-white tracking-tight">Memuat Atlas 40 Kecamatan</p>
                            <p class="mt-1 text-xs text-scout-300 leading-relaxed">
                                Menyiapkan poligon batas wilayah Kabupaten Bogor dan titik Kwartir Ranting...
                            </p>
                            <button
                                type="button"
                                @click="loadMapAssetsAndInit()"
                                class="mt-4 px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-amberScout-200 border border-white/15 text-[11px] font-bold transition-colors"
                            >
                                Muat Peta Sekarang
                            </button>
                        </div>
                    </div>

                    <!-- Actual Leaflet Mount Node -->
                    <div id="scoutMap" class="w-full h-full z-10" aria-label="Peta sebaran 40 Kwartir Ranting Kabupaten Bogor"></div>

                    <!-- Top-Left Glass Full View Control (Zero Collision with Zoom or Layer Controls on 320px Phones) -->
                    <div x-show="mapReady" x-cloak class="absolute top-2.5 sm:top-3 left-14 sm:left-12 z-20" @mousedown.stop @dblclick.stop>
                        <button
                            type="button"
                            @click="toggleFullView()"
                            :aria-label="isMapFullView ? 'Perkecil tampilan peta' : 'Perluas tampilan peta'"
                            class="map-glass-control inline-flex items-center gap-1.5 min-h-[38px] px-2.5 sm:px-3 py-1.5 rounded-xl text-xs font-bold text-scout-950 hover:bg-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-scout-700"
                        >
                            <!-- Expand icon (shown when not full view) -->
                            <svg x-show="!isMapFullView" class="w-3.5 h-3.5 text-scout-700 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
                            </svg>
                            <!-- Collapse icon (shown when full view) -->
                            <svg x-show="isMapFullView" class="w-3.5 h-3.5 text-scout-700 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 9V4m0 0H4m5 0L3 10m12-6v5m0 0h5m-5 0l6-6M9 15v5m0 0H4m5 0l-6 6m12-6h5m-5 0v5m0-5l6 6"></path>
                            </svg>
                            <span class="hidden sm:inline" x-text="isMapFullView ? 'Perkecil Peta' : 'Full View'"></span>
                            <span class="sm:hidden" x-text="isMapFullView ? 'Kecil' : 'Luas'"></span>
                        </button>
                    </div>

                    <!-- Top-Right Glass Layer Switcher -->
                    <div
                        x-show="mapReady"
                        x-cloak
                        class="absolute top-2.5 sm:top-3 right-2.5 sm:right-3 z-20 flex flex-col items-end"
                        @click.outside="layerMenuOpen = false"
                        @keydown.escape.window="layerMenuOpen = false"
                        @mousedown.stop
                        @dblclick.stop
                    >
                        <button
                            type="button"
                            @click="layerMenuOpen = !layerMenuOpen"
                            :aria-expanded="layerMenuOpen"
                            aria-controls="map-layer-options"
                            class="map-glass-control inline-flex items-center gap-1.5 sm:gap-2 min-h-[38px] px-2.5 sm:px-3 py-1.5 rounded-xl text-xs font-bold text-scout-950 hover:bg-white active:scale-[0.98] transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-scout-700"
                        >
                            <svg class="w-4 h-4 text-scout-700 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                            </svg>
                            <span class="hidden sm:inline text-[11px] uppercase tracking-wide">BATAS &amp; LAYER</span>
                            <span class="sm:hidden text-[11px] uppercase tracking-wide">LAYER</span>
                            <span class="px-1.5 py-0.5 rounded-md bg-scout-950 text-amberScout-200 text-[10px] font-mono font-bold tabular-nums" x-text="activeLayerCount() + '/3'"></span>
                            <svg
                                class="w-3.5 h-3.5 text-scout-600 transition-transform duration-200"
                                :class="layerMenuOpen ? 'rotate-180 text-scout-950' : ''"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <div
                            id="map-layer-options"
                            x-show="layerMenuOpen"
                            x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 -translate-y-1 scale-95"
                            class="mt-2 w-56 sm:w-60 max-w-[calc(100vw-3rem)] bg-white/95 backdrop-blur-xl p-2.5 rounded-xl border border-scout-200 shadow-xl space-y-1 origin-top-right"
                        >
                            <div class="px-2 pb-1.5 mb-1 border-b border-scout-100 text-[10px] font-bold text-scout-600 uppercase tracking-wider">
                                Layer Geospasial
                            </div>
                            <label class="flex items-center gap-2.5 min-h-[42px] px-2.5 py-1.5 rounded-lg text-scout-950 cursor-pointer text-xs font-semibold hover:bg-scout-50 transition-colors">
                                <input type="checkbox" x-model="layers.batasKabupaten" @change="toggleLayer('kabupaten')" class="rounded border-scout-300 text-scout-800 accent-scout-800 focus:ring-scout-700 w-4 h-4">
                                <span>Batas Kabupaten</span>
                            </label>
                            <label class="flex items-center gap-2.5 min-h-[42px] px-2.5 py-1.5 rounded-lg text-scout-950 cursor-pointer text-xs font-semibold hover:bg-scout-50 transition-colors">
                                <input type="checkbox" x-model="layers.batasKecamatan" @change="toggleLayer('kecamatan')" class="rounded border-scout-300 text-scout-800 accent-scout-800 focus:ring-scout-700 w-4 h-4">
                                <span>Batas Kecamatan ({{ $stats['total_kwarran'] }})</span>
                            </label>
                            <label class="flex items-center gap-2.5 min-h-[42px] px-2.5 py-1.5 rounded-lg text-scout-950 cursor-pointer text-xs font-semibold hover:bg-scout-50 transition-colors">
                                <input type="checkbox" x-model="layers.titikKwarran" @change="toggleLayer('markers')" class="rounded border-scout-300 text-scout-800 accent-scout-800 focus:ring-scout-700 w-4 h-4">
                                <span>Titik Kwarran (Pin)</span>
                            </label>
                        </div>
                    </div>

                    <!-- Bottom-Left Scroll-Zoom Guard Hint (Hidden on Touch Devices & When Spotlight Dock Is Open) -->
                    <div x-show="mapReady && !isCoarsePointer && !activeMapKwarran" x-cloak class="absolute bottom-7 sm:bottom-3 left-3 z-20 pointer-events-none">
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold shadow-sm border"
                            :class="mapScrollActive ? 'bg-scout-950/90 text-amberScout-200 border-white/15 backdrop-blur-md' : 'map-glass-control text-scout-900'"
                            x-text="mapScrollActive ? 'Zoom scroll aktif' : 'Klik peta untuk zoom'"
                        ></span>
                    </div>

                    <!-- Bottom-Right Floating Glass Selected-Kwarran Spotlight Dock -->
                    <div
                        x-show="mapReady && activeMapKwarran"
                        x-cloak
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="map-glass-dock absolute bottom-2.5 sm:bottom-3 right-2.5 sm:right-3 left-2.5 sm:left-auto sm:w-80 z-20 rounded-xl p-3 sm:p-3.5 text-white"
                        @mousedown.stop
                        @dblclick.stop
                    >
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-sm flex-shrink-0" :style="activeMapKwarran ? 'background-color:' + getWilayahInfo(activeMapKwarran.wilayah).border : ''" aria-hidden="true"></span>
                                    <p class="text-xs font-extrabold uppercase tracking-tight truncate" x-text="activeMapKwarran ? 'Kwarran ' + activeMapKwarran.nama : ''"></p>
                                </div>
                                <p class="mt-0.5 text-[11px] text-scout-300 truncate" x-text="activeMapKwarran ? activeMapKwarran.wilayah + ' - Kode ' + activeMapKwarran.kode_kwarran : ''"></p>
                            </div>
                            <button
                                type="button"
                                @click="activeMapKwarran = null"
                                aria-label="Tutup panel ringkasan Kwarran"
                                class="w-8 h-8 rounded-lg text-scout-300 hover:bg-white/10 hover:text-white flex items-center justify-center text-base font-bold flex-shrink-0"
                            >&times;</button>
                        </div>
                        <div class="mt-2.5 pt-2.5 border-t border-white/15 flex items-center justify-between gap-3">
                            <div class="text-xs">
                                <span class="text-amberScout-400 font-extrabold tabular-nums" x-text="activeMapKwarran ? activeMapKwarran.jumlah_gudep.toLocaleString() : '0'"></span>
                                <span class="text-scout-300 ml-1">Gugus Depan</span>
                            </div>
                            <button
                                type="button"
                                @click="openKwarranModal(activeMapKwarran)"
                                class="min-h-[36px] px-3 py-1.5 rounded-lg bg-amberScout-400 hover:bg-amberScout-200 text-scout-950 font-extrabold text-[11px] transition-colors whitespace-nowrap"
                            >
                                Lihat Rincian
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Map Legend Caption -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5 sm:gap-2 text-xs text-scout-300 px-1.5">
                    <span>Angka pada pin menandakan jumlah pangkalan Gugus Depan pada masing-masing Kwartir Ranting.</span>
                    <span class="text-amberScout-400 font-bold whitespace-nowrap">Ketuk pin atau poligon untuk fokus</span>
                </div>
            </div>

            <!-- Right (5 cols): Upgraded DATA 40 KECAMATAN Directory -->
            <div
                :class="isMapFullView ? 'lg:col-span-12' : 'lg:col-span-5'"
                class="bg-[#241A12] rounded-2xl border border-white/10 p-4 sm:p-5 shadow-lg flex flex-col justify-between space-y-4 min-w-0"
            >

                <div class="space-y-4">
                    <!-- Directory Header + Real Functional Sort Control -->
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-3.5 border-b border-white/10">
                        <div class="min-w-0">
                            <h3 class="text-base font-extrabold text-white tracking-tight">DATA {{ $stats['total_kwarran'] }} KECAMATAN</h3>
                            <p class="text-xs text-scout-300">Kwartir Ranting Gerakan Pramuka</p>
                        </div>

                        <div class="flex items-center gap-1.5">
                            <div class="inline-flex p-0.5 rounded-lg bg-[#1B140E] border border-white/15 text-[11px] font-bold" role="group" aria-label="Urutkan daftar Kwarran">
                                <button
                                    type="button"
                                    @click="setSort('nama')"
                                    :class="sortBy === 'nama' ? 'bg-amberScout-400 text-scout-950 shadow-sm' : 'text-scout-300 hover:text-white'"
                                    class="min-h-[34px] px-3 py-1 rounded-md transition-colors"
                                >A-Z</button>
                                <button
                                    type="button"
                                    @click="setSort('gudep')"
                                    :class="sortBy === 'gudep' ? 'bg-amberScout-400 text-scout-950 shadow-sm' : 'text-scout-300 hover:text-white'"
                                    class="min-h-[34px] px-3 py-1 rounded-md transition-colors"
                                >Gudep</button>
                            </div>
                            <span class="min-h-[34px] inline-flex items-center px-2.5 py-1 bg-amberScout-400/15 text-amberScout-200 border border-amberScout-400/30 rounded-lg text-[11px] font-mono font-bold whitespace-nowrap tabular-nums">
                                <span x-text="filteredKwarrans.length"></span>/{{ $stats['total_kwarran'] }}
                            </span>
                        </div>
                    </div>

                    <!-- Live Search Input (16px Base on Phones to Prevent iOS Zoom-on-Focus) -->
                    <div class="relative">
                        <label for="kwarran-search" class="sr-only">Cari nama kecamatan atau Kwartir Ranting</label>
                        <input
                            id="kwarran-search"
                            type="search"
                            x-model="searchQuery"
                            @input="filterTable()"
                            placeholder="Cari kecamatan, kode, wilayah, atau ketua..."
                            class="w-full min-h-[46px] pl-10 pr-11 py-2.5 bg-[#1B140E] border border-white/15 rounded-xl text-base sm:text-sm font-medium text-white placeholder:text-scout-400 focus:bg-scout-950 focus:border-amberScout-400 focus:ring-2 focus:ring-amberScout-400/20 focus:outline-none transition-colors"
                        >
                        <svg class="w-4 h-4 text-scout-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <button
                            type="button"
                            x-show="searchQuery"
                            x-cloak
                            @click="searchQuery = ''; filterTable()"
                            aria-label="Hapus kata kunci pencarian"
                            class="absolute right-1.5 top-1/2 -translate-y-1/2 w-10 h-10 flex items-center justify-center rounded-lg text-scout-300 hover:bg-white/10 hover:text-white font-bold text-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400"
                        >&times;</button>
                    </div>

                    <!-- Mobile View (< md): Vertical Card List (0px Horizontal Overflow, Bounded Touch Scroll) -->
                    <div class="md:hidden space-y-2.5 max-h-[460px] overflow-y-auto overscroll-contain scout-scroll pr-0.5">
                        <template x-for="(item, index) in filteredKwarrans" :key="'m-' + item.id">
                            <div
                                :class="activeMapKwarran && activeMapKwarran.id === item.id ? 'border-amberScout-400 bg-[#2E2218]' : 'border-white/10 bg-[#1B140E]'"
                                class="p-3.5 rounded-xl border space-y-3 transition-colors"
                            >
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2.5 h-2.5 rounded-sm flex-shrink-0 ring-1 ring-white/30" :style="'background-color: ' + getWilayahInfo(item.wilayah).border" aria-hidden="true"></span>
                                            <h4 class="text-sm font-extrabold text-white uppercase truncate" x-text="item.nama"></h4>
                                        </div>
                                        <div class="mt-1 flex flex-wrap items-center gap-2 text-[11px]">
                                            <span class="px-2 py-0.5 rounded-md bg-white/[0.06] border border-white/15 font-bold text-amberScout-200" x-text="item.wilayah"></span>
                                            <span class="text-scout-400 font-mono tabular-nums" x-text="item.kode_kwarran"></span>
                                        </div>
                                    </div>
                                    <div class="text-right flex-shrink-0">
                                        <div class="text-base font-extrabold text-white tabular-nums" x-text="item.jumlah_gudep.toLocaleString()"></div>
                                        <div class="text-[10px] font-bold text-scout-400 uppercase">Gudep</div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-2 pt-1">
                                    <button
                                        type="button"
                                        @click="focusKwarranOnMap(item)"
                                        class="min-h-[44px] px-3 py-2 rounded-lg bg-white/[0.06] hover:bg-white/10 text-scout-100 border border-white/15 text-xs font-bold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400"
                                    >
                                        Fokus Peta
                                    </button>
                                    <button
                                        type="button"
                                        @click="openKwarranModal(item)"
                                        class="min-h-[44px] px-3 py-2 rounded-lg bg-amberScout-400 hover:bg-amberScout-200 text-scout-950 text-xs font-extrabold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400"
                                    >
                                        Lihat Detail
                                    </button>
                                </div>
                            </div>
                        </template>

                        <div x-show="filteredKwarrans.length === 0" class="p-6 rounded-xl bg-[#1B140E] border border-white/10 text-center space-y-2">
                            <p class="text-xs font-semibold text-scout-200">Tidak ada Kwarran yang cocok dengan filter ini.</p>
                            <button
                                type="button"
                                @click="searchQuery = ''; filterWilayah('all')"
                                class="inline-flex items-center min-h-[40px] px-3.5 py-2 rounded-lg bg-white/[0.08] border border-white/15 text-xs font-bold text-white hover:bg-white/15"
                            >
                                Tampilkan Semua Kwarran
                            </button>
                        </div>
                    </div>

                    <!-- Desktop & Tablet View (>= md): Structured Data Table with Proportional Gudep Visual -->
                    <div class="hidden md:block overflow-x-auto overflow-y-auto overscroll-contain max-h-[440px] border border-white/10 rounded-xl scout-scroll bg-[#1B140E]">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-[#16100B] sticky top-0 z-10 border-b border-white/10 text-scout-300 font-bold uppercase text-[10px] tracking-wider">
                                <tr>
                                    <th class="py-2.5 px-3 w-9">#</th>
                                    <th class="py-2.5 px-3">Kecamatan</th>
                                    <th class="py-2.5 px-2.5 text-right w-24">Gudep</th>
                                    <th class="py-2.5 px-3 text-center w-20">Detail</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10 text-scout-200">
                                <template x-for="(item, index) in filteredKwarrans" :key="'d-' + item.id">
                                    <tr
                                        @click="focusKwarranOnMap(item)"
                                        :class="activeMapKwarran && activeMapKwarran.id === item.id ? 'bg-amberScout-400/15' : 'hover:bg-white/[0.04]'"
                                        class="transition-colors cursor-pointer group"
                                    >
                                        <td class="py-2.5 px-3 font-mono text-[11px] font-semibold text-scout-400 tabular-nums" x-text="index + 1"></td>
                                        <td class="py-2.5 px-3">
                                            <div class="flex items-center gap-2">
                                                <span class="w-2.5 h-2.5 rounded-sm flex-shrink-0 ring-1 ring-white/25" :style="'background-color: ' + getWilayahInfo(item.wilayah).border" aria-hidden="true"></span>
                                                <span class="font-extrabold text-white uppercase group-hover:text-amberScout-300 transition-colors" x-text="item.nama"></span>
                                            </div>
                                            <div class="mt-0.5 pl-[18px] flex items-center gap-2 text-[10px] text-scout-400">
                                                <span class="font-semibold text-amberScout-200" x-text="item.wilayah"></span>
                                                <span class="font-mono" x-text="item.kode_kwarran"></span>
                                            </div>
                                        </td>
                                        <td class="py-2.5 px-2.5 text-right">
                                            <div class="font-extrabold text-white tabular-nums" x-text="item.jumlah_gudep.toLocaleString()"></div>
                                            <div class="mt-1 ml-auto w-14 h-1 rounded-full bg-white/10 overflow-hidden" aria-hidden="true">
                                                <div class="h-full rounded-full" :style="'width:' + getGudepBarWidth(item.jumlah_gudep) + '%; background-color:' + getWilayahInfo(item.wilayah).border"></div>
                                            </div>
                                        </td>
                                        <td class="py-2.5 px-3 text-center">
                                            <button
                                                type="button"
                                                @click.stop="openKwarranModal(item)"
                                                class="min-h-[36px] px-3 py-1.5 rounded-lg bg-white/[0.07] hover:bg-amberScout-400 text-scout-100 hover:text-scout-950 border border-white/15 text-[11px] font-bold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400"
                                            >
                                                Lihat
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="filteredKwarrans.length === 0">
                                    <td colspan="4" class="text-center py-8 px-4 text-scout-300">
                                        <p class="font-medium">Tidak ditemukan Kwartir Ranting yang cocok dengan pencarian Anda.</p>
                                        <button
                                            type="button"
                                            @click="searchQuery = ''; filterWilayah('all')"
                                            class="mt-2.5 inline-flex items-center px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white font-bold text-xs"
                                        >
                                            Reset Filter
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Directory Footer -->
                <div class="pt-3 flex flex-wrap items-center justify-between gap-2 text-xs text-scout-300 border-t border-white/10">
                    <span class="tabular-nums font-medium" x-text="'Menampilkan ' + filteredKwarrans.length + ' dari {{ $stats['total_kwarran'] }} Kwarran'"></span>
                    <a
                        href="{{ route('export.csv') }}"
                        class="font-bold text-amberScout-400 hover:text-amberScout-200 inline-flex items-center gap-1 underline-offset-4 hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400 rounded"
                    >
                        <span>Unduh CSV</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>
