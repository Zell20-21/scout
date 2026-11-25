# Laporan Sinkronisasi Data Legacy Smart Scout (Opsi A)

- **Tanggal:** 24 November 2026
- **Branch:** `sync/legacy-opsi-a`
- **Strategi:** Opsi A — Import database legacy `smartscout_dbpramuka` ke database MySQL terpisah (read-only), lalu sinkronisasi atomik & idempotent ter-mapping ke skema Laravel pada database `scout`.
- **Kebijakan Privasi:** Dokumen ini **bebas data pribadi** (tidak memuat nama orang, nomor telepon, alamat email, NIA, maupun nilai hash kata sandi).

---

## 1. Ringkasan Eksekusi & Perintah yang Dijalankan

Seluruh fase berjalan berurutan tanpa perintah destruktif (`migrate:fresh`, `migrate:refresh`, `db:wipe`, `DROP`, `TRUNCATE` tidak digunakan).

| Fase | Ringkasan | Status |
|---|---|---|
| **Fase 0** | Verifikasi Laragon mati & Flock aktif, baseline `http://scout.test/` 200 OK, backup `.env` -> `.env.backup-2026-11-24`, export DB `scout` -> `D:\backup-scout-legacy-2026-11-24\scout-sebelum-sync.sql`, salin dump `.sql.gz` ke luar repo, perbarui `.gitignore`, buat branch `sync/legacy-opsi-a`. | Selesai |
| **Fase 1** | Buat DB `smartscout_dbpramuka` (`utf8mb4_unicode_ci`) dan import 306 pernyataan SQL dari `smartscout_dbpramuka.sql.gz`. Verifikasi cocok 100%: **38 tabel**, **116.939 baris** (`pandukec=40`, `instansi=43`, `kwartirsdm=576 [aktif 546, flag_del=1 30]`, `pandujab=116`, `gudep=4.440 [AKTIF 2.698, TIDAK AKTIF 1.742]`, `gudepsdm=11.396`, `anggota=253`, `datarepdata=322`, `panduwil=4`, `user=51`, `kel=91.091`, `kec=6.837`). Tidak ada salinan dump di dalam repo. | Selesai |
| **Fase 2** | Tambah koneksi `legacy` (read-only) di `config/database.php` mengarah ke `smartscout_dbpramuka`; koneksi default tetap `mysql` (`scout`). Uji `SELECT COUNT(*) FROM app_md_pandukec` = `40`. | Selesai |
| **Fase 3** | Tambah migration aditif non-destruktif `2026_11_24_193000_make_kwarran_coordinates_nullable.php` dan command `app/Console/Commands/SyncLegacyScoutData.php` (`scout:sync-legacy {--dry-run} {--force}`). Uji `--dry-run` bersih 0 error, lalu jalankan `--force` 2x (run 1: `stale_removed=40/6`; run 2: `stale_removed=0/0` — idempotent). | Selesai |
| **Fase 4** | Perbarui filter wilayah ke 4 Wilayah Romawi (`Wilayah I`–`Wilayah IV`, hapus `Wilayah 5`) di `HomeController` dan `home.blade.php`, tambahkan catatan GAP-1, perbarui label total gudep dinamis (`4,440`), tambahkan guard GPS `NULL` di peta Leaflet, perbarui `APP_URL=http://scout.test`, jalankan `config:clear` dan `view:clear`. | Selesai |
| **Fase 5** | Perbarui `ScoutDataSeeder.php` (otomatis memanggil `scout:sync-legacy --force` jika DB `legacy` tersedia, dengan fallback non-PII untuk CI/PHPUnit agar tidak ada data pribadi di Git). Uji penuh di DB kosong terpisah `scout_test` (`migrate` + `db:seed` -> 40/6/4.440/3). | Selesai |
| **Fase 6** | Verifikasi akhir terhadap DB `scout`, DB `smartscout_dbpramuka` (tetap utuh 38 tabel / 116.939 baris), `migrate:status` (6/6 Ran), HTTP live `http://scout.test/`, `/api/kwarrans`, `/export/csv`, Pint, PHPUnit (`8 passed, 561 assertions`), dan `git status`. | Selesai |

### Perintah Utama yang Dijalankan
```powershell
git checkout -b sync/legacy-opsi-a
php artisan config:clear --no-interaction
php artisan migrate --no-interaction
php artisan scout:sync-legacy --dry-run
php artisan scout:sync-legacy --force
php artisan scout:sync-legacy --force
php artisan view:clear --no-interaction
vendor\bin\pint --dirty --format agent
php artisan test --compact
php artisan migrate:status --no-interaction
```

---

## 2. Perbandingan Angka SEBELUM vs SESUDAH Sync (DB `scout`)

| Metrik | SEBELUM Sync (Seeder Lama) | SESUDAH Sync (Data Asli Legacy) | Catatan |
|---|---:|---:|---|
| `total_kwarran` | 40 | **40** | Kode resmi `3201010`–`3201300`, 10 per Wilayah (`I`–`IV`) |
| `leaders` | 6 | **6** | Pengurus Kwarcab aktif (`id_instansi IN (1,2,3)`, `flag_del=0`), periode `2025 - 2030` |
| `users` | 3 | **3** | Tidak diubah di Fase 1 (lihat GAP-3) |
| `total_gudep` | 943 | **4.440** | Cocok 100% antara `app_md_pandukec.jum_gudep` dan `COUNT(app_md_gudep)` |
| `total_siaga` | 22.360 | **0** | GAP-1 — tidak ada sumber resmi di DB legacy |
| `total_penggalang` | 46.240 | **0** | GAP-1 — tidak ada sumber resmi di DB legacy |
| `total_penegak` | 17.220 | **0** | GAP-1 — tidak ada sumber resmi di DB legacy |
| `total_pandega` | 2.087 | **0** | GAP-1 — tidak ada sumber resmi di DB legacy |
| `grand_total` (`total_anggota`) | 87.907 | **0** | GAP-1 — tidak ada sumber resmi di DB legacy |
| Koordinat GPS Valid / NULL / `(0,0)` | 40 / 0 / 0 | **39 / 1 / 0** | 1 Kwarran (`3201241` / `kwarran_ciseeng`) -> `NULL` karena `gps_long` tidak valid |

---

## 3. Mapping Resmi & Keputusan Teknis saat Ambigu

### 3A. Tabel `kwarrans` (40 baris)
- **Join `app_md_pandukec` <-> `app_md_instansi` (`cat_instansi = 'KWARRAN'`, `flag_del = 0`):** Berhasil **40/40 strict match** setelah menghapus prefix `KWARRAN ` dan normalisasi huruf besar/spasi. `id_panduwil` antara `app_md_pandukec` dan `app_md_instansi` konsisten 40/40 tanpa perbedaan.
- **Cross-check `jumlah_gudep`:** Seluruh 40 Kwarran memiliki nilai `app_md_pandukec.jum_gudep` yang identik dengan `COUNT(app_md_gudep WHERE flag_del = 0)` — total **4.440** dengan **0 selisih**.
- **Ketua aktif (`id_pandujab = 18`, `flag_del = 0`):** Tersedia tepat 1 ketua aktif untuk seluruh 40/40 Kwarran (9 baris dengan `flag_del = 1` diabaikan).
- **Keputusan Koordinat GPS (`3201241` / `kwarran_ciseeng`):** Nilai mentah `gps_long` memuat suffix ekstra `,19.75` sehingga gagal validasi numerik. Karena skema awal `kwarrans.latitude`/`longitude` bertipe `decimal(10,7) NOT NULL`, dibuat **1 migration aditif non-destruktif** (`2026_11_24_193000_make_kwarran_coordinates_nullable.php`) agar kolom koordinat mendukung `NULL`. Untuk `3201241`, pasangan koordinat disimpan sebagai `latitude = NULL, longitude = NULL` dan dijaga di frontend (`hasValidCoordinates(item)`) agar tidak pernah terplot pada titik `(0, 0)`. Karena itulah `migrate:status` saat ini menunjukkan **6/6 Ran** (5 migration awal + 1 migration aditif nullable koordinat).
- **Penghapusan data dummy usang tanpa `TRUNCATE`/`DROP`:** Karena kunci `kode_kwarran` berubah dari format dummy (`09.01.xx`) ke kode resmi (`3201xxx`), command menjalankan `updateOrCreate` untuk 40 baris resmi lalu menghapus baris non-synced (`whereNotIn('kode_kwarran', $syncedCodes)->delete()`) di dalam **satu transaksi atomik** yang sama.
- **Pembagian Wilayah:** Mengikuti `app_md_panduwil` resmi yaitu 4 Wilayah Romawi (`Wilayah I` = 10, `Wilayah II` = 10, `Wilayah III` = 10, `Wilayah IV` = 10). Label julukan lama seperti `(Cibinong Raya)` pada Wilayah 1 dihapus karena tidak akurat secara geografis terhadap DB asli (`kwarran_cibinong` berada di `Wilayah IV`).

### 3B. Tabel `leaders` (6 baris)
- **Sumber:** `app_md_kwartirsdm WHERE id_instansi IN (1, 2, 3) AND flag_del = 0 ORDER BY order_kwartirsdm` menghasilkan tepat **6 baris** (`legacy_id`: 1, 84, 85, 2, 3, 86; `order`: 1–6; `id_pandujab`: 30, 92, 93, 36, 34, 37).
- **Normalisasi Jabatan & Tag:** Title Case dengan mempertahankan singkatan `LPK` (`Ketua Mabicab`, `Wakil Ketua Mabicab`, `Sekretaris Mabicab`, `Ketua Kwarcab`, `Ketua LPK`, `Ketua Harian Kwarcab` -> tag `Ketua Harian`).
- **Periode:** Diambil dinamis dari `masabakti_start`–`masabakti_end` instansi Kwarcab (`2025 - 2030`), bukan hardcode `2020 - 2025`.
- **Foto & Bio:** `foto = NULL` (terverifikasi tidak ada file `leader*.jpg` di `public/`), `bio = NULL` (seluruh 6 baris `comt_kwartirsdm` bernilai kosong/`-`/`0`).

### 3C. Strategi `ScoutDataSeeder.php` (Anti-PII di Git)
- Untuk mencegah data pribadi nyata (nama pengurus, telepon, alamat) ikut tersimpan di riwayat Git, `ScoutDataSeeder` otomatis memanggil `scout:sync-legacy --force` bila koneksi `legacy` tersedia di luar environment unit test. Pada environment tanpa DB legacy (CI / SQLite test), seeder memakai snapshot struktural non-PII dengan 40 kode Kwarran resmi (`total_gudep = 4.440`, `siaga..total_anggota = 0`) dan 6 slot jabatan pimpinan (`2025 - 2030`).

---

## 4. Daftar GAP & Pertanyaan Konfirmasi

### GAP-1 — Angka Anggota per Golongan (KRITIS)
- **Status:** `siaga`, `penggalang`, `penegak`, `pandega`, dan `total_anggota` diisi `0` pada seluruh 40 Kwarran, disertai catatan eksplisit pada halaman utama (`home.blade.php`).
- **Bukti di DB Legacy:**
  - `SUM(app_md_pandukec.jum_pandu_tot)` hanya `253` (setara 253 baris input di `app_md_anggota`, hanya 14 dari 40 kecamatan > 0).
  - `app_md_datarepdata.val_col1` berisi nilai seragam/placeholder yang belum tervalidasi.
  - `SUM(app_md_gudep.jum_siswa)` = `1.287.859` adalah jumlah siswa sekolah di pangkalan, bukan anggota Pramuka aktif per golongan.

### GAP-2 — Foto & Bio Pimpinan Kwarcab
- Tidak ada kolom foto pada `app_md_kwartirsdm` dan tidak ada file foto pimpinan di `public/`.
- Seluruh 6 baris pimpinan di legacy memiliki `comt_kwartirsdm` kosong/`-`/`0`, sehingga `foto` dan `bio` disimpan `NULL` dengan fallback UI yang jujur.

### GAP-3 — Investigasi `app_md_user` (Ditunda ke Fase 2)
Hasil audit agregat tanpa data pribadi terhadap `app_md_user` (51 baris):
- **Status baris:** `flag_del = 0` sebanyak **47**, `flag_del = 1` sebanyak **4**.
- **Hash kata sandi:** **51/51** panjang 32 karakter heksadesimal (**MD5**), tidak kompatibel dengan `Hash::check()` (bcrypt) dan tidak aman secara kriptografi.
- **Unik username vs email:**
  - `login_user`: **51/51 unik** (dapat dijadikan identitas login).
  - `email_user`: 44 baris berformat email dan 7 baris kosong/`-`, namun **hanya ada 2 nilai email unik** di seluruh 51 baris (duplikat massal -> akan gagal constraint `UNIQUE` pada `users.email` Laravel bila diimpor langsung).
  - `nip_user`: **0/51 terisi** (tidak dapat menggantikan `users.nia`).
- **Distribusi `level_user` & relasi instansi (`KWARCAB`: 6, `KWARRAN`: 45):**
  - `level 1` (Super Admin): 1 -> usulan `role = 'kwarcab'` (atau superadmin khusus)
  - `level 2` (Admin Aplikasi): 1 -> usulan `role = 'kwarcab'`
  - `level 4` (Admin Kwarcab): 1 -> usulan `role = 'kwarcab'`
  - `level 5` (Dashboard Kwarcab): 2 -> usulan `role = 'kwarcab'`
  - `level 6` (Operator Kwaran): 45 -> usulan `role = 'kwarran'`
  - `level 8` (Viewer): 1 -> usulan `role = 'kwarcab'` (read-only) atau role baru `viewer`
- **Rekomendasi Fase 2:**
  1. Tambahkan kolom `username` (unik, dari `login_user`), `legacy_user_id`, `instansi_id`/`kwarran_id`, dan `must_reset_password` pada `users`, serta jadikan `email` nullable atau gunakan email unik terverifikasi per operator.
  2. Hubungkan akun dengan `app_md_instansi` via `id_instansi`, lalu tautkan ke profil `app_md_kwartirsdm`/`app_md_gudepsdm` bila operator terdaftar di SDM.
  3. Import hanya 47 akun aktif (`flag_del = 0`) dengan kata sandi acak kuat (bcrypt/Argon2) + wajib alur reset/aktivasi kata sandi saat login pertama. Jangan pernah mempertahankan verifikasi MD5 di produksi.

### GAP-4 — Entitas Legacy Lain (Ditunda ke Fase 2)
Tabel berikut sengaja belum dimigrasi di Fase 1:
- `app_md_gudep` (4.440 baris: **AKTIF 2.698**, **TIDAK AKTIF 1.742**)
- `app_md_gudepsdm` (11.396 baris)
- `app_md_anggota` (253 baris)
- `app_md_pandukel` (435 desa/kelurahan Kab. Bogor)
- Tabel referensi nasional (`app_md_kel` 91.091, `app_md_kec` 6.837, `app_md_kab`, `app_md_prov`), `app_md_puskesmas`, `app_md_mapgov*`, `app_md_bidang*`, `app_md_golongan`, dan `app_sys_*`.

### Pertanyaan untuk Sutan / Tim
1. **(a)** Dari mana sumber resmi angka anggota per golongan (**Siaga, Penggalang, Penegak, Pandega**) untuk tiap Kwarran agar GAP-1 dapat diisi?
2. **(b)** Apakah pembagian resmi Kwarcab Kabupaten Bogor memang **4 Wilayah Romawi (`Wilayah I`–`IV`, masing-masing 10 Kwarran)** dan **Wilayah 5 memang tidak ada**?
3. **(c)** Apakah aplikasi lama masih aktif (live) menulis ke database `smartscout_dbpramuka` sehingga sync perlu dijadwalkan berkala, atau ini migrasi satu kali (*one-time cutover*)?

---

## 5. Daftar File yang Diubah & Prosedur Rollback

### File yang Ditambah / Diubah
- `.gitignore` — blokir `*.sql`, `*.sql.gz`, `*.dump`, `.env.backup-*`, `/backup/`
- `.env` *(tidak di-commit)* — `APP_URL=http://scout.test`
- `config/database.php` — tambah koneksi `legacy` (read-only ke `smartscout_dbpramuka`)
- `database/migrations/2026_11_24_193000_make_kwarran_coordinates_nullable.php` — jadikan `kwarrans.latitude` dan `kwarrans.longitude` nullable
- `app/Console/Commands/SyncLegacyScoutData.php` — command `scout:sync-legacy {--dry-run} {--force}`
- `app/Http/Controllers/HomeController.php` — validasi filter 4 Wilayah Romawi (`Wilayah I`–`IV`)
- `resources/views/home.blade.php` — 4 Wilayah Romawi, catatan GAP-1, periode pimpinan & total gudep dinamis, guard GPS `NULL`
- `database/seeders/ScoutDataSeeder.php` — delegasi ke `scout:sync-legacy --force` saat DB `legacy` tersedia + fallback non-PII
- `tests/Feature/ScoutWebTest.php` — uji 4 Wilayah Romawi, penolakan `Wilayah 5`, catatan GAP-1, dan total 4.440 gudep
- `SYNC-REPORT-2026-11-24.md` — laporan ini

*(Catatan: database pengujian `scout_test` dibuat pada Fase 5 untuk menguji `migrate` + `db:seed` secara terisolasi tanpa menyentuh `scout` atau menjalankan `DROP`.)*

### Prosedur Rollback Penuh
Jika perlu kembali ke kondisi sebelum sync:
1. Restore database `scout` dari backup luar repo (`D:\backup-scout-legacy-2026-11-24\scout-sebelum-sync.sql`) melalui phpMyAdmin (`http://phpmyadmin.test/`) atau CLI MySQL ke database `scout`.
2. Restore `.env` dari `.env.backup-2026-11-24`.
3. Kembalikan kode ke branch sebelumnya:
   ```powershell
   git checkout main
   php artisan config:clear
   php artisan view:clear
   ```

---

## 6. Backlog Fase 2
1. **Modul Gugus Depan (`gudeps`):** migrasi 4.440 data `app_md_gudep` dengan pemisahan eksplisit status **AKTIF (2.698)** vs **TIDAK AKTIF (1.742)**, relasi ke `kwarrans`, jenjang (`app_md_gudepjenjang`), dan aktifkan tab *Sebaran Gugus Depan* pada halaman utama.
2. **SDM Gugus Depan & Kwartir:** migrasi `app_md_gudepsdm` (11.396 baris) dan pengurus non-pimpinan `app_md_kwartirsdm` (sisa 540 baris aktif).
3. **Data Keanggotaan & Golongan:** migrasi `app_md_anggota` (253 baris) dan integrasi sumber resmi rekap Siaga/Penggalang/Penegak/Pandega untuk menutup GAP-1.
4. **Migrasi Akun Operator (`app_md_user` -> `users`):** normalisasi email duplikat, tambah kolom `username` (`login_user`), mapping role `level_user`, hash bcrypt acak, dan alur wajib reset kata sandi saat login pertama.
5. **Perbaikan Koordinat `3201241` (`kwarran_ciseeng`):** verifikasi titik koordinat resmi Kwarran Ciseeng (`-6.4459052, 106.6852712` tanpa suffix `,19.75`) sebelum diisi kembali.
