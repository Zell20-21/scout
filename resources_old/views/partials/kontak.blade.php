<!-- ================= 6. LOKASI & KONTAK KWARCAB (ARCHITECTURAL CIVIC DIRECTORY) ================= -->
<section id="kontak" class="py-14 sm:py-16 lg:py-24 bg-scout-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 sm:gap-10 lg:gap-14 items-start">

            <!-- Left Column (5 cols): Secretariat Identity & Address -->
            <div data-lazy-reveal class="lg:col-span-5 space-y-5 sm:space-y-6">
                <div class="space-y-2 sm:space-y-2.5">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white heading-tight leading-[1.14] text-balance">
                        Lokasi & Kontak Kwarcab
                    </h2>
                    <p class="text-sm sm:text-base text-scout-300 leading-relaxed">
                        Pusat koordinasi, kesekretariatan, dan layanan verifikasi administrasi Kwartir Cabang Gerakan Pramuka Kabupaten Bogor.
                    </p>
                </div>

                <div class="pt-5 border-t border-white/10 space-y-2">
                    <p class="text-xs font-bold text-amberScout-400">Kantor Kesekretariatan</p>
                    <h3 class="text-base font-extrabold text-white">Sekretariat Kwarcab Kabupaten Bogor</h3>
                    <address class="not-italic text-sm text-scout-300 leading-relaxed">
                        Gedung Graha Pandu, Jl. Bersih No. 1, Komplek Perkantoran Pemkab Bogor, Kel. Tengah, Kec. Cibinong, Kabupaten Bogor, Jawa Barat 16914
                    </address>
                </div>

                <p class="text-xs text-scout-400 leading-relaxed">
                    Kunjungan layanan administrasi dan verifikasi berkas dilayani langsung di sekretariat pada hari dan jam kerja.
                </p>
            </div>

            <!-- Right Column (7 cols): Hairline-Divided Civic Contact Ledger (Touch-Sized Targets) -->
            <div data-lazy-reveal data-reveal-delay="75ms" class="lg:col-span-7">
                <dl class="border-t border-b border-white/10 divide-y divide-white/10">
                    <!-- Telepon -->
                    <div class="py-4 sm:py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-0.5">
                            <dt class="text-xs font-bold text-amberScout-400">Telepon Kesekretariatan</dt>
                            <dd class="text-base font-extrabold text-white tabular-nums">
                                <a href="tel:+622187902211" class="hover:text-amberScout-400 underline-offset-4 hover:underline">(021) 8790-2211</a>
                            </dd>
                        </div>
                        <button
                            type="button"
                            @click="copyContact('telp', '(021) 8790-2211')"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 min-h-[44px] sm:min-h-[40px] px-4 py-2 rounded-xl sm:rounded-lg border border-white/15 bg-[#241A12] hover:bg-amberScout-400 text-scout-100 hover:text-scout-950 text-xs font-bold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400"
                        >
                            <span x-text="copiedField === 'telp' ? 'Tersalin' : 'Salin Nomor'">Salin Nomor</span>
                        </button>
                    </div>

                    <!-- WhatsApp -->
                    <div class="py-4 sm:py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-0.5">
                            <dt class="text-xs font-bold text-amberScout-400">Layanan WhatsApp</dt>
                            <dd class="text-base font-extrabold text-white tabular-nums">
                                <a href="tel:+6281298765432" class="hover:text-amberScout-400 underline-offset-4 hover:underline">+62 812-9876-5432</a>
                            </dd>
                        </div>
                        <button
                            type="button"
                            @click="copyContact('wa', '+62 812-9876-5432')"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 min-h-[44px] sm:min-h-[40px] px-4 py-2 rounded-xl sm:rounded-lg border border-white/15 bg-[#241A12] hover:bg-amberScout-400 text-scout-100 hover:text-scout-950 text-xs font-bold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400"
                        >
                            <span x-text="copiedField === 'wa' ? 'Tersalin' : 'Salin WhatsApp'">Salin WhatsApp</span>
                        </button>
                    </div>

                    <!-- Email -->
                    <div class="py-4 sm:py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-0.5 min-w-0">
                            <dt class="text-xs font-bold text-amberScout-400">Surat Elektronik</dt>
                            <dd class="min-w-0">
                                <a
                                    href="mailto:sekretariat@pramukakabbogor.or.id"
                                    class="text-base font-extrabold text-white hover:text-amberScout-400 underline-offset-4 hover:underline break-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400 rounded"
                                >
                                    sekretariat@pramukakabbogor.or.id
                                </a>
                            </dd>
                            <p class="text-xs text-scout-400">Korespondensi resmi dan permintaan data kwartir.</p>
                        </div>
                        <button
                            type="button"
                            @click="copyContact('email', 'sekretariat@pramukakabbogor.or.id')"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 min-h-[44px] sm:min-h-[40px] px-4 py-2 rounded-xl sm:rounded-lg border border-white/15 bg-[#241A12] hover:bg-amberScout-400 text-scout-100 hover:text-scout-950 text-xs font-bold transition-colors flex-shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amberScout-400"
                        >
                            <span x-text="copiedField === 'email' ? 'Tersalin' : 'Salin Email'">Salin Email</span>
                        </button>
                    </div>

                    <!-- Jam Operasional -->
                    <div class="py-4 sm:py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-0.5">
                            <dt class="text-xs font-bold text-amberScout-400">Jam Operasional Pelayanan</dt>
                            <dd class="text-base font-extrabold text-white tabular-nums">Senin - Jumat, 08.00 - 16.00 WIB</dd>
                            <p class="text-xs text-scout-400">Sabtu, Minggu, dan hari libur nasional tutup.</p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1.5 rounded-lg bg-[#241A12] border border-white/15 text-xs font-bold text-amberScout-200 self-start sm:self-auto whitespace-nowrap">
                            Hari Kerja
                        </span>
                    </div>
                </dl>
            </div>

        </div>
    </div>
</section>
