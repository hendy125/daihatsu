# Website Sales & Katalog — Tunas Daihatsu Soekarno-Hatta Bandung

Laravel 13 + Blade. Tanpa Node/npm: CSS dan JS sudah siap pakai di `public/`.

## Kebutuhan
PHP 8.3 atau lebih baru, MySQL 8 / MariaDB 10.6+, Composer, ekstensi `gd` (dengan dukungan WebP), `pdo_mysql`, `mbstring`; `exif` disarankan.

## Menjalankan di komputer
```bash
composer install
cp .env.example .env            # Windows: copy .env.example .env
# buat database kosong di MySQL:
mysql -u root -p -e "CREATE DATABASE tunas_daihatsu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
# isi DB_USERNAME dan DB_PASSWORD di .env sesuai MySQL Anda
php artisan key:generate
php artisan migrate --seed      # CATAT kata sandi admin yang muncul
php artisan serve
```
Situs: http://localhost:8000 · Admin: http://localhost:8000/admin

Lupa kata sandi admin:
```bash
php artisan tinker --execute="App\Models\User::first()->update(['password' => bcrypt('KataSandiBaru123')]);"
```

Menjalankan tes: buat database `tunas_daihatsu_test` (collation sama), pastikan user di `.env` boleh mengaksesnya, lalu `composer test`. Tes hanya menyentuh database `_test`.

## Panel admin
| Menu | Isinya |
|---|---|
| **Prospek** | Data dari formulir simulasi/test drive, status tindak lanjut |
| **Unit & Harga** | Mobil, tipe, harga OTR, spesifikasi, foto |
| **Profil Sales** | Satu halaman untuk semua sales: profil utama (tampil pertama, memakai nomor WhatsApp utama) dan sales tambahan (foto, jabatan, perkenalan, WhatsApp dan sosmed masing-masing, bisa ditambah/diedit/dihapus) |
| **Foto Harga** | Foto daftar harga resmi di halaman Harga (beberapa foto, urutan, tampil/sembunyi) dan sakelar untuk menampilkan atau menyembunyikan daftar harga teks tanpa menghapus datanya |
| **Banner Slider** | Foto banner penuh di paling atas beranda yang bergeser otomatis (desktop + versi HP, tautan opsional, urutan) |
| **Promo** | Banner dan promo bulanan |
| **Galeri** | Foto serah terima unit |
| **Konten Situs** | Identitas & logo, kontak/rekening/sosmed, teks beranda dan halaman, menu & tombol, pesan WhatsApp, SEO |
| **Akun Admin** | Tambah/edit/hapus admin, ganti kata sandi |

**Footer:** kiri = logo (otomatis sama dengan logo header) + tagline + nama dealer; tengah = peta (dari "Pencarian peta Google" di Konten Situs → Kontak); kanan = kontak sales dan sosmed. Rekening hanya tampil di kotak rekening pada halaman Harga/Simulasi/Kontak.

**Foto di situs:** foto di halaman Galeri dan Harga bisa diklik untuk diperbesar, lalu digeser (tombol panah, geser di HP, atau tombol keyboard kiri/kanan; Esc untuk menutup).

**Tampilan admin:** menu berada di sidebar kiri (di HP muncul lewat tombol **Menu**). Setiap halaman punya judul + penjelasan singkat, form dibagi per bagian bernomor dengan petunjuk di bawah kolom, dan tombol **Simpan** selalu terlihat di bawah layar.

**Role:** hanya ada `admin` (akses penuh). Admin tidak bisa menghapus akunnya sendiri, sehingga selalu tersisa minimal satu.

Yang tetap diatur lewat kode: warna/tata letak, label kolom formulir, pesan sistem, pilihan tenor, dan jumlah kategori (namanya bisa diubah).

## Memperbarui dari versi sebelumnya
1. Cadangkan folder proyek dan database.
2. Timpa file proyek dengan versi baru, **kecuali** `.env` dan `public/uploads/` (data ada di MySQL, jadi cadangkan dengan `mysqldump`).
3. Jalankan `composer install`, `php artisan migrate`, lalu `php artisan optimize:clear`.

Akun lama otomatis menjadi admin. Nomor WhatsApp dan email kini diatur di **Konten Situs** (bukan `.env` lagi).

## Publikasi (go-live)
1. Hosting dengan PHP 8.3+. Arahkan *document root* domain ke folder `public/`.
2. Di `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-anda`.
3. `composer install --no-dev --optimize-autoloader`, lalu `php artisan key:generate`, `php artisan migrate --seed --force`, `php artisan optimize`.
4. Buat database dan user MySQL di hosting (cPanel: *MySQL Databases*), isi `DB_*` di `.env`. Folder `storage/`, `bootstrap/cache/`, dan `public/uploads/` harus bisa ditulis server.
5. Aktifkan SSL (HTTPS).
6. Agar formulir juga masuk email, isi SMTP, misalnya Gmail dengan *App Password*:
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=alamat@gmail.com
MAIL_PASSWORD=app-password
MAIL_FROM_ADDRESS=alamat@gmail.com
```
Tanpa SMTP, email hanya dicatat di `storage/logs`; prospek tetap tersimpan di admin dan diarahkan ke WhatsApp.

Jika memakai nginx, blokir eksekusi PHP di `/uploads`.

## Wajib dicek sebelum go-live
- [ ] **Harga OTR**: data awal diambil dari bandung-daihatsu.com (14 Des 2026), bukan price list resmi Tunas. Halaman sumber mencantumkan tanggal pembaruan "25 Desember 2026" yang belum lewat. Cocokkan semua tipe.
- [ ] **Teks promo** adalah draf tanpa angka DP/angsuran; sesuaikan dengan program resmi.
- [ ] **Spesifikasi unit** ringkas; periksa terhadap brosur.
- [ ] Unggah **foto unit** resmi, **foto profil** Sendi, dan foto serah terima (dengan izin pelanggan).
- [ ] Cek nomor rekening, nomor WhatsApp, dan akun Instagram/TikTok.
- [ ] Cek titik **peta** di halaman Kontak.
- [ ] Daftarkan domain (mis. daihatsupromobandung.com), lalu kirim `/sitemap.xml` ke Google Search Console.
