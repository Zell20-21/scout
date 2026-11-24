# Smart Scout - Kwartir Cabang Gerakan Pramuka Kabupaten Bogor

Aplikasi Web Resmi **Smart Scout** dan Portal Administrasi Terpadu Gerakan Pramuka Kwartir Cabang Kabupaten Bogor berbasis Laravel 11/12/13.

Didesain sesuai dengan UI & UX referensi portal informasi kepramukaan resmi Kabupaten Bogor, dilengkapi visualisasi peta wilayah spasial (GIS), rekap 40 Kwartir Ranting, agregasi Satu Data Pramuka, serta Portal e-Pusda terproteksi.

---

## 🚀 Cara Menjalankan Aplikasi

Aplikasi ini sudah siap langsung dijalankan tanpa perlu setup database yang rumit (menggunakan SQLite bawaan yang sudah di-migrate dan di-seed):

### 1. Jalankan Server Laravel
Buka terminal di folder project dan jalankan:
```bash
php artisan serve
```
Buka browser di:
👉 **[http://localhost:8000](http://localhost:8000)**

*(Secara otomatis, public landing page menjadi default route `/` sesuai permintaan).*

---

## 🛡️ Keamanan & Proteksi SQL Injection
Sistem dibangun dengan standar keamanan Laravel Framework:
- **Parameter Binding & Prepared Statements**: Semua query menggunakan Eloquent ORM dan Query Builder tanpa konkatenasi query mentah.
- **Validasi Input Ketat**: Input sanitization untuk mencegah XSS dan SQLi payload.
- **CSRF Token Protection**: Semua form terlindungi token anti-CSRF bawaan.
- **Rate Limiting & Brute Force Throttling**: Proteksi login rate limit `throttle:10,1`.
- **Bcrypt Password Hashing**: Kata sandi disimpan dalam hash kriptografi aman.

---

## 🔑 Akun Uji Coba Portal e-Pusda (Opsional)
Fitur login bersifat opsional. Landing page publik dapat diakses bebas tanpa login. Namun jika ingin mencoba masuk ke dashboard e-Pusda:

| Tingkatan (Role) | NIA / Email | Password |
|---|---|---|
| **Kwarcab** (Admin Kabupaten) | `admin@pramukakabbogor.or.id` (NIA: `09.01.0001`) | `password` |
| **Kwarran** (Operator Ranting Cibinong) | `cibinong@pramukakabbogor.or.id` (NIA: `09.01.0101`) | `password` |
| **Gudep** (Pembina Pangkalan SMAN 1) | `pembina@pramukakabbogor.or.id` (NIA: `09.01.0801`) | `password` |

*(Di form login juga sudah disediakan tombol **"⚡ Akun Uji Coba"** untuk mengisi form otomatis dalam 1 klik).*

---

## 🗺️ Fitur-Fitur Utama yang Tersedia

1. **Hero & Highlight Statistik**:
   - Branding resmi Smart Scout Kwarcab Bogor.
   - Counter real-time: 40 Kwarran, 4 Golongan Usia, 800+ Gudep, 100% Terintegrasi.
   - Showcase video profil dengan popup interaktif.

2. **Profil Pimpinan Gerakan Pramuka Kab. Bogor**:
   - 6 Kartu Pimpinan Kwarcab (Ketua Kwarcab, Ketua Harian, dan 4 Wakil Ketua Bidang).
   - Modal popup profil lengkap & masa bakti.

3. **Wilayah & 40 Kwartir Ranting (GIS Peta Interaktif & Tabel Rekap)**:
   - Peta interaktif Leaflet.js dengan pin marker di seluruh 40 Kecamatan se-Kabupaten Bogor.
   - Filter wilayah: Wilayah 1 (Cibinong Raya), Wilayah 2 (Bogor Timur), Wilayah 3 (Bogor Selatan), Wilayah 4 (Bogor Barat), Wilayah 5 (Bogor Utara).
   - Tabel rekap 40 Kwarran dengan live search, data Siaga, Penggalang, Penegak, Pandega, dan total anggota.
   - Tombol "Lihat" untuk melihat rincian pangkalan Gugus Depan dan kontak tiap Kwarran.

4. **Satu Data Pramuka**:
   - 4 Kartu kategori usia: Siaga, Penggalang, Penegak, Pandega/Pembina dengan progress bar rasio keanggotaan.
   - Tombol **Unduh Rekap Data (CSV/Excel)** via route `/export/csv`.

5. **Portal e-Pusda (Elektronik Pusat Data)**:
   - Form autentikasi dengan captcha acak yang bisa di-refresh.
   - Dashboard internal jika berhasil login.

6. **Lokasi & Kontak Sekretariat**:
   - Alamat resmi Gedung Graha Pandu, Cibinong, saluran email, WhatsApp, media sosial, dan jam operasional.

---

## 🗄️ Opsi Penggunaan Database MySQL (Opsional)
Jika ingin menggunakan MySQL (misal database `db_scout` di XAMPP/Laragon):
1. Buat database `db_scout` di phpMyAdmin / MySQL.
2. Ubah konfigurasi di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_scout
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Jalankan migrasi dan seeder:
   ```bash
   php artisan migrate:fresh --seed
   ```

---

## 🧪 Menjalankan Unit & Feature Test
Untuk memverifikasi seluruh endpoint dan keamanan:
```bash
php artisan test --filter=ScoutWebTest
```
Semua 5 skenario pengujian (Public page render, API 40 Kwarran, Export CSV, SQL Injection Protection, Valid Login Auth) telah diverifikasi berjalan sukses (`PASSED`).
