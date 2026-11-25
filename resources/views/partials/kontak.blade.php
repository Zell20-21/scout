<!-- ================= 6. LOKASI & KONTAK KWARCAB (ARCHITECTURAL CIVIC DIRECTORY) ================= -->
<section id="kontak" class="py-16 lg:py-24 bg-canvas">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">

            <!-- Left Column (5 cols): Secretariat Identity & Address -->
            <div data-lazy-reveal class="lg:col-span-5 space-y-6">
                <div class="space-y-2.5">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-scout-950 heading-tight leading-[1.12] text-balance">
                        Lokasi & Kontak Kwarcab
                    </h2>
                    <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                        Pusat koordinasi, kesekretariatan, dan layanan verifikasi administrasi Kwartir Cabang Gerakan Pramuka Kabupaten Bogor.
                    </p>
                </div>

                <div class="pt-5 border-t border-scout-200 space-y-2">
                    <p class="text-xs font-bold text-scout-600">Kantor Kesekretariatan</p>
                    <h3 class="text-base font-extrabold text-scout-950">Sekretariat Kwarcab Kabupaten Bogor</h3>
                    <address class="not-italic text-sm text-stone-600 leading-relaxed">
                        Gedung Graha Pandu, Jl. Bersih No. 1, Komplek Perkantoran Pemkab Bogor, Kel. Tengah, Kec. Cibinong, Kabupaten Bogor, Jawa Barat 16914
                    </address>
                </div>

                <p class="text-xs text-stone-500 leading-relaxed">
                    Kunjungan layanan administrasi dan verifikasi berkas dilayani langsung di sekretariat pada hari dan jam kerja.
                </p>
            </div>

            <!-- Right Column (7 cols): Hairline-Divided Civic Contact Ledger (Zero Card Soup) -->
            <div data-lazy-reveal data-reveal-delay="75ms" class="lg:col-span-7">
                <dl class="border-t border-b border-scout-200 divide-y divide-scout-200">
                    <!-- Telepon -->
                    <div class="py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-0.5">
                            <dt class="text-xs font-bold text-scout-600">Telepon Kesekretariatan</dt>
                            <dd class="text-base font-extrabold text-scout-950 tabular-nums">(021) 8790-2211</dd>
                        </div>
                        <button
                            type="button"
                            @click="copyContact('telp', '(021) 8790-2211')"
                            class="inline-flex items-center justify-center gap-1.5 min-h-[38px] px-3.5 py-1.5 rounded-lg border border-scout-200 bg-white hover:bg-scout-950 text-scout-900 hover:text-white text-xs font-bold transition-colors self-start sm:self-auto focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-scout-700"
                        >
                            <span x-text="copiedField === 'telp' ? 'Tersalin' : 'Salin Nomor'">Salin Nomor</span>
                        </button>
                    </div>

                    <!-- WhatsApp -->
                    <div class="py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-0.5">
                            <dt class="text-xs font-bold text-scout-600">Layanan WhatsApp</dt>
                            <dd class="text-base font-extrabold text-scout-950 tabular-nums">+62 812-9876-5432</dd>
                        </div>
                        <button
                            type="button"
                            @click="copyContact('wa', '+62 812-9876-5432')"
                            class="inline-flex items-center justify-center gap-1.5 min-h-[38px] px-3.5 py-1.5 rounded-lg border border-scout-200 bg-white hover:bg-scout-950 text-scout-900 hover:text-white text-xs font-bold transition-colors self-start sm:self-auto focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-scout-700"
                        >
                            <span x-text="copiedField === 'wa' ? 'Tersalin' : 'Salin WhatsApp'">Salin WhatsApp</span>
                        </button>
                    </div>

                    <!-- Email -->
                    <div class="py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-0.5 min-w-0">
                            <dt class="text-xs font-bold text-scout-600">Surat Elektronik</dt>
                            <dd class="min-w-0">
                                <a
                                    href="mailto:sekretariat@pramukakabbogor.or.id"
                                    class="text-base font-extrabold text-scout-950 hover:text-scout-600 underline-offset-4 hover:underline break-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-scout-700 rounded"
                                >
                                    sekretariat@pramukakabbogor.or.id
                                </a>
                            </dd>
                            <p class="text-xs text-stone-500">Korespondensi resmi dan permintaan data kwartir.</p>
                        </div>
                        <button
                            type="button"
                            @click="copyContact('email', 'sekretariat@pramukakabbogor.or.id')"
                            class="inline-flex items-center justify-center gap-1.5 min-h-[38px] px-3.5 py-1.5 rounded-lg border border-scout-200 bg-white hover:bg-scout-950 text-scout-900 hover:text-white text-xs font-bold transition-colors self-start sm:self-auto flex-shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-scout-700"
                        >
                            <span x-text="copiedField === 'email' ? 'Tersalin' : 'Salin Email'">Salin Email</span>
                        </button>
                    </div>

                    <!-- Jam Operasional -->
                    <div class="py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-0.5">
                            <dt class="text-xs font-bold text-scout-600">Jam Operasional Pelayanan</dt>
                            <dd class="text-base font-extrabold text-scout-950 tabular-nums">Senin - Jumat, 08.00 - 16.00 WIB</dd>
                            <p class="text-xs text-stone-500">Sabtu, Minggu, dan hari libur nasional tutup.</p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1.5 rounded-lg bg-surface border border-scout-200 text-xs font-bold text-scout-800 self-start sm:self-auto whitespace-nowrap">
                            Hari Kerja
                        </span>
                    </div>
                </dl>
            </div>

        </div>
    </div>
</section>
