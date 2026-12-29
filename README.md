# Sistem Pengelolaan Event & Workshop (Studi Kasus 08 - Kelompok 8 SI-49-06)

Repositori gabungan (integrasi 4 modul otonom Laravel) untuk **Studi Kasus 08: Sistem Pengelolaan Event & Workshop**.

## Daftar Modul Terintegrasi
1. **Modul A — Master Event (`/events`)**
   - Pengelolaan judul event, kategori, durasi sesi, deskripsi, dan silabus/materi.
   - REST API: `/api/events` (`GET`, `POST`, `PUT/PATCH`, `DELETE`)
2. **Modul B — Pembicara / Speaker (`/speakers`)**
   - Pengelolaan data narasumber/speaker, keahlian, institusi, dan tautan portofolio (mendukung akses publik/guest untuk melihat daftar & detail profil).
   - REST API: `/api/speakers` (`GET`, `POST`, `PUT/PATCH`, `DELETE`)
3. **Modul C — Tiket & Kategori (`/tiket` & `/kelola-tiket`)**
   - Pengelolaan tipe tiket (*Early Bird*, *Regular*, *VIP*), harga, kuota kursi, fasilitas benefit, dan transaksi pemesanan tiket.
   - REST API: `/api/tiket` (`GET`, `POST`, `PUT/PATCH`, `DELETE`)
4. **Modul D — Peserta & Biodata (`/peserta`)**
   - Pengelolaan profil peserta, asal instansi/kampus, nomor kontak, dan email aktif.
   - REST API: `/api/peserta` (`GET`, `POST`, `PUT/PATCH`, `DELETE`)

## Cara Menjalankan Project
1. Masuk ke folder project dan salin konfigurasi environment:
   ```bash
   cp .env.example .env
   ```
2. Install dependensi PHP (jika folder `vendor` belum ada):
   ```bash
   composer install
   ```
3. Generate application key:
   ```bash
   php artisan key:generate
   ```
4. Jalankan migrasi database dan seeder akun pengguna:
   ```bash
   php artisan migrate --seed
   ```
5. Jalankan server lokal Laravel:
   ```bash
   php artisan serve
   ```

## Akun Simulasi Role (Hasil `php artisan db:seed`)
- **Admin** (Akses penuh CRUD termasuk tombol Hapus di semua modul):
  - Email: `admin@gmail.com` | Password: `password123`
- **Staff / Petugas** (Akses Lihat, Tambah, dan Edit; tanpa akses Hapus):
  - Email: `staff@gmail.com` atau `petugas@gmail.com` | Password: `password123`
- **Guest** (Dapat mengakses daftar & detail Pembicara serta katalog Tiket tanpa login).
