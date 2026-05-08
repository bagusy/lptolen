# Panduan Penggunaan — Landing Page Produk

Panduan lengkap untuk pemilik toko menggunakan landing page ini. Tidak perlu skill coding untuk operasional harian — cukup login ke panel admin.

## Daftar Isi

1. [Persiapan & Instalasi](#1-persiapan--instalasi)
2. [Konfigurasi Awal](#2-konfigurasi-awal)
3. [Login ke Panel Admin](#3-login-ke-panel-admin)
4. [Mengelola Produk](#4-mengelola-produk)
5. [Fitur Diskon (Harga Coret)](#5-fitur-diskon-harga-coret)
6. [Pengaturan Toko](#6-pengaturan-toko)
7. [Deploy ke Hosting](#7-deploy-ke-hosting)
8. [Tips & Best Practice](#8-tips--best-practice)
9. [Troubleshooting](#9-troubleshooting)
10. [Keamanan](#10-keamanan)
11. [FAQ](#11-faq)

---

## 1. Persiapan & Instalasi

### Yang dibutuhkan

| Komponen | Versi minimal | Keterangan |
|---|---|---|
| PHP | 8.0+ | dengan extension `pdo_mysql`, `fileinfo`, `gd` |
| MySQL / MariaDB | 5.7+ / 10.3+ | Untuk simpan data produk |
| Web server | Apache / Nginx | Bisa pakai XAMPP, Laragon, atau cPanel |
| Browser modern | Chrome/Firefox/Edge | Untuk akses landing & admin |

### Cara mudah (Windows / development lokal)

**Pakai Laragon** (paling praktis):
1. Download dan install [Laragon Full](https://laragon.org/download/)
2. Start Laragon → All
3. Salin folder project ke `C:\laragon\www\landingpageproduk`
4. Akses di browser: `http://localhost/landingpageproduk`

**Pakai XAMPP**:
1. Download dan install [XAMPP](https://www.apachefriends.org/)
2. Start Apache + MySQL dari XAMPP Control Panel
3. Salin folder project ke `C:\xampp\htdocs\landingpageproduk`
4. Akses di browser: `http://localhost/landingpageproduk`

---

## 2. Konfigurasi Awal

### a. Import database

1. Buka phpMyAdmin: `http://localhost/phpmyadmin`
2. Klik **New** → buat database baru bernama `landingpage_produk`
3. Pilih database tersebut → tab **Import**
4. Browse file `db.sql` di folder project → klik **Go/Import**
5. Pastikan ada 3 tabel: `admins`, `products`, `site_settings`

### b. Sesuaikan config.php

Buka file `config.php` di text editor:

```php
define('DB_HOST', '127.0.0.1');        // ganti jika host MySQL berbeda
define('DB_NAME', 'landingpage_produk'); // nama database
define('DB_USER', 'root');             // username MySQL
define('DB_PASS', '');                 // password MySQL (XAMPP/Laragon biasanya kosong)

// Jika diakses lewat sub-folder, isi BASE_URL
define('BASE_URL', '/landingpageproduk');
// Jika diakses lewat root domain, biarkan kosong:
// define('BASE_URL', '');
```

### c. Jalankan installer

Buka di browser **sekali saja**:
```
http://localhost/landingpageproduk/install.php
```

Installer akan:
- Membuat folder `assets/uploads/`
- Membuat akun admin default (`admin` / `admin123`)

> ⚠️ **PENTING**: Setelah berhasil, **hapus file `install.php`** dari folder project untuk keamanan.

---

## 3. Login ke Panel Admin

Akses panel admin di:
```
http://localhost/landingpageproduk/manage/login.php
```

Login default:
- **Username**: `admin`
- **Password**: `admin123`

### Mengubah password admin

Saat ini fitur ubah password belum tersedia di UI. Untuk ganti password:

1. Buka phpMyAdmin → database `landingpage_produk` → tabel `admins`
2. Buat hash password baru — buka terminal:
   ```bash
   php -r "echo password_hash('passwordbaru_anda', PASSWORD_DEFAULT);"
   ```
   (ganti `passwordbaru_anda` dengan password yang Anda inginkan)
3. Copy hash yang dihasilkan
4. Di phpMyAdmin, klik **Edit** baris admin → paste hash di kolom `password_hash` → **Go**

---

## 4. Mengelola Produk

Setelah login, Anda akan langsung diarahkan ke **Daftar Produk**.

### Tambah produk baru

1. Klik tombol **+ Tambah Produk** (kanan atas)
2. Isi form:
   - **Nama Produk** (wajib) — contoh: "Tas Ransel Kanvas Vintage"
   - **Deskripsi / Profil Produk** (wajib) — penjelasan singkat 2-4 baris
   - **Harga Jual** (wajib) — harga yang ditampilkan, tanpa titik/koma. Contoh: `285000`
   - **Harga Coret** (opsional) — harga sebelum diskon. Kosongkan jika tidak ada diskon
   - **Link Toko Online** (wajib) — URL produk di Shopee/Tokopedia/Lazada/dll. Pastikan diawali `https://`
   - **Gambar Produk** — JPG/PNG/WEBP/GIF, maks 5MB. Disarankan rasio 1:1 (persegi)
   - **Tampilkan di landing page** — centang agar produk muncul, hilangkan centang untuk sembunyikan
3. Klik **Tambah Produk**

### Edit produk

1. Di daftar produk, klik tombol **Edit** pada baris produk
2. Ubah field yang diinginkan
3. Untuk gambar: kosongkan input file jika tidak ingin mengubah gambar yang ada
4. Klik **Simpan Perubahan**

### Hapus produk

1. Klik tombol **Hapus** pada baris produk
2. Konfirmasi → produk + gambarnya akan dihapus permanen

### Sembunyikan produk tanpa menghapus

Jika produk sementara stok habis atau tidak ingin ditampilkan:

1. Klik **Edit**
2. Hilangkan centang **"Tampilkan di landing page (aktif)"**
3. Klik **Simpan**

Produk akan disembunyikan dari landing page tapi data tetap tersimpan. Aktifkan kembali dengan mencentangnya.

---

## 5. Fitur Diskon (Harga Coret)

Untuk menampilkan diskon di kartu produk:

1. Edit produk
2. **Harga Jual** — isi harga setelah diskon (mis: `285000`)
3. **Harga Coret** — isi harga normal/sebelum diskon (mis: `350000`)
4. Simpan

Hasil di landing page:
- Badge merah `-19%` muncul di pojok kiri-atas gambar
- Harga coret tampil di sebelah harga jual: ~~Rp 350.000~~ **Rp 285.000**

> Persentase diskon dihitung otomatis dari `(1 - harga_jual / harga_coret) × 100%`

**Aturan**: Harga coret harus **lebih besar** dari harga jual, atau form akan menolak.

Untuk menghilangkan diskon: edit produk → kosongkan field **Harga Coret** → simpan.

---

## 6. Pengaturan Toko

Klik menu **Pengaturan** di header admin. Form dibagi menjadi 3 section:

### Identitas Toko

- **Nama Toko** — tampil di header, judul tab browser, dan footer landing
- **Deskripsi Toko** — paragraf pendek tentang toko Anda. Dipakai untuk:
  - Meta description di Google (SEO)
  - Preview saat link toko dibagikan di WhatsApp/Facebook
  - Tagline di footer landing

### Konten Hero

- **Headline Hero** — judul besar di bagian atas landing. Contoh: "Sneakers Original Sejak 2020"
- **Subtitle Hero** — kalimat pendukung di bawah headline

### Kontak & Footer

- **Nomor WhatsApp** — format internasional tanpa `+`. Contoh: `6281234567890` (untuk +62 812 3456 7890). Kosongkan untuk menyembunyikan tombol "Hubungi Kami"
- **Teks Footer** — copyright. Contoh: `© 2026 Toko Anda`

Setelah simpan, refresh landing page untuk lihat hasilnya.

---

## 7. Deploy ke Hosting

### Hosting cPanel (paling umum di Indonesia)

1. Login ke cPanel
2. **File Manager** → masuk ke `public_html`
3. Upload semua file project (atau zip → upload → extract)
4. **MySQL Databases** → buat database baru (mis: `username_lptoko`)
5. Buat user MySQL → assign user ke database (centang "ALL PRIVILEGES")
6. **phpMyAdmin** → import `db.sql` ke database yang baru dibuat
7. Edit `config.php` di File Manager:
   - `DB_HOST` = biasanya `localhost` (cek di cPanel)
   - `DB_NAME` = nama database (dengan prefix username, mis: `username_lptoko`)
   - `DB_USER` = user MySQL Anda
   - `DB_PASS` = password user MySQL
   - `BASE_URL` = `''` (kosong) jika di root domain, atau `'/foldername'` jika di subfolder
8. Buka `https://domainanda.com/install.php` sekali → hapus `install.php`
9. Akses landing di `https://domainanda.com`
10. Login admin di `https://domainanda.com/manage/login.php` → segera ganti password

### VPS / Cloud Hosting

Tinggal install Apache/Nginx + PHP + MySQL, lalu ikuti langkah di atas.

---

## 8. Tips & Best Practice

### Gambar produk
- Gunakan rasio **1:1 (persegi)** — paling rapi di grid
- Resolusi minimal 600×600px, maksimal 1200×1200px
- Format **WEBP** paling ringan; **JPG** paling kompatibel
- Kompres gambar sebelum upload (gunakan [TinyPNG](https://tinypng.com/) atau [Squoosh](https://squoosh.app/))

### Deskripsi produk
- Tulis 2-3 kalimat singkat saja — landing menampilkan max 2 baris saja, sisanya akan terpotong
- Highlight keunggulan utama: bahan, ukuran, garansi
- Hindari deskripsi panjang yang mengulang nama produk

### Link toko
- Pastikan link mengarah ke **halaman produk** (bukan homepage toko)
- Test link sebelum simpan — buka di tab baru
- Kalau pakai marketplace, gunakan link share/affiliate yang lebih pendek

### Diskon
- Diskon yang masuk akal: 10-50%. Diskon di atas 70% sering bikin curiga pembeli
- Ubah harga coret saat ada promo, kembalikan ke harga normal setelah promo selesai
- Jangan biarkan harga coret terus aktif sepanjang waktu — kehilangan kesan urgency

### SEO
- Isi **Deskripsi Toko** dengan keyword yang relevan (nama brand, kategori produk, kota)
- Nama produk sebaiknya descriptive: "Tas Ransel Kanvas Vintage Pria 25L" lebih baik dari "Tas Ransel"

---

## 9. Troubleshooting

### "Database belum siap" di landing page
**Penyebab**: koneksi DB gagal.
**Solusi**:
1. Pastikan MySQL service jalan
2. Cek `config.php` — kredensial DB benar?
3. Pastikan `db.sql` sudah di-import dan database `landingpage_produk` ada

### Gambar tidak muncul setelah upload
**Penyebab**: folder `assets/uploads/` tidak writable atau tidak ada.
**Solusi**:
- Lokal Windows: jalankan `install.php` ulang
- cPanel/Linux: set permission folder `assets/uploads` ke `755`

### Login admin selalu "username/password salah"
**Penyebab umum**:
- Password admin di-reset orang lain
- Database admin kosong
**Solusi**: jalankan `install.php` lagi (akan re-create admin default jika tabel kosong)

### Halaman admin error 404
**Penyebab**: `BASE_URL` di `config.php` salah.
**Solusi**: 
- Akses via root domain → `BASE_URL = ''`
- Akses via subfolder → `BASE_URL = '/namafolder'`

### Upload gambar "Format gambar harus JPG, PNG, WEBP, atau GIF"
**Penyebab**: file yang di-upload bukan gambar valid (mungkin di-rename dari format lain).
**Solusi**: pastikan file benar-benar gambar JPG/PNG/WEBP/GIF, bukan PDF/DOC yang di-rename.

### "Ukuran gambar maksimal 5MB"
**Solusi**: kompres gambar di [TinyPNG](https://tinypng.com/) atau resize ke max 1200×1200px.

---

## 10. Keamanan

Yang sudah diterapkan:
- ✅ Password admin di-hash dengan **bcrypt** (`password_hash`)
- ✅ Form admin diproteksi **CSRF token**
- ✅ Validasi MIME type + ukuran upload
- ✅ Session di-regenerate setelah login
- ✅ `.htaccess` mencegah eksekusi PHP di folder upload
- ✅ Prepared statement (PDO) untuk semua query → anti SQL injection
- ✅ Output di-escape dengan `htmlspecialchars` → anti XSS
- ✅ URL admin dipisah ke `/manage` (bukan `/admin`) — tidak mudah ditebak bot

Yang **wajib Anda lakukan**:
- 🔴 **Hapus `install.php`** setelah selesai instalasi
- 🔴 **Ganti password admin** dari `admin123` ke password kuat (8+ karakter, kombinasi)
- 🟡 Pakai HTTPS di production (gratis lewat Let's Encrypt / Cloudflare)
- 🟡 Backup database secara berkala (export via phpMyAdmin)

---

## 11. FAQ

**Q: Bisa pasang Google Analytics / Pixel Facebook?**
A: Bisa, edit `index.php`, tambahkan kode tracking sebelum tag `</head>`.

**Q: Bisa tambah lebih dari satu admin?**
A: Bisa, insert manual ke tabel `admins` dengan password hash. Lihat section [Mengubah password admin](#mengubah-password-admin) untuk cara generate hash.

**Q: Bisa kustomisasi warna landing page?**
A: Bisa, edit variabel CSS di file `assets/css/style.css` bagian `:root { --primary: ... }`. Ubah warna `--primary`, `--accent`, dll.

**Q: Maksimal berapa produk yang bisa ditampung?**
A: Tidak ada batasan teknis. Database MySQL bisa handle ribuan produk. Untuk performance terbaik di atas 100+ produk, pertimbangkan tambah pagination atau filter.

**Q: Bisa terima pembayaran langsung di landing?**
A: Tidak. Sesuai design, landing ini hanya **redirect** ke toko online (Shopee/Tokopedia/dll). Pembelian dan pembayaran terjadi di marketplace tersebut.

**Q: Bisa dipakai untuk lebih dari satu toko?**
A: Bisa. Untuk setiap toko, duplicate folder project + buat database baru. Kemudian isi pengaturan toko (nama, deskripsi, dll) sesuai masing-masing toko via panel admin.

**Q: Apakah responsif di HP?**
A: Ya, layout mobile-first — sudah tested di iPhone, Android, dan tablet.

---

## Butuh bantuan?

- Buka issue di repo GitHub: https://github.com/bagusy/lptolen/issues
- Lihat README.md untuk overview teknis singkat
