@php
    $buildInitials = static function (string $fullName): string {
        $base = trim(explode(',', $fullName)[0] ?? $fullName);
        $base = trim((string) preg_replace('/^(?:(?:H|Hj|Drs|Dr|Ir|Prof|KH|K\.H|R|M)\.\s*)+/i', '', $base));
        $parts = preg_split('/\s+/', $base) ?: [];
        $meaningful = array_values(array_filter($parts, static fn (string $p): bool => trim($p) !== ''));

        if (count($meaningful) >= 2) {
            return strtoupper(mb_substr($meaningful[0], 0, 1).mb_substr($meaningful[count($meaningful) - 1], 0, 1));
        }

        return strtoupper(mb_substr($meaningful[0] ?? 'KB', 0, 2));
    };

    $resolveUnitMeta = static function (string $jabatan): array {
        $upper = strtoupper($jabatan);
        if (str_contains($upper, 'MABICAB')) {
            return [
                'group' => 'mabicab',
                'short' => 'Mabicab Kab. Bogor',
                'full' => 'Majelis Pembimbing Cabang',
            ];
        }
        if (str_contains($upper, 'LPK')) {
            return [
                'group' => 'kwarcab',
                'short' => 'LPK Kwarcab Bogor',
                'full' => 'Lembaga Pemeriksa Keuangan',
            ];
        }

        return [
            'group' => 'kwarcab',
            'short' => 'Kwarcab Kab. Bogor',
            'full' => 'Kwartir Cabang Kab. Bogor',
        ];
    };

    $resolveLeaderPhoto = static function ($leader): string {
        if (! empty($leader->foto)) {
            return asset($leader->foto);
        }

        $jabatan = strtolower((string) ($leader->jabatan ?? ''));
        $tag = strtolower((string) ($leader->tag ?? ''));
        $combined = $jabatan.' '.$tag;

        if (str_contains($combined, 'wakil') && str_contains($combined, 'mabicab')) {
            return asset('images/leaders/waka_mabicab.png');
        }
        if (str_contains($combined, 'sekretaris') && str_contains($combined, 'mabicab')) {
            return asset('images/leaders/sek_mabicab.png');
        }
        if (str_contains($combined, 'mabicab')) {
            return asset('images/leaders/ka_mabicab.png');
        }
        if (str_contains($combined, 'lpk')) {
            return asset('images/leaders/ka_lpk.png');
        }
        if (str_contains($combined, 'harian')) {
            return asset('images/leaders/ka_harian.png');
        }
        if (str_contains($combined, 'kwarcab')) {
            return asset('images/leaders/ka_kwarcab.png');
        }

        $fallbackByOrder = [
            1 => 'images/leaders/ka_mabicab.png',
            2 => 'images/leaders/waka_mabicab.png',
            3 => 'images/leaders/sek_mabicab.png',
            4 => 'images/leaders/ka_kwarcab.png',
            5 => 'images/leaders/ka_lpk.png',
            6 => 'images/leaders/ka_harian.png',
        ];

        return asset($fallbackByOrder[(int) ($leader->urutan ?? 1)] ?? 'images/leaders/ka_kwarcab.png');
    };

    $preparedLeaders = $leaders->values()->map(static function ($leader, int $idx) use ($buildInitials, $resolveUnitMeta, $resolveLeaderPhoto): array {
        $unit = $resolveUnitMeta((string) $leader->jabatan);

        return [
            'index' => $idx,
            'id' => $leader->id ?? ($idx + 1),
            'nama' => (string) $leader->nama,
            'jabatan' => (string) $leader->jabatan,
            'tag' => (string) ($leader->tag ?: $leader->jabatan),
            'periode' => (string) ($leader->periode ?: '2025 - 2030'),
            'bio' => $leader->bio ? (string) $leader->bio : '',
            'initials' => $buildInitials((string) $leader->nama),
            'group' => $unit['group'],
            'unitLabel' => $unit['short'],
            'unitFullName' => $unit['full'],
            'portraitUrl' => $resolveLeaderPhoto($leader),
        ];
    })->all();

    $leaderGroups = collect([
        [
            'key' => 'mabicab',
            'title' => 'Majelis Pembimbing Cabang',
            'subtitle' => 'Unsur pimpinan Pemerintah Kabupaten Bogor selaku pembimbing Gerakan Pramuka',
            'items' => array_values(array_filter($preparedLeaders, static fn (array $item): bool => $item['group'] === 'mabicab')),
        ],
        [
            'key' => 'kwarcab',
            'title' => 'Kwartir Cabang & Lembaga Pemeriksa Keuangan',
            'subtitle' => 'Pimpinan pelaksana organisasi dan pengawasan keuangan Kwartir Cabang',
            'items' => array_values(array_filter($preparedLeaders, static fn (array $item): bool => $item['group'] !== 'mabicab')),
        ],
    ])->filter(static fn (array $group): bool => count($group['items']) > 0)->values()->all();
@endphp

<!-- ================= 2. PIMPINAN GERAKAN PRAMUKA SECTION (ARCHIVAL EDITORIAL PORTRAIT PLATES) ================= -->
<section id="pimpinan" class="py-14 sm:py-20 lg:py-28 bg-scout-950 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Masthead -->
        <div data-lazy-reveal class="flex flex-col md:flex-row md:items-end justify-between gap-4 sm:gap-6 pb-8 sm:pb-10 border-b border-white/10">
            <div class="space-y-2 sm:space-y-2.5 max-w-2xl">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white heading-tight leading-[1.14] text-balance">
                    Pimpinan Gerakan Pramuka Kabupaten Bogor
                </h2>
                <p class="text-sm sm:text-base text-scout-300 leading-relaxed max-w-[60ch]">
                    Struktur pimpinan Majelis Pembimbing Cabang, Kwartir Cabang, dan Lembaga Pemeriksa Keuangan Kabupaten Bogor.
                </p>
            </div>

            <div class="flex-shrink-0 md:text-right flex items-baseline gap-2 md:block">
                <p class="text-xs font-medium text-scout-300">Masa Bakti</p>
                <p class="md:mt-0.5 text-sm sm:text-base font-extrabold text-amberScout-400 tracking-tight tabular-nums">
                    {{ $leaders->first()?->periode ?? '2025 - 2030' }}
                </p>
            </div>
        </div>

        <!-- Grouped Editorial Portrait Plates (1-Col Phone, Balanced 2-Col Small Tablet, 3-Col Tablet/Desktop Zero Orphans) -->
        @if(count($leaderGroups) > 0)
            <div class="mt-9 sm:mt-12 space-y-10 sm:space-y-14">
                @foreach($leaderGroups as $group)
                    <div class="space-y-4 sm:space-y-6">
                        <div data-lazy-reveal class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1">
                            <h3 class="text-sm sm:text-[15px] font-extrabold text-white tracking-tight">
                                {{ $group['title'] }}
                            </h3>
                            <p class="text-xs text-scout-400 leading-relaxed">
                                {{ $group['subtitle'] }}
                            </p>
                        </div>

                        <div class="leader-cards-grid grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-5 lg:gap-7">
                            @foreach($group['items'] as $leader)
                                <button
                                    type="button"
                                    data-lazy-reveal
                                    data-reveal-delay="{{ min(240, $loop->index * 70) }}ms"
                                    @click="openLeaderModalByIndex({{ $leader['index'] }}, $el)"
                                    :aria-expanded="leaderModalOpen && activeLeaderIndex === {{ $leader['index'] }}"
                                    :class="leaderModalOpen && activeLeaderIndex === {{ $leader['index'] }} ? 'is-selected' : ''"
                                    class="leader-dossier-card group w-full text-left rounded-2xl bg-[#241A12] border border-white/10 overflow-hidden flex flex-col focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400 focus-visible:ring-offset-2 focus-visible:ring-offset-scout-950 active:scale-[0.988] {{ count($group['items']) === 3 && $loop->last ? 'sm:col-span-2 sm:max-w-[calc(50%-0.625rem)] sm:mx-auto md:col-span-1 md:max-w-none md:mx-0' : '' }}"
                                >
                                    <!-- Pure Archival Studio Portrait Stage (Balanced Height on Phones & Tablets, Zero Overlays) -->
                                    <div class="leader-portrait-stage relative w-full aspect-[4/3.1] sm:aspect-[1/0.88] pt-4 sm:pt-5 lg:pt-6 overflow-hidden flex items-end justify-center select-none">
                                        <span class="leader-studio-light" aria-hidden="true"></span>
                                        <img
                                            src="{{ $leader['portraitUrl'] }}"
                                            alt="Potret Resmi {{ $leader['nama'] }} - {{ $leader['jabatan'] }}"
                                            width="560"
                                            height="560"
                                            loading="lazy"
                                            decoding="async"
                                            class="leader-photo w-full h-full object-contain object-bottom"
                                        >
                                    </div>

                                    <!-- Precision Brass Seam Line (Draws Left-to-Right on Hover) -->
                                    <div class="relative h-px w-full bg-white/10" aria-hidden="true">
                                        <span class="leader-seam-accent"></span>
                                    </div>

                                    <!-- Clean Architectural Typographic Nameplate (Scales Comfortably from 320px to 768px Tablet to Desktop) -->
                                    <div class="p-4 sm:p-5 lg:p-6 flex-1 w-full flex flex-col justify-between gap-3.5 sm:gap-4 bg-[#241A12]">
                                        <div class="space-y-1">
                                            <h4 class="text-base md:text-[15px] lg:text-[1.125rem] font-extrabold text-white leading-snug tracking-[-0.02em] group-hover:text-amberScout-200 transition-colors">
                                                {{ $leader['nama'] }}
                                            </h4>
                                            <p class="text-[13px] lg:text-sm font-medium text-scout-300 leading-snug">
                                                {{ $leader['jabatan'] }}
                                            </p>
                                        </div>

                                        <div class="pt-3 sm:pt-3.5 border-t border-white/10 flex items-center justify-between gap-2">
                                            <span class="text-[11px] lg:text-xs font-semibold text-amberScout-400 truncate">
                                                {{ $leader['unitLabel'] }}
                                            </span>
                                            <span class="inline-flex items-center gap-1.5 lg:gap-2 text-xs font-bold text-scout-100 group-hover:text-amberScout-400 transition-colors flex-shrink-0">
                                                <span class="md:hidden lg:inline">Lihat Profil</span>
                                                <span class="hidden md:inline lg:hidden">Profil</span>
                                                <span class="leader-action-island" aria-hidden="true">
                                                    <svg class="leader-arrow-out w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M5 12h14m-6-6l6 6-6 6"></path>
                                                    </svg>
                                                    <svg class="leader-arrow-in w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M5 12h14m-6-6l6 6-6 6"></path>
                                                    </svg>
                                                </span>
                                            </span>
                                        </div>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="mt-10 p-8 rounded-2xl bg-[#241A12] border border-white/10 text-center text-sm text-scout-300">
                Data pimpinan Kwartir Cabang belum tersedia saat ini.
            </div>
        @endif

    </div>
</section>

<script>
    window.__SCOUT_LEADERS__ = @json($preparedLeaders);
</script>
