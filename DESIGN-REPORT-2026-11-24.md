# Laporan Desain & Polish Landing Page Smart Scout (Opsi A)

- **Tanggal:** 24 November 2026
- **Branch:** `design/polish-landing-premium`
- **Arah Terpilih:** Opsi A — Editorial Kelembagaan ("Arsip & Atlas Resmi Kwarcab")
- **Backup Sebelum Perubahan:** `D:\backup-scout-design-2026-11-24\home.blade.php` & `app.blade.php`
- **Screenshot Before / After:** `D:\backup-scout-design-2026-11-24\before-{360,768,1280}.png`, `after-{360,768,1280}.png`, `after-hero-{360,1280}.png`, & `after-login-modal-{360,1280}.png`

---

## 1. Perbandingan Sebelum vs Sesudah

| Aspek | Sebelum (`before`) | Sesudah (`after`) |
|---|---|---|
| **Struktur Blade** | 1 file monolit `home.blade.php` (116,4 KB / 1.716 baris) | Dipecah menjadi 7 partial (`partials/hero`, `pimpinan`, `wilayah`, `satudata`, `epusda`, `kontak`, `login-modal`) + `home.blade.php` sebagai komposer ramping |
| **Layout Mobile `360px`** | Pecah & overflow horizontal di seluruh halaman (tabel 6 kolom memotong navbar, hero, dan kartu) | **0 px overflow** (`scrollWidth = 360`, `innerWidth = 360`); daftar Kwarran berubah menjadi kartu vertikal mobile-first dengan tombol 44px |
| **Layout Tablet `768px` & Desktop `1280px`** | Tombol "Unduh Rekap Data" terlipat 3 baris di `768px`; 3 CTA hero bersaing | **0 px overflow** (`768/768` & `1265/1280`); CTA bersih 1 baris; Hero editorial full-bleed dengan 1 CTA utama + 1 CTA modal login |
| **Hero Visual & Data Strip** | Kotak video palsu (`videoModalOpen`), kemudian sempat kartu split dengan duplikasi angka di 4 kartu SaaS bawah | **Fotografi asli Upacara Api Unggun Gerakan Pramuka** (`public/images/hero-pramuka-bogor.jpg`, arsip CC0 lokal) dengan scrim keterbacaan coklat-espresso + **satu pita data arsitektural terpadu** di tepi bawah Hero (`$stats['total_kwarran']`, `4` Wilayah, `$stats['total_gudep']`, `$leaders->count()`, 0 duplikasi, 0 hardcode) |
| **Alur Masuk Portal e-Pusda** | Formulir login besar tertanam langsung di tengah landing page publik | Bagian `#epusda` menjadi gerbang akses ringkas (4 peran + tombol utama **"Masuk ke e-Pusda"**), membuka **Login Modal Split Editorial** (`partials/login-modal.blade.php`) dari Navbar, Hero, Satu Data, dan `#epusda`; panel **"Akun Demo (Khusus Uji Coba Lokal)"** (`Demo Kwarcab`, `Demo Kwarran`, `Demo Pembina`) dan **Tingkatan Hak Akses** dipertahankan dengan tampilan bersih tanpa emoji |
| **Avatar Pimpinan** | Kotak abu-abu `aspect-[4/3]` berisi siluet kosong generik | Kartu direktori resmi dengan **monogram inisial 2 huruf** (`RS`, `AR`, `AJ`, `AR`, `MM`, `MR`) yang dihitung otomatis mengabaikan gelar depan/belakang |
| **Disiplin Warna & Gradient** | 30x `bg-gradient-*`, 1x bar pelangi, 16x `backdrop-blur`, 6+ warna aksen bertabrakan | **0x `bg-gradient`**, **0 bar pelangi**, **1x `backdrop-blur`** (hanya sticky header); satu palet terkunci `scout` + `amberScout` + kertas `#FAF7F2` + putih |
| **Interaksi Peta Leaflet** | `scrollWheelZoom: true` membajak scroll halaman; `bogor-kecamatan.js` (2,92 MB) blocking | `scrollWheelZoom: false` (aktif hanya setelah peta diklik, mati saat mouse keluar); `bogor-kecamatan.js` dimuat `defer` non-blocking; 39 pin GPS valid aktif (`3201241` NULL tidak diplot di 0,0) |
| **Aksesibilitas & Kontras** | `text-slate-400` pada putih (2.56:1 FAIL) & `#FAF7F2` (2.40:1 FAIL); modal tanpa `Escape`; `alert()` untuk lupa sandi | Kontras teks sekunder dinaikkan ke `slate-600`/`scout-700` (WCAG AA >= 4.5:1); skip-link keyboard; modal `role="dialog"` + `Escape`; lupa sandi memakai disclosure inline jujur |
| **Beban Konfigurasi** | `darkMode: 'class'` (0 class `dark:`), palet `forest` (0 pemakaian), CSS `.map-badge`/`.scout-glow` tak terpakai | Dihapus seluruhnya dari `layouts/app.blade.php` |
| **Motion** | Tidak terstruktur (`animate-pulse` dekoratif pada eyebrow) | GSAP 3.12 + ScrollTrigger ringan (hero settle dari kondisi terlihat, counter angka `$stats`, micro-lift kartu `2px`, indikator section aktif di navbar), 100% mati saat `prefers-reduced-motion` |

---

## 2. Sistem Brand yang Dikunci (Palet & Tipografi)

### Palet Warna
- **Primer (`scout`):** `50 #FDF9F3` s.d. `950 #261408` (coklat kelembagaan Pramuka untuk tombol utama, teks ink, bingkai direktori, Kartu Atlas, dan pita gelap).
- **Aksen Hangat (`amberScout`):** `50 #FFFBEB`, `100 #FEF3C7`, `200 #FDE68A`, `500 #D97706`, `600 #B45309`, `700 #92400E` (garis bingkai emas tipis, lencana tag jabatan, highlight catatan GAP-1).
- **Permukaan:** Kertas hangat `#FAF7F2` dan putih `#FFFFFF` bergantian antar section.
- **Aksen Fungsional Tunggal:** `emerald` (`emerald-800` pada `emerald-50`) khusus status `"Aktif"` dan notifikasi sukses.
- **Kartografi Peta Leaflet (4 Wilayah Romawi):** 4 nada bumi serasi (`#6E451F` Wilayah I, `#B45309` Wilayah II, `#2D5A3D` Wilayah III, `#57534E` Wilayah IV) dengan tombol filter UI seragam menggunakan palet `scout`.

### Tipografi
- **Headline Display:** `Playfair Display` (serif, `text-balance`) khusus H1 Hero & H2 section utama (1–2 baris).
- **Body & UI:** `Plus Jakarta Sans` untuk seluruh navigasi, kartu, tabel, form, dan body copy (`max-w-[62ch]`, `tabular-nums` pada angka).

---

## 3. Klaim & Fitur yang Dihapus + Alasannya

| Item Lama | Alasan Penghapusan | Pengganti Jujur |
|---|---|---|
| Tombol play + modal video kosong (`videoModalOpen`) | Tidak ada sumber video MP4/YouTube; modal hanya kotak hitam kosong | Dihapus total; diganti Kartu Atlas & Arsip Kwarcab berbasis data nyata `$stats` |
| Badge `"E-Sertifikasi & KTA Online"` + 4 poin klaim KTA barcode / akreditasi / disposisi surat | Fitur tersebut tidak ada di codebase | Penjelasan jujur 4 hak akses Portal e-Pusda yang tersedia + akses dashboard pengurus |
| Klaim `"Pembaruan data otomatis & sinkronisasi pusat"` & `"real-time per semester aktif"` | Data dikelola lewat sync/seeder, bukan sinkronisasi otomatis | Keterangan faktual sebaran `{{ $stats['total_kwarran'] }}` Kwarran di 4 Wilayah |
| Kartu stat `"100% Terintegrasi Digital"` | Klaim tanpa dasar & satuan tidak seragam | 4 angka nyata terhitung dari variabel: `$stats['total_kwarran']` Kwarran, `4` Wilayah, `$stats['total_gudep']` Gugus Depan, `$leaders->count()` Pimpinan |
| Toggle `ID / EN` (`EN` mati), fake dropdown periode (`v`), sub-tab `"Sebaran Gugus Depan"` mati, tombol `"Filter Laporan"` palsu | Kontrol mati / menyesatkan (melanggar antislop R-26) | Dihapus; periode dijadikan badge statis, hanya tombol fungsi nyata (`Unduh Rekap Data (CSV)`, pencarian, filter Wilayah I–IV) yang dipertahankan |
| Emoji `⚡` pada panel demo + klaim `"Enkripsi TLS 256-bit..."` + `javascript:void(0)` `alert()` Lupa Sandi | Emoji AI, klaim TLS palsu di HTTP lokal, `alert()` kasar | **Sesuai Koreksi #1:** fungsi `quickLogin` demo **dipertahankan**, emoji dihapus, dilabeli tegas `"Akun Demo (Khusus Uji Coba Lokal — Bukan Akun Produksi)"`; Lupa Sandi diubah ke disclosure inline jujur |
| 4 link Medsos `href="#"` + 3 link Footer `href="#"` | 7 tautan mati | Dihapus seluruhnya (0 `href="#"`) |
| Koordinat `-6.4842, 106.8524` & link generik `https://maps.google.com` | **Sesuai Koreksi #2:** verifikasi terhadap `smartscout_dbpramuka.app_md_instansi` (`kwarcab_bogor`) menunjukkan perbedaan alamat/koordinat (`Jl. Segar III`, `-6.475994, 106.827085` vs `Jl. Bersih No. 1`, `-6.4842, 106.8524`) | Menampilkan alamat teks bersih tanpa tautan Google Maps hingga koordinat resmi dikonfirmasi |

---

## 4. Yang Sengaja Tidak Diubah

- Database (`scout` & `smartscout_dbpramuka`), migration, seeder, model (`Kwarran`, `Leader`, `User`).
- Route (`routes/web.php`), `HomeController`, `AuthController`, middleware rate limiting (`throttle:10,1`).
- View lain di luar lingkup (`dashboard.blade.php`, `welcome.blade.php`).
- Seluruh ID anchor & container (`#hero`, `#pimpinan`, `#wilayah`, `#satudata`, `#epusda`, `#kontak`, `#scoutMap`), nama variabel view (`$leaders`, `$kwarrans`, `$stats`, `$captchaCode`), dan endpoint (`/api/kwarrans`, `/export/csv`, `/portal/login`, `/api/refresh-captcha`).
- Catatan GAP-1 (`siaga`/`penggalang`/`penegak`/`pandega`/`total_anggota` = 0 sambil menunggu sumber resmi).

---

## 5. Hasil Audit Ulang & Verifikasi Akhir (Fase 3)

- **Audit Ulang `/superior-ui-audit`:** **0 temuan KRITIS**, 0 temuan TINGGI.
- **Review `/ponytail-review`:** `Lean already. Ship.` (0 abstraksi spekulatif, 0 dead CSS/config, 6 partial sesuai batas tanggung jawab section).
- **Verifikasi HTML & Endpoint (`fase3_verify.php`):** 30/30 PASS — `http://scout.test/` `200 OK`; seluruh 7 ID hadir; `0` kemunculan `100%`, `otomatis`, `E-Sertifikasi`, `KTA Online`, `videoModalOpen`, `href="#"`, `WILAYAH 5`, `animate-pulse`, `darkMode`, `forest-*`, `bg-gradient`, `linear-gradient(90deg`, `javascript:void`, em-dash `—`; `0` angka hardcode `4440` di Blade; foto Hero `/images/hero-pramuka-bogor.jpg` terverifikasi `200 OK`; Login Modal + Demo Credentials hadir; `0` aset lokal 404; `/api/kwarrans` = 40; `?wilayah=Wilayah%20I` = 10; `/export/csv` = 42 baris.
- **Verifikasi Interaktif Live via Edge CDP (`360px`, `768px`, `1280px`):**
  - Horizontal overflow: **0 px** di semua lebar (`360/360`, `768/768`, `1265/1280`).
  - Hero opacity: `1` di semua viewport.
  - Marker peta: **39 pin GPS valid** (`3201241` Ciseeng dengan GPS `NULL` tidak terplot di `0,0`).
  - Uji klik di `1280px` dan `360px`: filter `WILAYAH I` -> 10 marker, search `Cibinong` -> 1 marker, dropdown `BATAS & LAYER` toggle `3/3` -> `2/3` -> `3/3`, tombol **"Masuk ke e-Pusda"** membuka Login Modal, `Demo Kwarcab` mengisi form + captcha, tombol submit terlihat penuh tanpa scroll di `1280x800`, tombol `Lupa Kata Sandi?` membuka panel bantuan inline, dan tombol `Escape` menutup modal.
  - Console errors: **0**, uncaught exceptions: **0**, local network `>= 400`: **0**, broken local images: **0**.
- **PHPUnit (`php artisan test --compact`):** **8 passed, 561 assertions**.

---

## 6. Tindak Lanjut yang Disarankan (Di Luar Fase Ini)

1. **Migrasi Tailwind CDN ke Vite build lokal (`@tailwindcss/vite`):** paket sudah ada di `package.json`; migrasi ke build lokal akan menghapus runtime compiler CDN (`cdn.tailwindcss.com`) dan memangkas waktu render awal.
2. **Konfirmasi alamat & koordinat resmi Sekretariat Kwarcab:** pastikan apakah alamat publik memakai `Gedung Graha Pandu, Jl. Bersih No. 1` atau `Jl. Segar III, Tengah, Cibinong (-6.475994, 106.827085)` dari `app_md_instansi` sebelum menautkan tombol Google Maps.
3. **Aset visual asli:** tambahkan foto resmi 6 pimpinan Kwarcab ke `public/images/leaders/` (untuk menutup GAP-2) dan video profil resmi bila sudah tersedia.
4. **Data keanggotaan per golongan (GAP-1):** setelah sumber resmi (Excel/laporan tahunan) tersedia dari tim, perbarui seeder/sync untuk mengganti nilai `0` pada Siaga/Penggalang/Penegak/Pandega.
