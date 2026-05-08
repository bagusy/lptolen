# Landing Page Produk + Admin Panel

Landing page untuk menampilkan katalog produk. Klik produk → user diarahkan ke
toko online eksternal (Shopee/Tokopedia/dll). Tidak ada pembelian langsung di
sini. Admin panel hanya untuk mengelola konten landing page (produk + teks
hero/footer).

> **📖 Panduan lengkap (cara instalasi, deploy, kelola produk, dll) ada di [PANDUAN.md](PANDUAN.md)**

## Fitur

- ✅ Landing page responsif dengan hero, trust pills, grid produk, CTA, footer
- ✅ Admin panel di `/manage` (login bcrypt + CSRF)
- ✅ CRUD produk dengan upload gambar (validasi MIME + maks 5MB)
- ✅ **Harga coret + badge diskon otomatis** (`-XX%`)
- ✅ Pengaturan toko fleksibel: nama, deskripsi, hero copy, WhatsApp, footer
- ✅ Multi-toko ready — duplicate folder + ganti pengaturan

## Quick Start

```bash
# 1. Clone repo
git clone https://github.com/bagusy/lptolen.git

# 2. Salin ke web root (XAMPP/Laragon/cPanel)
# 3. Import db.sql ke MySQL
# 4. Sesuaikan config.php (DB credentials + BASE_URL)
# 5. Buka http://localhost/lptolen/install.php sekali → HAPUS install.php
# 6. Login admin: admin / admin123  →  segera ganti password
```

Detail lengkap → [PANDUAN.md](PANDUAN.md)

## Struktur

```
landingpageproduk/
├── index.php               # Landing page publik
├── config.php              # Konfigurasi DB & helper
├── install.php             # Installer satu kali (HAPUS setelah selesai)
├── db.sql                  # Schema database
├── .htaccess               # Pengamanan folder upload
├── manage/
│   ├── login.php           # Login
│   ├── logout.php
│   ├── dashboard.php       # Daftar produk
│   ├── product-form.php    # Tambah/edit produk
│   ├── product-delete.php  # Hapus produk
│   ├── settings.php        # Pengaturan landing (judul, hero, dst.)
│   └── auth.php            # Helper auth
└── assets/
    ├── css/{style.css, admin.css}
    └── uploads/            # Lokasi gambar produk
```

## Cara Setup (XAMPP / Laragon / cPanel)

### 1. Salin folder
Letakkan folder ini di document root web server, contoh:
- XAMPP: `C:\xampp\htdocs\landingpageproduk`
- Laragon: `C:\laragon\www\landingpageproduk`
- cPanel: `public_html/landingpageproduk`

### 2. Buat database
Buka phpMyAdmin → buat database baru `landingpage_produk`,
lalu **Import** file `db.sql`.

Atau via CLI:
```bash
mysql -u root -p < db.sql
```

### 3. Sesuaikan `config.php`
Buka `config.php` dan sesuaikan jika perlu:
```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'landingpage_produk');
define('DB_USER', 'root');
define('DB_PASS', '');
// Jika project diakses lewat sub-folder:
define('BASE_URL', '/landingpageproduk');
// Jika diakses lewat root domain, biarkan kosong:
// define('BASE_URL', '');
```

### 4. Jalankan installer (sekali saja)
Buka di browser:
```
http://localhost/landingpageproduk/install.php
```
Installer akan:
- Membuat folder `assets/uploads/`
- Membuat akun admin default

**Setelah berhasil, HAPUS file `install.php`.**

### 5. Login admin
```
http://localhost/landingpageproduk/manage/login.php
```
Kredensial default:
- Username: `admin`
- Password: `admin123`

> Segera ubah password setelah login pertama. Saat ini fitur ubah password
> belum ada di UI — Anda dapat mengubahnya langsung di MySQL dengan:
> ```sql
> -- Hash password baru via PHP CLI:
> -- php -r "echo password_hash('passwordbaru', PASSWORD_DEFAULT);"
> UPDATE admins SET password_hash = '<HASH_HASIL_DI_ATAS>' WHERE username = 'admin';
> ```

## Fitur

**Landing page (`index.php`):**
- Hero section (judul + subtitle dapat diatur dari admin)
- Grid produk: gambar, nama, deskripsi singkat, harga, tombol "Beli di Toko"
- Klik gambar atau tombol → membuka link toko di tab baru
- Tombol WhatsApp (opsional)

**Admin panel:**
- Login session-based (password di-hash bcrypt + token CSRF di setiap form)
- Daftar produk dengan thumbnail, harga, status, link
- Tambah / edit / hapus produk
- Upload gambar (JPG/PNG/WEBP/GIF, maks 5MB) — file lama otomatis dihapus saat diganti
- Toggle aktif/nonaktif untuk menyembunyikan produk dari landing tanpa menghapus
- Pengaturan landing page: judul situs, headline, subtitle, WhatsApp, footer

## Keamanan

- Password admin di-hash dengan `password_hash()` (bcrypt)
- Form admin diproteksi token CSRF
- Upload divalidasi via MIME type, ukuran maks 5MB, ekstensi diatur ulang
- `.htaccess` mencegah eksekusi PHP di folder `assets/uploads/`
- Session di-regenerate setelah login

## Tips

- Untuk produk yang sementara tidak ingin tampil, cukup uncheck "Aktif"
  di form edit (tidak perlu hapus).
- Link toko bisa apa saja: Shopee, Tokopedia, Lazada, WhatsApp checkout, dll.
- Gambar produk persegi (1:1) memberi tampilan grid paling rapi.
