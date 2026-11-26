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

    $resolveUnitBadge = static function (string $jabatan): string {
        $upper = strtoupper($jabatan);
        if (str_contains($upper, 'MABICAB')) {
            return 'MABICAB KAB. BOGOR';
        }
        if (str_contains($upper, 'LPK')) {
            return 'LPK KWARCAB BOGOR';
        }

        return 'KWARCAB KAB. BOGOR';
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
@endphp

<!-- ================= 2. PIMPINAN GERAKAN PRAMUKA SECTION (HUMAN STUDIO PORTRAITS + 3D PARALLAX) ================= -->
<section id="pimpinan" class="py-20 lg:py-28 bg-scout-950 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div data-lazy-reveal class="flex flex-col md:flex-row md:items-end justify-between gap-5 pb-10 border-b border-white/10">
            <div class="space-y-2.5 max-w-2xl">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white heading-tight leading-[1.12] text-balance">
                    Pimpinan Gerakan Pramuka Kabupaten Bogor
                </h2>
                <p class="text-sm sm:text-base text-scout-300 leading-relaxed max-w-[60ch]">
                    Struktur pimpinan Majelis Pembimbing Cabang, Kwartir Cabang, dan Lembaga Pemeriksa Keuangan Kabupaten Bogor.
                </p>
            </div>

            <div class="flex-shrink-0">
                <div class="inline-flex items-center gap-2.5 px-4 py-2.5 bg-[#241A12] border border-white/15 rounded-xl text-xs font-bold text-white shadow-sm">
                    <span class="text-scout-300 font-semibold">Masa Bakti</span>
                    <span class="h-3.5 w-px bg-white/15" aria-hidden="true"></span>
                    <span class="tabular-nums text-amberScout-400">{{ $leaders->first()?->periode ?? '2025 - 2030' }}</span>
                </div>
            </div>
        </div>

        <!-- Premium 3D-Parallax Official Human Portrait Grid -->
        <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7">
            @forelse($leaders as $leader)
                @php
                    $initials = $buildInitials($leader->nama);
                    $unitLabel = $resolveUnitBadge($leader->jabatan);
                    $portraitUrl = $resolveLeaderPhoto($leader);
                @endphp
                <article
                    data-lazy-reveal
                    data-reveal-delay="{{ min(320, $loop->index * 65) }}ms"
                    class="leader-dossier-card group rounded-2xl bg-[#241A12] border border-white/10 overflow-hidden flex flex-col justify-between"
                >
                    <!-- Interactive Light-Studio Human Portrait Stage -->
                    <div
                        @click="openLeaderModal({{ json_encode($leader) }}, '{{ $initials }}', '{{ $portraitUrl }}')"
                        class="relative h-72 sm:h-80 overflow-hidden cursor-pointer select-none"
                        style="background: radial-gradient(circle at 50% 42%, #FFFFFF 0%, #F5F1EA 62%, #E9E0D2 100%);"
                    >
                        <!-- Plane 1: Subtle Topographic Contour Backdrop (Parallax Opposite Cursor) -->
                        <svg
                            class="leader-topo-bg absolute inset-0 w-full h-full text-scout-600/15 pointer-events-none"
                            viewBox="0 0 420 320"
                            fill="none"
                            preserveAspectRatio="xMidYMid slice"
                            aria-hidden="true"
                        >
                            <path d="M-30 250 C 60 190, 140 285, 235 215 C 320 150, 370 210, 460 140" stroke="currentColor" stroke-width="1" />
                            <path d="M-20 205 C 75 135, 155 235, 250 165 C 335 100, 385 160, 460 95" stroke="currentColor" stroke-width="0.9" />
                            <path d="M-10 155 C 85 90, 170 180, 265 115 C 345 60, 400 105, 465 45" stroke="currentColor" stroke-width="0.75" />
                            <path d="M10 100 C 110 42, 195 125, 290 68 C 360 28, 415 62, 465 18" stroke="currentColor" stroke-width="0.65" />
                        </svg>

                        <!-- Plane 2: Subtle Concentric Brass Reticle Halo behind Subject -->
                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none" aria-hidden="true">
                            <div class="leader-reticle w-56 h-56 rounded-full border border-dashed border-amberScout-600/50"></div>
                        </div>

                        <!-- Plane 3: Real Official Human Portrait (Blended seamlessly into warm studio ground) -->
                        <div class="relative z-10 w-full h-full flex items-end justify-center px-4 pt-6 overflow-hidden">
                            <img
                                src="{{ $portraitUrl }}"
                                alt="Potret Resmi {{ $leader->nama }} - {{ $leader->jabatan }}"
                                width="560"
                                height="560"
                                loading="lazy"
                                decoding="async"
                                class="leader-photo w-full h-full object-contain object-bottom mix-blend-multiply"
                            >
                        </div>

                        <!-- Dynamic Pointer-Tracked Specular Glow -->
                        <div class="leader-spotlight absolute inset-0 z-10 pointer-events-none" aria-hidden="true"></div>

                        <!-- One-Pass Studio Metallic Glint Sweep -->
                        <div class="leader-sheen absolute inset-0 z-10 pointer-events-none" aria-hidden="true"></div>

                        <!-- Plane 4: Machined Corner Registration Ticks -->
                        <span class="leader-corner leader-corner-tl absolute top-3.5 left-3.5 z-20 w-3.5 h-3.5 border-t-[1.5px] border-l-[1.5px] border-scout-700/45 pointer-events-none" aria-hidden="true"></span>
                        <span class="leader-corner leader-corner-tr absolute top-3.5 right-3.5 z-20 w-3.5 h-3.5 border-t-[1.5px] border-r-[1.5px] border-scout-700/45 pointer-events-none" aria-hidden="true"></span>
                        <span class="leader-corner leader-corner-bl absolute bottom-3.5 left-3.5 z-20 w-3.5 h-3.5 border-b-[1.5px] border-l-[1.5px] border-scout-700/45 pointer-events-none" aria-hidden="true"></span>
                        <span class="leader-corner leader-corner-br absolute bottom-3.5 right-3.5 z-20 w-3.5 h-3.5 border-b-[1.5px] border-r-[1.5px] border-scout-700/45 pointer-events-none" aria-hidden="true"></span>

                        <!-- Top Floating Tag & Period inside Studio Frame -->
                        <div class="absolute top-0 inset-x-0 z-20 flex items-center justify-between gap-2 px-4 pt-4 pointer-events-none">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-extrabold tracking-wide bg-scout-950/85 backdrop-blur-md text-amberScout-200 border border-white/15 shadow-sm">
                                {{ $leader->tag }}
                            </span>
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-mono font-bold text-scout-900 bg-white/80 backdrop-blur-sm border border-scout-200/80">
                                {{ $leader->periode }}
                            </span>
                        </div>

                        <!-- Plane 5: Kinetic Frosted Dark-Glass Dossier Curtain on Hover/Focus -->
                        <div class="leader-curtain absolute inset-x-0 bottom-0 z-20 px-5 py-3.5 bg-scout-950/90 backdrop-blur-md border-t border-white/15 flex items-center justify-between gap-3">
                            <span class="text-[11px] font-semibold text-scout-200 truncate">
                                {{ $unitLabel }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-extrabold text-amberScout-400 whitespace-nowrap">
                                <span>Buka Dossier</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </span>
                        </div>
                    </div>

                    <!-- Lower Crisp Architectural Identity Block -->
                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-5 border-t border-white/10">
                        <div class="space-y-1.5">
                            <p class="text-[11px] font-bold text-amberScout-400">
                                {{ $unitLabel }}
                            </p>
                            <h3 class="text-lg font-extrabold text-white leading-snug tracking-tight group-hover:text-amberScout-200 transition-colors">
                                {{ $leader->nama }}
                            </h3>
                            <p class="text-sm font-medium text-scout-300 leading-relaxed">
                                {{ $leader->jabatan }}
                            </p>
                        </div>

                        <div class="pt-4 border-t border-white/10 flex items-center justify-between gap-3 text-xs">
                            <span class="text-scout-400 font-medium tabular-nums">
                                Periode {{ $leader->periode }}
                            </span>
                            <button
                                type="button"
                                @click="openLeaderModal({{ json_encode($leader) }}, '{{ $initials }}', '{{ $portraitUrl }}')"
                                class="inline-flex items-center gap-1.5 min-h-[36px] px-3 py-1.5 rounded-lg font-bold text-scout-100 bg-white/[0.07] hover:bg-amberScout-400 hover:text-scout-950 border border-white/15 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400"
                            >
                                <span>Lihat Profil</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Bottom Gold Precision Sweep Bar -->
                    <div class="leader-gold-rail h-[3px] w-full bg-amberScout-500" aria-hidden="true"></div>
                </article>
            @empty
                <div class="md:col-span-2 lg:col-span-3 p-8 rounded-2xl bg-[#241A12] border border-white/10 text-center text-sm text-scout-300">
                    Data pimpinan Kwartir Cabang belum tersedia saat ini.
                </div>
            @endforelse
        </div>

    </div>
</section>
